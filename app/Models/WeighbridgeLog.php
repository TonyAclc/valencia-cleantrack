<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeighbridgeLog extends Model
{
    protected $fillable = [
        'ticket', 'truck_name', 'plate', 'driver_name', 'sector',
        'gross_tons', 'tare_tons', 'net_tons', 'cell', 'logged_time',
    ];

    protected $casts = [
        'gross_tons' => 'float',
        'tare_tons' => 'float',
        'net_tons' => 'float',
    ];
}
