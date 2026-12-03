<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyLoyaltyRecord extends Model
{
    protected $table = 'b0447_record';

    protected $fillable = ['member_code', 'points_balance', 'tier_name', 'money_amount', 'tax_amount', 'source_name'];

    protected $casts = ['money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
