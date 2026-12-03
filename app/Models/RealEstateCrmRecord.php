<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstateCrmRecord extends Model
{
    protected $table = 'b0405_record';

    protected $fillable = ['property_code', 'address_line', 'agent_name', 'opened_on', 'location_name', 'window_end'];

    protected $casts = ['opened_on' => 'date', 'window_end' => 'datetime'];
}
