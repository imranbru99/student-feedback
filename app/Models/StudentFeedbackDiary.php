<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFeedbackDiary extends Model
{
    protected $table = 'b0357_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'entry_body', 'severity', 'witness_name', 'minutes_spent'];

    protected $casts = ['follow_up_on' => 'date'];
}
