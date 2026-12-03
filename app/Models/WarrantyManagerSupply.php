<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarrantyManagerSupply extends Model
{
    protected $table = 'b0778_supply';

    protected $fillable = ['sku_code', 'last_cost', 'preferred', 'min_order', 'contract_until', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
