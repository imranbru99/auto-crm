<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutoCrmDiary extends Model
{
    protected $table = 'b0737_diary';

    protected $fillable = ['owner_name', 'location_name', 'attachment_ref', 'next_step', 'diary_note', 'happened_at'];

    protected $casts = ['happened_at' => 'datetime'];
}
