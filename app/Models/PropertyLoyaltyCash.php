<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyLoyaltyCash extends Model
{
    protected $table = 'b0447_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'currency_code', 'approved_flag', 'paid_amount', 'method_name'];

    protected $casts = ['receipt_sent' => 'boolean', 'approved_flag' => 'boolean', 'paid_amount' => 'decimal:2'];
}
