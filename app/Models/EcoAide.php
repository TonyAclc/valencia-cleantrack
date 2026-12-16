<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EcoAide extends Model
{
    protected $fillable = [
        'barangay_slug',
        'name',
        'role',
        'area',
        'contact',
        'on_duty',
    ];

    protected $casts = [
        'on_duty' => 'boolean',
    ];
}
