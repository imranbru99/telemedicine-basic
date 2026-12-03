<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelemedicineBasicCrew extends Model
{
    protected $table = 'b0329_crew';

    protected $fillable = ['emergency_name', 'language_name', 'shift_name', 'hired_on', 'active_crew', 'crew_note'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
