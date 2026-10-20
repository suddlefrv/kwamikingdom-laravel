<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WatchedEpisode extends Model
{
    protected $table = 'watched_episodes';

    protected $fillable = [
        'user_id',
        'episode_id',
        'seconds',
    ];

    public $timestamps = false;
}
