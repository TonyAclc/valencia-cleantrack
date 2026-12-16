<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurokSchedule extends Model
{
    protected $fillable = [
        'barangay_slug',
        'barangay_name',
        'purok_name',
        'collection_day',
        'time_window',
        'waste_type',
        'lat',
        'lng',
        'collected',
        'collected_at',
        'sort_order',
    ];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
        'collected' => 'boolean',
        'sort_order' => 'integer',
    ];
}
