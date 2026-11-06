<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExperienceEvent extends Model
{
    protected $fillable = [
        'user_id',
        'event_type',
        'reference_id',
        'points',
    ];
}
