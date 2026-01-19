<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        $exams = [
            [
                'ay' => '2025-2026', 
                'semester' => '1st', 
                'term' => 'midterm', 
                'status' => 'active'
            ],
            [
                'ay' => '2025-2026', 
                'semester' => '1st', 
                'term' => 'final', 
                'status' => 'pending'
            ],
            [
                'ay' => '2025-2026', 
                'semester' => '2nd', 
                'term' => 'midterm', 
                'status' => 'pending'
            ],
            [
                'ay' => '2025-2026', 
                'semester' => '2nd', 
                'term' => 'final', 
                'status' => 'pending'
            ],
            [
                'ay' => '2024-2025', 
                'semester' => '2nd', 
                'term' => 'final', 
                'status' => 'completed',
            ],
            [
                'ay' => '2026-2027',
                'semester' => '1st', 
                'term' => 'midterm', 
                'status' => 'pending'
            ]
        ];

        foreach ($exams as $exam) {
            Exam::create($exam);
        }
    }
}