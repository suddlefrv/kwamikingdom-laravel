<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentModerationLog extends Model
{
    protected $fillable = [
        'comment_id',
        'actor_id',
        'action',
        'changes',
    ];

    protected $casts = [
        'changes' => 'array',
    ];

    public function comment()
    {
        return $this->belongsTo(Comment::class);
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
