<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\Course;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $bscs = Course::where('shortcut', 'BSCS')->first();
        $bsce = Course::where('shortcut', 'BSCE')->first();
        $bsba = Course::where('shortcut', 'BSBA')->first();

        $subjects = [
            ['subject_code' => 'CS101', 'subject_name' => 'Introduction to Programming', 'course_id' => $bscs->id],
            ['subject_code' => 'CS102', 'subject_name' => 'Data Structures and Algorithms', 'course_id' => $bscs->id],
            ['subject_code' => 'CE101', 'subject_name' => 'Engineering Mathematics', 'course_id' => $bsce->id],
            ['subject_code' => 'BA101', 'subject_name' => 'Principles of Management', 'course_id' => $bsba->id],
            ['subject_code' => 'BA102', 'subject_name' => 'Financial Accounting', 'course_id' => $bsba->id]
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }
    }
}