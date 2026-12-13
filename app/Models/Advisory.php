<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Advisory extends Model
{
    protected $fillable = ['title', 'message', 'severity', 'author', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
