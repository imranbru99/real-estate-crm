<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstateCrmDiary extends Model
{
    protected $table = 'b0405_diary';

    protected $fillable = ['location_name', 'severity', 'minutes_spent', 'public_flag', 'next_step', 'diary_note'];

    protected $casts = ['public_flag' => 'boolean'];
}
