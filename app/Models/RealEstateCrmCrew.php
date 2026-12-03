<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstateCrmCrew extends Model
{
    protected $table = 'b0405_crew';

    protected $fillable = ['phone_no', 'hired_on', 'skill_name', 'review_on', 'overtime_ok', 'emergency_name'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
