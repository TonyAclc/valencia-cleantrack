<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RadioMessage extends Model
{
    protected $fillable = ['truck_code', 'truck_name', 'sender_role', 'sender_name', 'message'];
}
