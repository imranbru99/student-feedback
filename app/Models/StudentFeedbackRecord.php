<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFeedbackRecord extends Model
{
    protected $table = 'b0357_record';

    protected $fillable = ['student_code', 'course_name', 'enrolled_on', 'session_on', 'due_on', 'source_name'];

    protected $casts = ['enrolled_on' => 'date', 'session_on' => 'date', 'due_on' => 'date'];
}
