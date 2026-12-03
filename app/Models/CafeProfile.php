<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CafeProfile extends Model
{
    protected $fillable = [
        'name', 'tagline', 'story', 'address', 'maps_url',
        'phone', 'instagram', 'open_time', 'close_time',
    ];
}