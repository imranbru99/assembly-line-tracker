<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssemblyLineTrackerRecord extends Model
{
    protected $table = 'b0202_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'owner_name', 'location_name', 'quantity_count'];

    protected $casts = [];
}
