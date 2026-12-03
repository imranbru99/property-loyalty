<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyLoyaltyParty extends Model
{
    protected $table = 'b0447_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'account_note', 'priority_band', 'balance_due'];

    protected $casts = ['credit_ok' => 'boolean', 'balance_due' => 'decimal:2'];
}
