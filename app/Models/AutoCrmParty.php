<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutoCrmParty extends Model
{
    protected $table = 'b0737_party';

    protected $fillable = ['account_name', 'contact_name', 'due_on', 'priority_band', 'window_end', 'condition_note'];

    protected $casts = ['due_on' => 'date', 'window_end' => 'datetime'];
}
