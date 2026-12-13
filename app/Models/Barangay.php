<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barangay extends Model
{
    protected $fillable = [
        'slug', 'name', 'cluster', 'captain', 'officer', 'contact',
        'lat', 'lng', 'purok_count', 'mrf_status', 'mrf_capacity',
        'truck_unit', 'truck_plate', 'driver_name', 'driver_phone', 'approach_road',
    ];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
        'purok_count' => 'integer',
        'mrf_capacity' => 'integer',
    ];
}
