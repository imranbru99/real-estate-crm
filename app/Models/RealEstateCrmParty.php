<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstateCrmParty extends Model
{
    protected $table = 'b0405_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'due_on', 'quantity_count', 'window_start'];

    protected $casts = ['since_on' => 'date', 'due_on' => 'date', 'window_start' => 'datetime'];
}
