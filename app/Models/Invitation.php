<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    protected $fillable = [
        'names',
        'event_date',
        'event_time',
        'location',
        'message',
        'image_path',
        'slug',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];
}