<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceCounter extends Model
{
    protected $fillable = [
        'title',
        'icon',
        'prefix',
        'suffix',
        'target_value',
        'sort_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'target_value' => 'integer',
            'sort_order' => 'integer',
            'status' => 'boolean',
        ];
    }
}
