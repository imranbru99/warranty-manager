<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarrantyManagerDiary extends Model
{
    protected $table = 'b0778_diary';

    protected $fillable = ['witness_name', 'diary_note', 'happened_at', 'follow_up_on', 'closed_flag', 'severity'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
