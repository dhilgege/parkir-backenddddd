<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ParkingLocation;
use App\Models\ParkingSlot;
use App\Models\ParkingTransaction;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function active(Request $request): JsonResponse
    {
        $transactions = ParkingTransaction::whereHas('vehicle', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })
            ->where('status', 'active')
            ->with(['location:id,name', 'vehicle:id,plate_number,vehicle_type', 'slot:id,slot_number'])
            ->get();

        return response()->json([
            'transactions' => $transactions,
        ]);
    }

    public function entry(Request $request): JsonResponse
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'parking_location_id' => 'required|exists:parking_locations,id',
            'slot_id' => 'nullable|exists:parking_slots,id',
        ]);

        $vehicle = Vehicle::findOrFail($request->vehicle_id);

        if ($vehicle->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Vehicle does not belong to user',
            ], 403);
        }

        $activeTransaction = ParkingTransaction::where('vehicle_id', $request->vehicle_id)
            ->where('status', 'active')
            ->first();

        if ($activeTransaction) {
            return response()->json([
                'message' => 'Vehicle already has an active parking transaction',
                'transaction' => $activeTransaction,
            ], 422);
        }

        $slot = null;
        if ($request->has('slot_id')) {
            $slot = ParkingSlot::where('id', $request->slot_id)
                ->where('parking_location_id', $request->parking_location_id)
                ->where('is_available', true)
                ->first();
        } else {
            $slot = ParkingSlot::where('parking_location_id', $request->parking_location_id)
                ->where('is_available', true)
                ->first();
        }

        $transaction = ParkingTransaction::create([
            'vehicle_id' => $request->vehicle_id,
            'parking_location_id' => $request->parking_location_id,
            'slot_id' => $slot?->id,
            'entry_time' => now(),
            'status' => 'active',
        ]);

        if ($slot) {
            $slot->update(['is_available' => false]);
        }

        $location = ParkingLocation::find($request->parking_location_id);
        $location?->decrement('available_slots');

        return response()->json([
            'message' => 'Vehicle entry recorded',
            'transaction' => $transaction->load(['location:id,name', 'vehicle:id,plate_number', 'slot:id,slot_number']),
        ], 201);
    }

    public function exit(Request $request): JsonResponse
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
        ]);

        $vehicle = Vehicle::findOrFail($request->vehicle_id);

        if ($vehicle->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Vehicle does not belong to user',
            ], 403);
        }

        $transaction = ParkingTransaction::where('vehicle_id', $request->vehicle_id)
            ->where('status', 'active')
            ->first();

        if (! $transaction) {
            return response()->json([
                'message' => 'No active parking transaction found for this vehicle',
            ], 422);
        }

        $transaction->update([
            'exit_time' => now(),
            'duration_minutes' => $transaction->calculateDuration(),
        ]);

        $transaction->update([
            'total_fee' => $transaction->calculateFee(),
            'status' => 'completed',
        ]);

        if ($transaction->slot) {
            $transaction->slot->update(['is_available' => true]);
        }

        if ($transaction->location) {
            $transaction->location->increment('available_slots');
        }

        return response()->json([
            'message' => 'Vehicle exit recorded',
            'transaction' => $transaction->fresh(['location:id,name', 'vehicle:id,plate_number', 'slot:id,slot_number']),
        ]);
    }
}
