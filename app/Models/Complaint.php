<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = [
        'code', 'reporter_name', 'phone', 'barangay', 'purok', 'address',
        'type', 'details', 'photo_url', 'status', 'assigned_truck', 'action_note',
    ];
}
