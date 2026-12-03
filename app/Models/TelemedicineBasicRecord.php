<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelemedicineBasicRecord extends Model
{
    protected $table = 'b0329_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'priority_band', 'money_amount', 'window_end'];

    protected $casts = ['fee_amount' => 'decimal:2', 'money_amount' => 'decimal:2', 'window_end' => 'datetime'];
}
