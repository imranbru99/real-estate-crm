<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstateCrmSupply extends Model
{
    protected $table = 'b0405_supply';

    protected $fillable = ['tax_number', 'last_cost', 'next_delivery', 'min_order', 'contract_until', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'contract_until' => 'date'];
}
