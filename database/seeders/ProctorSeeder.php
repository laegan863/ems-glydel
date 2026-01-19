<?php

namespace Database\Seeders;

use App\Models\Proctor;
use Illuminate\Database\Seeder;

class ProctorSeeder extends Seeder
{
    public function run(): void
    {
        $proctors = [
            ['proctor_name' => 'John Smith'],
            ['proctor_name' => 'Maria Garcia'],
            ['proctor_name' => 'David Johnson'],
            ['proctor_name' => 'Sarah Wilson'],
            ['proctor_name' => 'Michael Brown']
        ];

        foreach ($proctors as $proctor) {
            Proctor::create($proctor);
        }
    }
}