<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['course_name' => 'Bachelor of Science in Computer Science', 'shortcut' => 'BSCS'],
            ['course_name' => 'Bachelor of Science in Civil Engineering', 'shortcut' => 'BSCE'],
            ['course_name' => 'Bachelor of Science in Business Administration', 'shortcut' => 'BSBA'],
            ['course_name' => 'Bachelor of Arts in Psychology', 'shortcut' => 'AB Psych'],
            ['course_name' => 'Bachelor of Elementary Education', 'shortcut' => 'BEEd']
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}