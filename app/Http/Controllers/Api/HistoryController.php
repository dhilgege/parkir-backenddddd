<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ParkingTransaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $transactions = ParkingTransaction::whereHas('vehicle', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })
            ->where('status', 'completed')
            ->with(['location:id,name', 'vehicle:id,plate_number,vehicle_type', 'slot:id,slot_number'])
            ->orderBy('exit_time', 'desc')
            ->get();

        return response()->json([
            'history' => $transactions,
        ]);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $transaction = ParkingTransaction::whereHas('vehicle', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })
            ->with(['location:id,name,address', 'vehicle:id,plate_number,vehicle_type,brand,color', 'slot:id,slot_number,floor', 'booking:id,booking_code'])
            ->findOrFail($id);

        return response()->json([
            'transaction' => $transaction,
        ]);
    }
}
