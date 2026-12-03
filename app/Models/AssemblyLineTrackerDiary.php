<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssemblyLineTrackerDiary extends Model
{
    protected $table = 'b0202_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'attachment_ref', 'cost_impact', 'next_step', 'happened_on'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2', 'happened_on' => 'date'];
}
