<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Truck extends Model
{
    protected $fillable = [
        'code', 'barangay_slug', 'barangay_name', 'name', 'plate', 'driver_name', 'driver_phone', 'cluster',
        'waste_stream', 'capacity_tons', 'current_tonnage', 'fill_percent',
        'speed', 'fuel', 'status', 'current_location', 'lat', 'lng',
        'next_barangay', 'gps_updated_at',
    ];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
        'capacity_tons' => 'float',
        'current_tonnage' => 'float',
        'fill_percent' => 'integer',
        'speed' => 'integer',
        'fuel' => 'integer',
        'gps_updated_at' => 'datetime',
    ];
}
