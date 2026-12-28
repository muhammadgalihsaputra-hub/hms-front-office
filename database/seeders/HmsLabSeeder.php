<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class HmsLabSeeder extends Seeder
{
    public function run(): void
    {
        $standard = RoomType::firstOrCreate(
            ['name' => 'Standard Room'],
            ['code' => 'STD', 'base_rate' => 350000, 'capacity' => 2, 'description' => 'Standard Room']
        );

        $deluxe = RoomType::firstOrCreate(
            ['name' => 'Deluxe Room'],
            ['code' => 'DLX', 'base_rate' => 550000, 'capacity' => 2, 'description' => 'Deluxe Room']
        );

        $suite = RoomType::firstOrCreate(
            ['name' => 'Executive Suite'],
            ['code' => 'STE', 'base_rate' => 950000, 'capacity' => 4, 'description' => 'Executive Suite']
        );

        // Lantai 1: 101 - 110 (10 Kamar Standard)
        foreach (range(101, 110) as $num) {
            Room::firstOrCreate(
                ['room_number' => (string) $num],
                ['room_type_id' => $standard->id, 'floor' => '1', 'status' => 'vci']
            );
        }

        // Lantai 2: 201 - 210 (10 Kamar Deluxe)
        foreach (range(201, 210) as $num) {
            Room::firstOrCreate(
                ['room_number' => (string) $num],
                ['room_type_id' => $deluxe->id, 'floor' => '2', 'status' => 'vci']
            );
        }

        // Lantai 3: 301 - 310 (10 Kamar Suite)
        foreach (range(301, 310) as $num) {
            Room::firstOrCreate(
                ['room_number' => (string) $num],
                ['room_type_id' => $suite->id, 'floor' => '3', 'status' => 'vci']
            );
        }

        // Seragamkan status lama ke vci
        Room::whereIn('status', ['vacant_clean', 'vacant_dirty', 'occupied', 'occupied_dirty', 'out_of_order'])
            ->update(['status' => 'vci']);
    }
}