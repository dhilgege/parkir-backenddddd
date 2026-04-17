<?php

namespace Database\Seeders;

use App\Models\ParkingLocation;
use App\Models\ParkingSlot;
use Illuminate\Database\Seeder;

class ParkingSeeder extends Seeder
{
    public function run(): void
    {
        $location = ParkingLocation::create([
            'name' => 'Mall Central Parking',
            'address' => 'Jl. Sudirman No. 123, Jakarta',
            'total_slots' => 100,
            'available_slots' => 80,
            'hourly_rate' => 10000,
            'open_time' => '06:00:00',
            'close_time' => '22:00:00',
            'is_active' => true,
        ]);

        for ($i = 1; $i <= 100; $i++) {
            ParkingSlot::create([
                'parking_location_id' => $location->id,
                'slot_number' => 'A-'.str_pad($i, 3, '0', STR_PAD_LEFT),
                'floor' => $i > 50 ? 2 : 1,
                'is_available' => true,
            ]);
        }

        $location2 = ParkingLocation::create([
            'name' => 'Office Tower Parking',
            'address' => 'Jl. Thamrin No. 456, Jakarta',
            'total_slots' => 50,
            'available_slots' => 45,
            'hourly_rate' => 15000,
            'open_time' => '07:00:00',
            'close_time' => '20:00:00',
            'is_active' => true,
        ]);

        for ($i = 1; $i <= 50; $i++) {
            ParkingSlot::create([
                'parking_location_id' => $location2->id,
                'slot_number' => 'B-'.str_pad($i, 3, '0', STR_PAD_LEFT),
                'floor' => 1,
                'is_available' => true,
            ]);
        }
    }
}
