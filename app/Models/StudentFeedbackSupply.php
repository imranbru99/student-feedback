<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFeedbackSupply extends Model
{
    protected $table = 'b0357_supply';

    protected $fillable = ['contact_name', 'contract_until', 'tax_number', 'currency_code', 'pack_qty', 'last_cost'];

    protected $casts = ['contract_until' => 'date', 'last_cost' => 'decimal:2'];
}
