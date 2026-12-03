<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssemblyLineTrackerSupply extends Model
{
    protected $table = 'b0202_supply';

    protected $fillable = ['item_name', 'pack_qty', 'lead_days', 'preferred', 'warehouse_name', 'supply_note'];

    protected $casts = ['preferred' => 'boolean'];
}
