<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['department_name' => 'College of Computer Studies', 'shortcut' => 'CCS'],
            ['department_name' => 'College of Engineering', 'shortcut' => 'COE'],
            ['department_name' => 'College of Business Administration', 'shortcut' => 'CBA'],
            ['department_name' => 'College of Arts and Sciences', 'shortcut' => 'CAS'],
            ['department_name' => 'College of Education', 'shortcut' => 'COEd']
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}