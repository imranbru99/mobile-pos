<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MobilePosCash extends Model
{
    protected $table = 'b0051_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'paid_amount', 'money_state', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'paid_amount' => 'decimal:2'];
}
