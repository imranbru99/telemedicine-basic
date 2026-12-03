<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelemedicineBasicDiary extends Model
{
    protected $table = 'b0329_diary';

    protected $fillable = ['next_step', 'happened_at', 'entry_body', 'minutes_spent', 'cost_impact', 'public_flag'];

    protected $casts = ['happened_at' => 'datetime', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
