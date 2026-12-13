<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HaulRequest extends Model
{
    protected $fillable = [
        'code', 'barangay', 'waste_type', 'est_tons', 'urgency',
        'pickup_location', 'requested_by', 'assigned_unit', 'status',
    ];

    protected $casts = [
        'est_tons' => 'float',
    ];
}
