<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MobilePosRecord extends Model
{
    protected $table = 'b0051_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'taxable_item', 'priority_band', 'channel_name'];

    protected $casts = ['taxable_item' => 'boolean'];
}
