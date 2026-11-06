<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyCheckin extends Model
{
    protected $fillable = [
        'user_id',
        'checked_in_on',
        'streak',
    ];

    protected $casts = [
        'checked_in_on' => 'date',
    ];
}
