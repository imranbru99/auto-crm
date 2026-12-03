<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutoCrmCash extends Model
{
    protected $table = 'b0737_cash';

    protected $fillable = ['payer_name', 'paid_amount', 'method_name', 'money_state', 'receipt_sent', 'approved_flag'];

    protected $casts = ['paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
