<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            ['room_number' => '101', 'location' => 'Main Building First Floor'],
            ['room_number' => '201', 'location' => 'Main Building Second Floor'],
            ['room_number' => '301', 'location' => 'IT Building Third Floor'],
            ['room_number' => '401', 'location' => 'Engineering Building Fourth Floor'],
            ['room_number' => 'LAB-1', 'location' => 'Computer Laboratory Building']
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}