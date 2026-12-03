<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutoCrmCrew extends Model
{
    protected $table = 'b0737_crew';

    protected $fillable = ['role_title', 'active_crew', 'station_name', 'review_on', 'overtime_ok', 'language_name'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
