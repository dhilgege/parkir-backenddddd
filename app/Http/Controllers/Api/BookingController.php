<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ParkingLocation;
use App\Models\ParkingSlot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $bookings = $request->user()->bookings()
            ->with(['location:id,name', 'vehicle:id,plate_number,vehicle_type'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'bookings' => $bookings,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'parking_location_id' => 'required|exists:parking_locations,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'nullable',
        ]);

        $location = ParkingLocation::findOrFail($request->parking_location_id);

        $availableSlot = null;
        if ($request->has('slot_id')) {
            $availableSlot = ParkingSlot::where('id', $request->slot_id)
                ->where('parking_location_id', $request->parking_location_id)
                ->where('is_available', true)
                ->first();

            if (! $availableSlot) {
                return response()->json([
                    'message' => 'Slot is not available',
                ], 422);
            }
        } else {
            $availableSlot = ParkingSlot::where('parking_location_id', $request->parking_location_id)
                ->where('is_available', true)
                ->first();

            if (! $availableSlot) {
                return response()->json([
                    'message' => 'No available slots at this location',
                ], 422);
            }
        }

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'parking_location_id' => $request->parking_location_id,
            'slot_id' => $availableSlot?->id,
            'vehicle_id' => $request->vehicle_id,
            'booking_date' => $request->booking_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => 'confirmed',
            'booking_code' => Booking::generateBookingCode(),
        ]);

        if ($availableSlot) {
            $availableSlot->update(['is_available' => false]);
        }

        $location->decrement('available_slots');

        return response()->json([
            'message' => 'Booking created successfully',
            'booking' => $booking->load(['location:id,name', 'vehicle:id,plate_number,vehicle_type']),
        ], 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $booking = $request->user()->bookings()
            ->with(['location:id,name,address', 'vehicle:id,plate_number,vehicle_type,brand,color', 'slot:id,slot_number,floor'])
            ->findOrFail($id);

        return response()->json([
            'booking' => $booking,
        ]);
    }

    public function cancel(Request $request, int $id): JsonResponse
    {
        $booking = $request->user()->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->findOrFail($id);

        $booking->update(['status' => 'cancelled']);

        if ($booking->slot) {
            $booking->slot->update(['is_available' => true]);
        }

        if ($booking->location) {
            $booking->location->increment('available_slots');
        }

        return response()->json([
            'message' => 'Booking cancelled successfully',
        ]);
    }
}
