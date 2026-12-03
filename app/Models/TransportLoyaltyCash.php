<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportLoyaltyCash extends Model
{
    protected $table = 'b0496_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'currency_code', 'approved_flag', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
