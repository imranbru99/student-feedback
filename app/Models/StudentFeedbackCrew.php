<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFeedbackCrew extends Model
{
    protected $table = 'b0357_crew';

    protected $fillable = ['phone_no', 'hours_week', 'station_name', 'skill_name', 'language_name', 'hourly_rate'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
