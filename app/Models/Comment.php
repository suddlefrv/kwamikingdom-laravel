<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use SoftDeletes;

    public $timestamps = false;

    protected $table = 'comments';

    protected $fillable = [
        'name',
        'email',
        'content',
        'episodeid',
        'created',
        'status',
        'user_id',
        'sabitli',
    ];

    protected $casts = [
        'status' => 'integer',
        'sabitli' => 'boolean',
        'created' => 'datetime',
    ];

    public function scopeByUserEmail($query, $email)
    {
        return $query->where('email', $email);
    }

    public function scopeForEpisode($query, $episodeId)
    {
        return $query->where('episodeid', $episodeId);
    }

    public function getUserAttribute()
    {
        return User::where('email', $this->email)->first();
    }

    public function replies()
    {
        return $this->hasMany(Reply::class, 'commentid');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function likes()
    {
        return $this->hasMany(CommentLike::class, 'comment_id');
    }

    public function episode()
    {
        return $this->belongsTo(Episode::class, 'episodeid');
    }

    public function moderationLogs()
    {
        return $this->hasMany(CommentModerationLog::class);
    }
}
