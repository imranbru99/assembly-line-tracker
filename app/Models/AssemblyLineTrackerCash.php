<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssemblyLineTrackerCash extends Model
{
    protected $table = 'b0202_cash';

    protected $fillable = ['payer_name', 'issued_on', 'money_state', 'currency_code', 'late_fee', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
