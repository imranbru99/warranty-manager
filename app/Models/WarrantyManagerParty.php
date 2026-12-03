<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarrantyManagerParty extends Model
{
    protected $table = 'b0778_party';

    protected $fillable = ['account_name', 'contact_name', 'priority_band', 'quantity_count', 'tax_amount', 'condition_note'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
