<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSpecialization extends Model
{
    protected $fillable = [
        'title',
        'percentage',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
