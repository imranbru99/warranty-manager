<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarrantyManagerRecord extends Model
{
    protected $table = 'b0778_record';

    protected $fillable = ['job_card', 'plate_no', 'priority_band', 'channel_name', 'approved_flag', 'source_name'];

    protected $casts = ['approved_flag' => 'boolean'];
}
