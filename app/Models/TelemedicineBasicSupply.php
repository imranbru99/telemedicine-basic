<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelemedicineBasicSupply extends Model
{
    protected $table = 'b0329_supply';

    protected $fillable = ['sku_code', 'next_delivery', 'contact_name', 'min_order', 'contract_until', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
