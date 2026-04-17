<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $vehicles = $request->user()->vehicles()
            ->select(['id', 'plate_number', 'vehicle_type', 'brand', 'color'])
            ->get();

        return response()->json([
            'vehicles' => $vehicles,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'plate_number' => 'required|string|max:20|unique:vehicles',
            'vehicle_type' => 'required|in:motor,mobil',
            'brand' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:30',
        ]);

        $vehicle = $request->user()->vehicles()->create([
            'plate_number' => strtoupper($request->plate_number),
            'vehicle_type' => $request->vehicle_type,
            'brand' => $request->brand,
            'color' => $request->color,
        ]);

        return response()->json([
            'message' => 'Vehicle added successfully',
            'vehicle' => $vehicle,
        ], 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $vehicle = $request->user()->vehicles()->findOrFail($id);

        return response()->json([
            'vehicle' => $vehicle,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $vehicle = $request->user()->vehicles()->findOrFail($id);

        $request->validate([
            'plate_number' => 'sometimes|string|max:20|unique:vehicles,plate_number,'.$id,
            'vehicle_type' => 'sometimes|in:motor,mobil',
            'brand' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:30',
        ]);

        $vehicle->update([
            'plate_number' => $request->plate_number ? strtoupper($request->plate_number) : $vehicle->plate_number,
            'vehicle_type' => $request->vehicle_type ?? $vehicle->vehicle_type,
            'brand' => $request->brand ?? $vehicle->brand,
            'color' => $request->color ?? $vehicle->color,
        ]);

        return response()->json([
            'message' => 'Vehicle updated successfully',
            'vehicle' => $vehicle,
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $vehicle = $request->user()->vehicles()->findOrFail($id);
        $vehicle->delete();

        return response()->json([
            'message' => 'Vehicle deleted successfully',
        ]);
    }
}
