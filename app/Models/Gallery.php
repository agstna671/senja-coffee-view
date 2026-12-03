<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'caption',
        'image',
        'is_hero',
        'is_about',
    ];

    protected $casts = [
        'is_hero'  => 'boolean',
        'is_about' => 'boolean',
    ];
}