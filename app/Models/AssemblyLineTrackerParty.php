<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssemblyLineTrackerParty extends Model
{
    protected $table = 'b0202_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'opened_on', 'channel_name', 'external_ref'];

    protected $casts = ['opened_on' => 'date'];
}
