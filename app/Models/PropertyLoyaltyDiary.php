<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyLoyaltyDiary extends Model
{
    protected $table = 'b0447_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'entry_body', 'next_step', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime'];
}
