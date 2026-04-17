<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ParkingLocation;
use Illuminate\Http\JsonResponse;

class LocationController extends Controller
{
    public function index(): JsonResponse
    {
        $locations = ParkingLocation::where('is_active', true)
            ->select(['id', 'name', 'address', 'total_slots', 'available_slots', 'hourly_rate', 'open_time', 'close_time'])
            ->get();

        return response()->json([
            'locations' => $locations,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $location = ParkingLocation::findOrFail($id);

        return response()->json([
            'location' => [
                'id' => $location->id,
                'name' => $location->name,
                'address' => $location->address,
                'total_slots' => $location->total_slots,
                'available_slots' => $location->available_slots,
                'hourly_rate' => $location->hourly_rate,
                'open_time' => $location->open_time,
                'close_time' => $location->close_time,
                'is_active' => $location->is_active,
            ],
        ]);
    }

    public function slots(int $id): JsonResponse
    {
        $location = ParkingLocation::findOrFail($id);
        $slots = $location->slots()
            ->select(['id', 'slot_number', 'floor', 'is_available'])
            ->get();

        return response()->json([
            'location' => $location->name,
            'slots' => $slots,
        ]);
    }
}
