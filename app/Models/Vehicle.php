<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = ['name', 'plate_number', 'image', 'type', 'status'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
    public function fuelLogs(): HasMany
    {
        return $this->hasMany(FuelLog::class);
    }
    public function serviceLogs(): HasMany
    {
        return $this->hasMany(ServiceLog::class);
    }
}
