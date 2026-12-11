<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class HmsLabSeeder extends Seeder
{
    public function run(): void
    {
        $standard = RoomType::create([
            'name' => 'Standard Room',
            'base_rate' => 350000,
            'capacity' => 2,
            'description' => 'Twin/Double bed, AC, TV, Wi-Fi'
        ]);

        $deluxe = RoomType::create([
            'name' => 'Deluxe Room',
            'base_rate' => 550000,
            'capacity' => 2,
            'description' => 'King bed, Balkon, Minibar, Water Heater'
        ]);

        $suite = RoomType::create([
            'name' => 'Executive Suite',
            'base_rate' => 950000,
            'capacity' => 4,
            'description' => 'Ruang tamu terpisah, Bathtub, Breakfast 2 pax'
        ]);

        foreach (['101', '102', '103', '104'] as $num) {
            Room::create([
                'room_type_id' => $standard->id,
                'room_number' => $num,
                'floor' => '1',
                'status' => 'vacant_clean',
            ]);
        }

        foreach (['201', '202', '203', '204'] as $num) {
            Room::create([
                'room_type_id' => $deluxe->id,
                'room_number' => $num,
                'floor' => '2',
                'status' => 'vacant_clean',
            ]);
        }

        foreach (['301', '302'] as $num) {
            Room::create([
                'room_type_id' => $suite->id,
                'room_number' => $num,
                'floor' => '3',
                'status' => 'vacant_clean',
            ]);
        }
    }
}