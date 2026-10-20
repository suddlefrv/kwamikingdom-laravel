<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountDevice extends Model
{
    protected $fillable = [
        'account_id',
        'session_id',
        'device_name',
        'ip_address',
        'last_seen_at',
    ];

    protected $casts = [
        'last_seen_at' => 'datetime',
    ];
}
