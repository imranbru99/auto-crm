<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutoCrmSupply extends Model
{
    protected $table = 'b0737_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'last_cost', 'lead_days', 'contact_name', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
