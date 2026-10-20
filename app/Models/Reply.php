<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Reply extends Model
{
    protected $table = 'replies';

    protected $fillable = [
        'reply',
        'ownerid',
        'commentid',
        'date',
    ];

    public $timestamps = false;

    protected $casts = [
        'date' => 'datetime',
    ];

    public function comment()
    {
        return $this->belongsTo(Comment::class, 'commentid');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'ownerid');
    }
}
