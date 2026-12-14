<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyPolicySetting extends Model
{
    protected $fillable = [
        'banner_title',
        'banner_description',
        'page_title',
        'page_description',
        'content',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
