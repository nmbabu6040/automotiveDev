<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHour extends Model
{
    protected $fillable = [
        'day',
        'opening_time',
        'closing_time',
        'department',
        'is_closed',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'is_closed' => 'boolean',
        'status' => 'boolean',
    ];
}
