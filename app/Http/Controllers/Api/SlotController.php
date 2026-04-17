<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ParkingLocation;
use App\Models\ParkingSlot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SlotController extends Controller
{
    public function available(Request $request): JsonResponse
    {
        $query = ParkingSlot::where('is_available', true)
            ->with('location:id,name,address');

        if ($request->has('location_id')) {
            $query->where('parking_location_id', $request->location_id);
        }

        $slots = $query->get(['id', 'parking_location_id', 'slot_number', 'floor', 'is_available']);

        return response()->json([
            'slots' => $slots,
        ]);
    }

    public function index(int $locationId): JsonResponse
    {
        $location = ParkingLocation::findOrFail($locationId);
        $slots = $location->slots()
            ->select(['id', 'slot_number', 'floor', 'is_available'])
            ->get();

        return response()->json([
            'location' => $location->name,
            'slots' => $slots,
        ]);
    }
}
