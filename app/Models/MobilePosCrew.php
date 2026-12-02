<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MobilePosCrew extends Model
{
    protected $table = 'b0051_crew';

    protected $fillable = ['crew_name', 'shift_name', 'phone_no', 'hired_on', 'station_name', 'emergency_name'];

    protected $casts = ['hired_on' => 'date'];
}
