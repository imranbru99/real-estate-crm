<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstateCrmCash extends Model
{
    protected $table = 'b0405_cash';

    protected $fillable = ['reference_code', 'chase_on', 'money_note', 'net_amount', 'tax_amount', 'paid_amount'];

    protected $casts = ['chase_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
