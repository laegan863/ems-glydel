<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Course;
use App\Models\Section;
use App\Models\Room;
use App\Models\Proctor;
use App\Models\Exam;
use App\Models\Subject;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Faculty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Get counts for dashboard statistics
        $totalExams = Exam::count();
        $pendingExams = Exam::where('status', 'pending')->count();
        $publishedExams = Exam::where('status', 'published')->count();
        $finishedExams = Exam::where('status', 'finished')->count();
        
        $totalSchedules = Schedule::count();
        $totalRooms = Room::count();
        $totalProctors = Proctor::count();
        $totalSubjects = Subject::count();
        $totalCourses = Course::count();
        $totalSections = Section::count();

        // Get exam status data for pie chart
        $examStatusData = [
            'pending' => $pendingExams,
            'published' => $publishedExams,
            'finished' => $finishedExams
        ];

        // Get schedules by course for bar chart
        $courseScheduleData = [];
        $courses = Course::all();
        foreach ($courses as $course) {
            $scheduleCount = Schedule::whereHas('section', function($query) use ($course) {
                $query->where('course_id', $course->id);
            })->count();
            
            $courseScheduleData[] = [
                'course' => $course->shortcut,
                'count' => $scheduleCount
            ];
        }

        // Get recent schedules
        $recentSchedules = Schedule::with(['exam', 'subject', 'room', 'proctor', 'section'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.files.dashboard', compact(
            'totalExams',
            'pendingExams',
            'publishedExams',
            'finishedExams',
            'totalSchedules',
            'totalRooms',
            'totalProctors',
            'totalSubjects',
            'totalCourses',
            'totalSections',
            'examStatusData',
            'courseScheduleData',
            'recentSchedules'
        ));
    }

    public function reports()
    {
        // Get filter parameters
        $selectedExamId = request('exam_id');
        $reportType = request('report_type', 'faculty'); // default to faculty report
        $examStatus = request('exam_status', 'pending'); // default to pending

        // Get exams based on status filter
        $exams = Exam::where('status', $examStatus)->get();

        // Get all reference data for filters
        $courses = Course::all();
        $faculties = Faculty::with('department')->get();
        $rooms = Room::all();

        // Initialize report data arrays
        $facultyReportData = [];
        $courseReportData = [];
        $roomReportData = [];

        // Get schedules query
        $schedulesQuery = Schedule::with(['subject.faculty', 'room', 'proctor', 'section.course', 'exam']);
        
        if ($selectedExamId) {
            $schedulesQuery->where('exam_id', $selectedExamId);
        } else {
            $schedulesQuery->whereHas('exam', function($q) use ($examStatus) {
                $q->where('status', $examStatus);
            });
        }

        $schedules = $schedulesQuery->orderBy('exam_date')->orderBy('start_time')->get();

        // Organize data based on report type
        if ($reportType == 'faculty') {
            // Group by faculty
            foreach ($faculties as $faculty) {
                $facultySchedules = $schedules->filter(function($schedule) use ($faculty) {
                    return $schedule->subject && $schedule->subject->faculty_id == $faculty->id;
                });

                if ($facultySchedules->count() > 0) {
                    $facultyReportData[] = [
                        'faculty' => $faculty,
                        'schedules' => $facultySchedules
                    ];
                }
            }

            // Also get unassigned subjects
            $unassignedSchedules = $schedules->filter(function($schedule) {
                return $schedule->subject && $schedule->subject->faculty_id == null;
            });

            if ($unassignedSchedules->count() > 0) {
                $facultyReportData[] = [
                    'faculty' => (object)['faculty_name' => 'Unassigned', 'email' => null, 'contact_number' => null],
                    'schedules' => $unassignedSchedules
                ];
            }
        } elseif ($reportType == 'course') {
            // Group by course
            foreach ($courses as $course) {
                $courseSchedules = $schedules->filter(function($schedule) use ($course) {
                    return $schedule->section && $schedule->section->course_id == $course->id;
                });

                if ($courseSchedules->count() > 0) {
                    $courseReportData[] = [
                        'course' => $course,
                        'schedules' => $courseSchedules
                    ];
                }
            }
        } elseif ($reportType == 'room') {
            // Group by room
            foreach ($rooms as $room) {
                $roomSchedules = $schedules->where('room_id', $room->id);

                if ($roomSchedules->count() > 0) {
                    $roomReportData[] = [
                        'room' => $room,
                        'schedules' => $roomSchedules
                    ];
                }
            }
        }

        // Get selected exam details for header
        $selectedExam = $selectedExamId ? Exam::find($selectedExamId) : null;

        return view('admin.files.reports', compact(
            'exams',
            'courses',
            'faculties',
            'rooms',
            'reportType',
            'examStatus',
            'selectedExamId',
            'selectedExam',
            'facultyReportData',
            'courseReportData',
            'roomReportData'
        ));
    }

    public function downloadReportPdf()
    {
        // Get filter parameters
        $selectedExamId = request('exam_id');
        $reportType = request('report_type', 'faculty');
        $examStatus = request('exam_status', 'pending');

        // Get all reference data
        $courses = Course::all();
        $faculties = Faculty::with('department')->get();
        $rooms = Room::all();

        // Initialize report data arrays
        $facultyReportData = [];
        $courseReportData = [];
        $roomReportData = [];

        // Get schedules query
        $schedulesQuery = Schedule::with(['subject.faculty', 'room', 'proctor', 'section.course', 'exam']);
        
        if ($selectedExamId) {
            $schedulesQuery->where('exam_id', $selectedExamId);
        } else {
            $schedulesQuery->whereHas('exam', function($q) use ($examStatus) {
                $q->where('status', $examStatus);
            });
        }

        $schedules = $schedulesQuery->orderBy('exam_date')->orderBy('start_time')->get();

        // Organize data based on report type
        if ($reportType == 'faculty') {
            foreach ($faculties as $faculty) {
                $facultySchedules = $schedules->filter(function($schedule) use ($faculty) {
                    return $schedule->subject && $schedule->subject->faculty_id == $faculty->id;
                });

                if ($facultySchedules->count() > 0) {
                    $facultyReportData[] = [
                        'faculty' => $faculty,
                        'schedules' => $facultySchedules
                    ];
                }
            }

            $unassignedSchedules = $schedules->filter(function($schedule) {
                return $schedule->subject && $schedule->subject->faculty_id == null;
            });

            if ($unassignedSchedules->count() > 0) {
                $facultyReportData[] = [
                    'faculty' => (object)['faculty_name' => 'Unassigned'],
                    'schedules' => $unassignedSchedules
                ];
            }
        } elseif ($reportType == 'course') {
            foreach ($courses as $course) {
                $courseSchedules = $schedules->filter(function($schedule) use ($course) {
                    return $schedule->section && $schedule->section->course_id == $course->id;
                });

                if ($courseSchedules->count() > 0) {
                    $courseReportData[] = [
                        'course' => $course,
                        'schedules' => $courseSchedules
                    ];
                }
            }
        } elseif ($reportType == 'room') {
            foreach ($rooms as $room) {
                $roomSchedules = $schedules->where('room_id', $room->id);

                if ($roomSchedules->count() > 0) {
                    $roomReportData[] = [
                        'room' => $room,
                        'schedules' => $roomSchedules
                    ];
                }
            }
        }

        $selectedExam = $selectedExamId ? Exam::find($selectedExamId) : null;

        // Generate filename
        $filename = 'report_' . $reportType . '_' . $examStatus;
        if ($selectedExam) {
            $filename .= '_' . str_replace(['/', ' '], '_', $selectedExam->ay) . '_' . $selectedExam->semester . '_' . $selectedExam->term;
        }
        $filename .= '_' . date('Ymd_His') . '.pdf';

        $pdf = Pdf::loadView('admin.pdf.report', compact(
            'reportType',
            'selectedExam',
            'examStatus',
            'facultyReportData',
            'courseReportData',
            'roomReportData'
        ));

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download($filename);
    }

    // Department Methods
    public function departments()
    {
        return view('admin.files.departments', [
            'departments' => Department::all(),
        ]);
    }

    public function store_department(Request $request)
    {
        $validatedData = $request->validate([
            'department_name' => 'unique:departments,department_name|required|string|max:255',
            'shortcut' => 'nullable|string',
        ]);

        Department::create($validatedData);

        return redirect()->route('admin.departments')->with('success', 'Department created successfully.');
    }

    public function update_department(Request $request, $id)
    {
        $validatedData = $request->validate([
            'department_name' => 'required|string|max:255|unique:departments,department_name,'.$id,
            'shortcut' => 'nullable|string',
        ]);

        Department::findOrFail($id)->update($validatedData);

        return redirect()->route('admin.departments')->with('success', 'Department updated successfully.');
    }

    public function delete_department($id)
    {
        Department::findOrFail($id)->delete();
        return redirect()->route('admin.departments')->with('success', 'Department deleted successfully.');
    }

    // Course Methods
    public function store_course(Request $request)
    {
        $validatedData = $request->validate([
            'course_name' => 'unique:courses,course_name|required|string|max:255',
            'shortcut' => 'nullable|string',
        ]);

        Course::create($validatedData);

        return redirect()->route('admin.courses')->with('success', 'Course created successfully.');
    }

    public function update_course(Request $request, $id)
    {
        $validatedData = $request->validate([
            'course_name' => 'required|string|max:255|unique:courses,course_name,'.$id,
            'shortcut' => 'nullable|string',
        ]);

        Course::findOrFail($id)->update($validatedData);

        return redirect()->route('admin.courses')->with('success', 'Course updated successfully.');
    }

    public function delete_course($id)
    {
        Course::findOrFail($id)->delete();
        return redirect()->route('admin.courses')->with('success', 'Course deleted successfully.');
    }

    // Section Methods
    public function store_section(Request $request)
    {
        $validatedData = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'yearlvl' => 'required|string|max:255',
            'section_name' => 'unique:sections,section_name|required|string|max:255',
        ]);

        Section::create($validatedData);

        return redirect()->back()->with('success', 'Section created successfully.');
    }

    public function update_section(Request $request, $id)
    {
        $validatedData = $request->validate([
            'section_name' => 'required|string|max:255|unique:sections,section_name,'.$id,
            'course_id' => 'required|exists:courses,id',
            'yearlvl' => 'required|string|max:255',
        ]);

        Section::findOrFail($id)->update($validatedData);

        return redirect()->back()->with('success', 'Section updated successfully.');
    }

    public function delete_section($id)
    {
        Section::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Section deleted successfully.');
    }

    // Room Methods
    public function store_room(Request $request)
    {
        $validatedData = $request->validate([
            'room_number' => 'unique:rooms,room_number|required|string|max:255',
            'location' => 'required|string|max:255',
        ]);

        Room::create($validatedData);

        return redirect()->route('admin.rooms')->with('success', 'Room created successfully.');
    }

    public function update_room(Request $request, $id)
    {
        $validatedData = $request->validate([
            'room_number' => 'required|string|max:255|unique:rooms,room_number,'.$id,
            'location' => 'required|string|max:255',
        ]);

        Room::findOrFail($id)->update($validatedData);

        return redirect()->route('admin.rooms')->with('success', 'Room updated successfully.');
    }

    public function delete_room($id)
    {
        Room::findOrFail($id)->delete();
        return redirect()->route('admin.rooms')->with('success', 'Room deleted successfully.');
    }

    // Proctor Methods
    public function store_proctor(Request $request)
    {
        $validatedData = $request->validate([
            'proctor_name' => 'unique:proctors,proctor_name|required|string|max:255',
        ]);

        Proctor::create($validatedData);

        return redirect()->route('admin.proctors')->with('success', 'Proctor created successfully.');
    }

    public function update_proctor(Request $request, $id)
    {
        $validatedData = $request->validate([
            'proctor_name' => 'required|string|max:255|unique:proctors,proctor_name,'.$id,
        ]);

        Proctor::findOrFail($id)->update($validatedData);

        return redirect()->route('admin.proctors')->with('success', 'Proctor updated successfully.');
    }

    public function delete_proctor($id)
    {
        Proctor::findOrFail($id)->delete();
        return redirect()->route('admin.proctors')->with('success', 'Proctor deleted successfully.');
    }

    // Exam Methods
    public function store_exam(Request $request)
    {
        $validatedData = $request->validate([
            'ay' => 'required|string|max:255',
            'semester' => 'required|string|max:255',
            'term' => 'required|string|max:255'
        ]);

        Exam::create($validatedData);

        return redirect()->route('admin.exams')->with('success', 'Exam created successfully.');
    }

    public function update_exam(Request $request, $id)
    {
        $validatedData = $request->validate([
            'ay' => 'required|string|max:255',
            'semester' => 'required|string|max:255',
        ]);

        Exam::findOrFail($id)->update($validatedData);

        return redirect()->route('admin.exams')->with('success', 'Exam updated successfully.');
    }

    public function delete_exam($id)
    {
        Exam::findOrFail($id)->delete();
        return redirect()->route('admin.exams')->with('success', 'Exam deleted successfully.');
    }

    public function updateExamStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,published,finished'
        ]);

        $exam = Exam::findOrFail($id);
        $exam->update(['status' => $request->status]);

        $statusText = $request->status === 'published' ? 'published' : 'finished';
        return redirect()->route('admin.exams')->with('success', "Exam $statusText successfully.");
    }

    // Subject Methods
    public function store_subject(Request $request)
    {
        $validatedData = $request->validate([
            'subject_code' => 'required|string|max:255',
            'subject_name' => 'required|string|max:255',
            'course_id' => 'required',
            'yearlvl' => 'required|integer|min:1|max:4',
            'faculty_id' => 'nullable|exists:faculties,id',
        ]);

        Subject::create($validatedData);

        return redirect()->route('admin.subjects')->with('success', 'Subject created successfully.');
    }

    public function update_subject(Request $request, $id)
    {
        $validatedData = $request->validate([
            'subject_code' => 'required|string|max:255',
            'subject_name' => 'required|string|max:255',
            'course_id' => 'required',
            'yearlvl' => 'required|integer|min:1|max:4',
            'faculty_id' => 'nullable|exists:faculties,id',
        ]);

        Subject::findOrFail($id)->update($validatedData);

        return redirect()->route('admin.subjects')->with('success', 'Subject updated successfully.');
    }

    public function delete_subject($id)
    {
        Subject::findOrFail($id)->delete();
        return redirect()->route('admin.subjects')->with('success', 'Subject deleted successfully.');
    }

    // Faculty Methods
    public function faculties()
    {
        $faculties = Faculty::with('department')->get();
        $departments = Department::all();
        return view('admin.files.faculties', compact('faculties', 'departments'));
    }

    public function store_faculty(Request $request)
    {
        $validatedData = $request->validate([
            'faculty_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'contact_number' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        Faculty::create($validatedData);

        return redirect()->route('admin.faculties')->with('success', 'Faculty created successfully.');
    }

    public function update_faculty(Request $request, $id)
    {
        $validatedData = $request->validate([
            'faculty_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'contact_number' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        Faculty::findOrFail($id)->update($validatedData);

        return redirect()->route('admin.faculties')->with('success', 'Faculty updated successfully.');
    }

    public function delete_faculty($id)
    {
        Faculty::findOrFail($id)->delete();
        return redirect()->route('admin.faculties')->with('success', 'Faculty deleted successfully.');
    }

    // User Management Methods
    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        $departments = Department::all();
        return view('admin.files.users', compact('users', 'departments'));
    }

    public function store_user(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,staff,faculty',
            'department' => 'nullable|string|max:255',
            'status' => 'required|in:0,1',
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);

        User::create($validatedData);

        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    public function update_user(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,staff,faculty',
            'department' => 'nullable|string|max:255',
            'status' => 'required|in:0,1',
        ]);

        // Only update password if provided
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:8',
            ]);
            $validatedData['password'] = Hash::make($request->password);
        }

        User::findOrFail($id)->update($validatedData);

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function delete_user($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent deleting own account
        if ($user->id == auth()->id()) {
            return redirect()->route('admin.users')->with('error', 'Cannot delete your own account.');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }
}
