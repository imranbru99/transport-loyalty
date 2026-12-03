<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportLoyaltyParty extends Model
{
    protected $table = 'b0496_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'channel_name', 'handler_name', 'window_start'];

    protected $casts = ['credit_ok' => 'boolean', 'window_start' => 'datetime'];
}
