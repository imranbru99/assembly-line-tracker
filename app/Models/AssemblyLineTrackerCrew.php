<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssemblyLineTrackerCrew extends Model
{
    protected $table = 'b0202_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'phone_no', 'active_crew', 'skill_name', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
