<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarrantyManagerCash extends Model
{
    protected $table = 'b0778_cash';

    protected $fillable = ['currency_code', 'approved_flag', 'money_note', 'issued_on', 'due_on', 'money_state'];

    protected $casts = ['approved_flag' => 'boolean', 'issued_on' => 'date', 'due_on' => 'date'];
}
