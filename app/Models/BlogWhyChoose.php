<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogWhyChoose extends Model
{
    protected $fillable = [
        'title',
        'description',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
