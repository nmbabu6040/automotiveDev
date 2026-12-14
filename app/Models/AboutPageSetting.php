<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPageSetting extends Model
{
    protected $fillable = [
        'banner_title',
        'banner_description',
        'mission_title',
        'mission_content',
        'mission_image',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
