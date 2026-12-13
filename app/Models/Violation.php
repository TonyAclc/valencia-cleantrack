<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Violation extends Model
{
    protected $fillable = ['code', 'barangay', 'purok', 'subject', 'description', 'reported_by', 'status'];
}
