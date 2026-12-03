<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyLoyaltySupply extends Model
{
    protected $table = 'b0447_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'last_cost', 'contact_name', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
