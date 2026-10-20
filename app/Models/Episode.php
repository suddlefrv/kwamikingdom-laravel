<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Episode extends Model
{
    use HasFactory;

    protected $fillable = [
        'seasonid',
        'episode',
        'heading',
        'releasedate',
        'videosource',
        'isspecial',
        'isclip',
        'visible',
        'sypnosis',
        'thumbnail',
        'captions',
    ];

    public function comments()
    {
        return $this->hasMany(Comment::class, 'episodeid');
    }

    public function season()
    {
        return $this->belongsTo(Season::class, 'seasonid');
    }


}
