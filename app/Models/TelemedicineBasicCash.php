<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelemedicineBasicCash extends Model
{
    protected $table = 'b0329_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'issued_on', 'tax_amount', 'paid_amount', 'method_name'];

    protected $casts = ['receipt_sent' => 'boolean', 'issued_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
