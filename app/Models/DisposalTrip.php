<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisposalTrip extends Model
{
    protected $fillable = [
        'code',
        'barangay_slug',
        'barangay_name',
        'truck_code',
        'truck_name',
        'plate',
        'driver_name',
        'puroks_collected',
        'puroks_count',
        'est_tons',
        'disposal_site',
        'logged_time',
    ];

    protected $casts = [
        'puroks_count' => 'integer',
        'est_tons' => 'float',
    ];
}
