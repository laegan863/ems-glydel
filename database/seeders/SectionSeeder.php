<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Section;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    public function run(): void
    {
        $bscs = Course::where('shortcut', 'BSCS')->first();
        $bsce = Course::where('shortcut', 'BSCE')->first();
        $bsba = Course::where('shortcut', 'BSBA')->first();

        $sections = [
            ['section_name' => 'BSCS-1A', 'yearlvl' => '1', 'course_id' => $bscs->id],
            ['section_name' => 'BSCS-2A', 'yearlvl' => '2', 'course_id' => $bscs->id],
            ['section_name' => 'BSCE-1A', 'yearlvl' => '1', 'course_id' => $bsce->id],
            ['section_name' => 'BSBA-1A', 'yearlvl' => '1', 'course_id' => $bsba->id],
            ['section_name' => 'BSBA-2A', 'yearlvl' => '2', 'course_id' => $bsba->id]
        ];

        foreach ($sections as $section) {
            Section::create($section);
        }
    }
}