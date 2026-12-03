<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutoCrmRecord extends Model
{
    protected $table = 'b0737_record';

    protected $fillable = ['job_card', 'plate_no', 'opened_on', 'window_end', 'renewal_on', 'sequence_no'];

    protected $casts = ['opened_on' => 'date', 'window_end' => 'datetime', 'renewal_on' => 'date'];
}
