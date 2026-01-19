<?php

namespace Database\Seeders;

use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Room;
use App\Models\Proctor;
use App\Models\Section;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // Get some sample data from other tables
        $subjects = Subject::all();
        $rooms = Room::all();
        $proctors = Proctor::all();
        $sections = Section::all();
        $exams = \App\Models\Exam::all();

        if ($subjects->isEmpty() || $rooms->isEmpty() || $proctors->isEmpty() || $sections->isEmpty() || $exams->isEmpty()) {
            $this->command->info('Please run other seeders first');
            return;
        }

        // Clear existing schedules
        Schedule::truncate();

        // Create some sample schedules
        foreach ($sections as $section) {
            $subjects->where('course_id', $section->course_id)->take(3)->each(function ($subject) use ($rooms, $proctors, $section, $exams) {
                // Get midterm exam
                $midtermExam = $exams->where('term', 'midterm')->first();
                
                // Midterm exam schedule
                Schedule::create([
                    'exam_id' => $midtermExam->id,
                    'exam_date' => '2025-10-15',
                    'subject_id' => $subject->id,
                    'room_id' => $rooms->random()->id,
                    'proctor_id' => $proctors->random()->id,
                    'section_id' => $section->id,
                    'start_time' => Carbon::parse('2025-10-15 08:00:00'),
                    'end_time' => Carbon::parse('2025-10-15 09:30:00'),
                ]);

                // Get final exam
                $finalExam = $exams->where('term', 'final')->first();
                
                // Final exam schedule
                Schedule::create([
                    'exam_id' => $finalExam->id,
                    'exam_date' => '2025-12-15',
                    'subject_id' => $subject->id,
                    'room_id' => $rooms->random()->id,
                    'proctor_id' => $proctors->random()->id,
                    'section_id' => $section->id,
                    'start_time' => Carbon::parse('2025-12-15 13:00:00'),
                    'end_time' => Carbon::parse('2025-12-15 14:30:00'),
                ]);
            });
        }
    }
}