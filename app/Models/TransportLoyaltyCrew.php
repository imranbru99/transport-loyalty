<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportLoyaltyCrew extends Model
{
    protected $table = 'b0496_crew';

    protected $fillable = ['crew_name', 'role_title', 'hours_week', 'active_crew', 'skill_name', 'badge_code'];

    protected $casts = ['active_crew' => 'boolean'];
}
