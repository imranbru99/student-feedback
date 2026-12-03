<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFeedbackParty extends Model
{
    protected $table = 'b0357_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'reference_code', 'source_name'];

    protected $casts = ['enrolled_on' => 'date'];
}
