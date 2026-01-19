<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Exam;
use App\Models\Proctor;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Section;
use App\Models\Subject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('admin.files.schedules.index', compact('courses'));
    }

    public function showYears($courseId)
    {
        $course = Course::findOrFail($courseId);
        return view('admin.files.schedules.years', compact('course'));
    }

    public function showSections($courseId, $year)
    {
        $sections = Section::where('course_id', $courseId)
            ->where('yearlvl', $year)
            ->get();

        return view('admin.files.schedules.sections', compact('sections'));
    }

    public function viewSchedules($sectionId)
    {
        $section = Section::with('course')->findOrFail($sectionId);
        
        // Get all pending exams (matching the form query)
        $exams = \App\Models\Exam::where('status', 'pending')->get();
        
        // Get existing schedules for this section
        $schedules = Schedule::with(['subject', 'room', 'proctor', 'exam'])
            ->where('section_id', $sectionId)
            ->get();

        // Get all subjects for this course AND year level
        $subjects = Subject::where('course_id', $section->course_id)
            ->where('yearlvl', $section->yearlvl)
            ->get();

        // Get subjects that are already scheduled for each exam
        $scheduledSubjects = [];
        foreach ($exams as $exam) {
            $scheduledSubjects[$exam->id] = Schedule::where('section_id', $sectionId)
                ->where('exam_id', $exam->id)
                ->pluck('subject_id')
                ->toArray();
        }

        $rooms = Room::all();
        $proctors = Proctor::all();

        return view('admin.files.schedules.view', compact(
            'section', 'schedules', 'subjects', 'rooms', 'proctors', 
            'exams', 'scheduledSubjects'
        ));
    }

    public function store(Request $request)
    {
        try {
            \Log::info('Schedule store attempt', $request->all());

            $request->validate([
                'ay' => 'required|exists:exams,id',
                'subject_id' => 'required|exists:subjects,id',
                'room_id' => 'required|exists:rooms,id',
                'proctor_id' => 'required|exists:proctors,id',
                'section_id' => 'required|exists:sections,id',
                'exam_date' => 'required|date',
                'start_time' => 'required|date_format:H:i',
                'duration_hours' => 'required|integer|min:0|max:4',
                'duration_minutes' => 'required|integer|min:0|max:59',
            ]);

            $section = Section::findOrFail($request->section_id);

            $hours = (int) $request->duration_hours;
            $minutes = (int) $request->duration_minutes;

            $startTime = Carbon::parse($request->exam_date . ' ' . $request->start_time);
            $endTime   = (clone $startTime)->addHours($hours)->addMinutes($minutes);

            \Log::info('Calculated times', [
                'start_time' => $startTime->toDateTimeString(),
                'end_time' => $endTime->toDateTimeString()
            ]);

            // Check for conflicts: same room, proctor, or section at the same time
            $existingSchedules = Schedule::where('exam_date', $request->exam_date)
                ->where(function ($query) use ($startTime, $endTime) {
                    $query->where('start_time', '<', $endTime)
                          ->where('end_time', '>', $startTime);
                })
                ->where(function ($query) use ($request) {
                    // Check if same room OR same proctor OR same section
                    $query->where('room_id', $request->room_id)
                          ->orWhere('proctor_id', $request->proctor_id)
                          ->orWhere('section_id', $request->section_id);
                })
                ->get();

            if ($existingSchedules->isNotEmpty()) {
                $conflicts = [];
                foreach ($existingSchedules as $schedule) {
                    if ($schedule->room_id == $request->room_id) {
                        $conflicts[] = "Room {$schedule->room->room_number} is already booked";
                    }
                    if ($schedule->proctor_id == $request->proctor_id) {
                        $conflicts[] = "Proctor {$schedule->proctor->proctor_name} is already assigned";
                    }
                    if ($schedule->section_id == $request->section_id) {
                        $conflicts[] = "This section already has an exam scheduled";
                    }
                }
                
                \Log::warning('Schedule conflict detected', [
                    'existing_schedules' => $existingSchedules->toArray(),
                    'conflicts' => $conflicts
                ]);
                
                return back()->withErrors(['error' => implode('. ', array_unique($conflicts))]);
            }

            $exam = Exam::where('id', $request->ay)->first();

            $scheduleData = [
                'exam_id' => $exam->id,
                'exam_date' => $request->exam_date,
                'proctor_id' => $request->proctor_id,
                'section_id' => $request->section_id,
                'room_id' => $request->room_id,
                'subject_id' => $request->subject_id,
                'year_level' => $section->yearlvl,
                'start_time' => $startTime,
                'end_time' => $endTime,
            ];

            \Log::info('Creating schedule with data', $scheduleData);

            $schedule = Schedule::create($scheduleData);

            \Log::info('Schedule created successfully', ['id' => $schedule->id]);

            return redirect()->back()->with('success', 'Schedule created successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed', ['errors' => $e->errors()]);
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Error creating schedule', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Error creating schedule: ' . $e->getMessage());
        }
    }


    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();
        return redirect()->back()->with('success', 'Schedule deleted successfully');
    }

    public function checkConflicts(Request $request)
    {
        $startTime = Carbon::parse($request->exam_date . ' ' . $request->start_time);
        $endTime = (clone $startTime)->addHours($request->duration_hours)->addMinutes($request->duration_minutes);

        $conflicts = [];

        // Check room conflicts
        if ($this->checkRoomConflict($request->room_id, $startTime, $endTime)) {
            $availableTimes = $this->getAvailableRoomTimes($request->room_id, $request->exam_date);
            $conflicts['room'] = [
                'message' => 'Room is already occupied during this time.',
                'available_times' => $availableTimes
            ];
        }

        // Check proctor conflicts
        if ($this->checkProctorConflict($request->proctor_id, $startTime, $endTime)) {
            $availableTimes = $this->getAvailableProctorTimes($request->proctor_id, $request->exam_date);
            $conflicts['proctor'] = [
                'message' => 'Proctor is already assigned during this time.',
                'available_times' => $availableTimes
            ];
        }

        // Check section conflicts
        $existingSchedule = Schedule::where('section_id', $request->section_id)
            ->where('exam_date', $request->exam_date)
            ->where(function($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<=', $startTime)
                            ->where('end_time', '>=', $endTime);
                    });
            })->first();

        if ($existingSchedule) {
            $conflicts['section'] = [
                'message' => 'This section already has an exam scheduled during this time.',
            ];
        }

        return response()->json([
            'conflicts' => !empty($conflicts),
            'details' => $conflicts
        ]);
    }

    private function checkRoomConflict($roomId, $startTime, $endTime)
    {
        return Schedule::where('room_id', $roomId)
            ->where('exam_date', $startTime->format('Y-m-d'))
            ->where(function($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<=', $startTime)
                            ->where('end_time', '>=', $endTime);
                    });
            })
            ->exists();
    }

    private function checkProctorConflict($proctorId, $startTime, $endTime)
    {
        return Schedule::where('proctor_id', $proctorId)
            ->where('exam_date', $startTime->format('Y-m-d'))
            ->where(function($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<=', $startTime)
                            ->where('end_time', '>=', $endTime);
                    });
            })
            ->exists();
    }

    private function getAvailableRoomTimes($roomId, $date)
    {
        $schedules = Schedule::where('room_id', $roomId)
            ->where('exam_date', $date)
            ->orderBy('start_time')
            ->get();

        return $this->getAvailableTimeSlots($schedules);
    }

    private function getAvailableProctorTimes($proctorId, $date)
    {
        $schedules = Schedule::where('proctor_id', $proctorId)
            ->where('exam_date', $date)
            ->orderBy('start_time')
            ->get();

        return $this->getAvailableTimeSlots($schedules);
    }

    public function getAvailableTimes(Request $request)
    {
        try {
            $request->validate([
                'room_id' => 'required|exists:rooms,id',
                'section_id' => 'required|exists:sections,id',
                'exam_date' => 'required|date',
                'duration_hours' => 'required|integer|min:0|max:4',
                'duration_minutes' => 'required|integer|min:0|max:59'
            ]);

            $roomId = $request->room_id;
            $sectionId = $request->section_id;
            $examDate = $request->exam_date;
            $durationMinutes = ($request->duration_hours * 60) + $request->duration_minutes;

            $startOfDay = Carbon::parse($examDate)->setTime(7, 0);
            $endOfDay = Carbon::parse($examDate)->setTime(17, 0);

            // Get existing schedules for BOTH the room AND the section
            $existingSchedules = Schedule::where('exam_date', $examDate)
                ->where(function($query) use ($roomId, $sectionId) {
                    $query->where('room_id', $roomId)
                          ->orWhere('section_id', $sectionId);
                })
                ->orderBy('start_time')
                ->get();

            $availableTimes = [];
            $currentTime = $startOfDay->copy();

            while ($currentTime->copy()->addMinutes($durationMinutes)->lte($endOfDay)) {
                $timeSlotEnd = $currentTime->copy()->addMinutes($durationMinutes);
                $isAvailable = true;

                foreach ($existingSchedules as $schedule) {
                    $scheduleStart = Carbon::parse($schedule->start_time);
                    $scheduleEnd = Carbon::parse($schedule->end_time);

                    // Check if there's any overlap
                    if (($currentTime->lt($scheduleEnd) && $timeSlotEnd->gt($scheduleStart))) {
                        $isAvailable = false;
                        break;
                    }
                }

                if ($isAvailable) {
                    $availableTimes[] = [
                        'value' => $currentTime->format('H:i'),
                        'label' => $currentTime->format('h:i A'),
                        'end_time' => $timeSlotEnd->format('h:i A')
                    ];
                }
                
                // Always move to next 30-minute interval
                $currentTime->addMinutes(30);
            }

            return response()->json([
                'available_times' => $availableTimes,
                'exam_date' => $examDate
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error getting available times: ' . $e->getMessage()
            ], 500);
        }
    }

    public function verifyTime(Request $request)
    {
        try {
            $request->validate([
                'room_id' => 'required|exists:rooms,id',
                'exam_date' => 'required|date',
                'start_time' => 'required|date_format:H:i',
                'duration_hours' => 'required|integer|min:0|max:4',
                'duration_minutes' => 'required|integer|min:0|max:59'
            ]);

            $roomId = $request->room_id;
            $startTime = Carbon::parse($request->exam_date . ' ' . $request->start_time);
            $endTime = (clone $startTime)->addHours($request->duration_hours)->addMinutes($request->duration_minutes);

            $conflictingSchedule = Schedule::where('room_id', $roomId)
                ->where('exam_date', $request->exam_date)
                ->where(function($query) use ($startTime, $endTime) {
                    $query->whereBetween('start_time', [$startTime, $endTime])
                        ->orWhereBetween('end_time', [$startTime, $endTime])
                        ->orWhere(function($q) use ($startTime, $endTime) {
                            $q->where('start_time', '<=', $startTime)
                                ->where('end_time', '>=', $endTime);
                        });
                })
                ->first();

            return response()->json([
                'available' => !$conflictingSchedule,
                'message' => $conflictingSchedule ? 'Time slot is no longer available' : 'Time slot is available'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error verifying time: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getAvailableProctors(Request $request)
    {
        try {
            $request->validate([
                'exam_date' => 'required|date',
                'start_time' => 'required|date_format:H:i',
                'duration_hours' => 'required|integer|min:0|max:4',
                'duration_minutes' => 'required|integer|min:0|max:59'
            ]);

            $examDate = $request->exam_date;
            $durationHours = (int) $request->duration_hours;
            $durationMinutes = (int) $request->duration_minutes;
            
            $startTime = Carbon::parse($examDate . ' ' . $request->start_time);
            $endTime = (clone $startTime)->addHours($durationHours)->addMinutes($durationMinutes);

            // Get all proctors
            $allProctors = Proctor::all();

            // Get proctors who are busy during this time
            $busyProctorIds = Schedule::where('exam_date', $examDate)
                ->where(function($query) use ($startTime, $endTime) {
                    // Check if time overlaps
                    $query->where(function($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<', $endTime)
                          ->where('end_time', '>', $startTime);
                    });
                })
                ->pluck('proctor_id')
                ->toArray();

            // Build response with availability status
            $proctorsList = $allProctors->map(function($proctor) use ($busyProctorIds) {
                return [
                    'id' => $proctor->id,
                    'name' => $proctor->proctor_name,
                    'available' => !in_array($proctor->id, $busyProctorIds)
                ];
            });

            return response()->json([
                'proctors' => $proctorsList
            ]);
        } catch (\Exception $e) {
            \Log::error('Error getting available proctors: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error getting available proctors: ' . $e->getMessage()
            ], 500);
        }
    }

    private function validateScheduleTime($startTime, $endTime)
    {
        $start = Carbon::parse($startTime);
        $end = Carbon::parse($endTime);
        $examDate = $start->toDateString();

        // Check if within operating hours (7 AM - 5 PM)
        $startAllowed = Carbon::createFromFormat('Y-m-d H:i', $examDate . ' 07:00');
        $endAllowed = Carbon::createFromFormat('Y-m-d H:i', $examDate . ' 17:00');

        return $start->between($startAllowed, $endAllowed) && 
               $end->between($startAllowed, $endAllowed) &&
               $start->lt($end);
    }
}
