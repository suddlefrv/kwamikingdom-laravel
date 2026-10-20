<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageScheduleItem extends Model
{
    protected $fillable = [
        'title',
        'description',
        'release_at',
        'type',
        'link_url',
        'image_url',
        'is_active',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'release_at' => 'datetime',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];
}
