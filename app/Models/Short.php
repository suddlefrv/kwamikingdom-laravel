<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Short extends Model
{
    protected $fillable = [
        'title',
        'description',
        'video_url',
        'thumbnail_url',
        'is_active',
        'sort_order',
        'views',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'views' => 'integer',
    ];

    public function getVideoUrlAttribute(?string $value): ?string
    {
        return $this->storageUrl($value);
    }

    public function getThumbnailUrlAttribute(?string $value): ?string
    {
        return $this->storageUrl($value);
    }

    private function storageUrl(?string $value): ?string
    {
        if (!$value || !str_contains($value, '/storage/')) {
            return $value;
        }

        $path = (string) parse_url($value, PHP_URL_PATH);
        $path = preg_replace('#^.*?/storage/#', '', $path);

        return $path ? asset('storage/'.$path) : $value;
    }
}
