<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Season extends Model
{
    protected $table = 'seasons';

    protected $fillable = [
        'maintenance',
        'heading',
        'description',
        'seasonorj',
        'isspecial',
        'thumb',
    ];

    public $timestamps = false;

    // Bölümlerle ilişki
    public function episodes()
    {
        return $this->hasMany(Episode::class, 'seasonid');
    }
}
