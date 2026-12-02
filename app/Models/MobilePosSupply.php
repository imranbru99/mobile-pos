<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MobilePosSupply extends Model
{
    protected $table = 'b0051_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'contract_until', 'supply_note', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
