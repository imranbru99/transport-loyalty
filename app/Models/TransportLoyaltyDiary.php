<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportLoyaltyDiary extends Model
{
    protected $table = 'b0496_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'follow_up_on', 'closed_flag', 'public_flag'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
