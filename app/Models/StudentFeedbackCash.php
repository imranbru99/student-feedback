<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFeedbackCash extends Model
{
    protected $table = 'b0357_cash';

    protected $fillable = ['currency_code', 'due_on', 'net_amount', 'tax_amount', 'paid_amount', 'chase_on'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
