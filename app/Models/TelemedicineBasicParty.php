<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelemedicineBasicParty extends Model
{
    protected $table = 'b0329_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'priority_band', 'renewal_on'];

    protected $casts = ['next_visit' => 'date', 'renewal_on' => 'date'];
}
