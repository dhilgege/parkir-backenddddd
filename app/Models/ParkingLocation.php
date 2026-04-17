<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ParkingLocation extends Model
{
    protected $fillable = [
        'name',
        'address',
        'total_slots',
        'available_slots',
        'hourly_rate',
        'open_time',
        'close_time',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'hourly_rate' => 'decimal:2',
            'open_time' => 'datetime:H:i:s',
            'close_time' => 'datetime:H:i:s',
            'is_active' => 'boolean',
        ];
    }

    public function slots(): HasMany
    {
        return $this->hasMany(ParkingSlot::class, 'parking_location_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'parking_location_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(ParkingTransaction::class, 'parking_location_id');
    }
}
