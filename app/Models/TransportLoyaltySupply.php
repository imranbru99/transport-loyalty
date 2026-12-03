<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportLoyaltySupply extends Model
{
    protected $table = 'b0496_supply';

    protected $fillable = ['supplier_name', 'item_name', 'contact_name', 'min_order', 'contract_until', 'quality_ok'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
