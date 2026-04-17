<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParkingTransaction extends Model
{
    protected $fillable = [
        'booking_id',
        'vehicle_id',
        'parking_location_id',
        'slot_id',
        'entry_time',
        'exit_time',
        'duration_minutes',
        'total_fee',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'entry_time' => 'datetime',
            'exit_time' => 'datetime',
            'duration_minutes' => 'integer',
            'total_fee' => 'decimal:2',
            'status' => 'string',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(ParkingLocation::class, 'parking_location_id');
    }

    public function slot(): BelongsTo
    {
        return $this->belongsTo(ParkingSlot::class, 'slot_id');
    }

    public function calculateFee(): float
    {
        $location = $this->location;
        $hourlyRate = (float) $location->hourly_rate;
        $hours = ceil($this->duration_minutes / 60);

        return $hourlyRate * $hours;
    }

    public function calculateDuration(): int
    {
        if ($this->exit_time && $this->entry_time) {
            return $this->entry_time->diffInMinutes($this->exit_time);
        }

        return now()->diffInMinutes($this->entry_time);
    }
}
