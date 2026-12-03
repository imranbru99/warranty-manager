<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarrantyManagerCrew extends Model
{
    protected $table = 'b0778_crew';

    protected $fillable = ['phone_no', 'hired_on', 'skill_name', 'badge_code', 'crew_note', 'shift_name'];

    protected $casts = ['hired_on' => 'date'];
}
