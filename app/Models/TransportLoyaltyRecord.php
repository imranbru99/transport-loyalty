<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportLoyaltyRecord extends Model
{
    protected $table = 'b0496_record';

    protected $fillable = ['member_code', 'points_balance', 'joined_on', 'trip_cost', 'delivered', 'reference_code'];

    protected $casts = ['joined_on' => 'date', 'trip_cost' => 'decimal:2', 'delivered' => 'boolean'];
}
