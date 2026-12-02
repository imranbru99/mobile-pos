<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MobilePosDiary extends Model
{
    protected $table = 'b0051_diary';

    protected $fillable = ['entry_title', 'happened_at', 'follow_up_on', 'public_flag', 'next_step', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'public_flag' => 'boolean'];
}
