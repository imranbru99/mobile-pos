<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MobilePosParty extends Model
{
    protected $table = 'b0051_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'opted_in', 'window_end'];

    protected $casts = ['last_visit_on' => 'date', 'opted_in' => 'boolean', 'window_end' => 'datetime'];
}
