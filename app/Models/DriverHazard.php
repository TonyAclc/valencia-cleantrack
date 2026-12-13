<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverHazard extends Model
{
    protected $fillable = [
        'code', 'unit_name', 'driver_name', 'icon', 'type', 'severity',
        'barangay', 'note', 'lat', 'lng', 'status',
    ];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
    ];
}
