<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RouteStop extends Model
{
    protected $fillable = [
        'truck_code', 'stop_key', 'sort_order', 'barangay', 'checkpoint',
        'lat', 'lng', 'est_tons', 'eta', 'done', 'done_at', 'is_landfill',
    ];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
        'est_tons' => 'float',
        'done' => 'boolean',
        'is_landfill' => 'boolean',
    ];
}
