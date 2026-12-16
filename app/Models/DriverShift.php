<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverShift extends Model
{
    protected $fillable = [
        'barangay_slug',
        'barangay_name',
        'truck_code',
        'truck_name',
        'driver_id',
        'driver_name',
        'shift_date',
        'started_at',
        'ended_at',
        'start_time_label',
        'end_time_label',
        'duration_minutes',
        'puroks_cleared',
        'status',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'duration_minutes' => 'integer',
        'puroks_cleared' => 'integer',
    ];
}
