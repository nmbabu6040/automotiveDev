<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceHighlight extends Model
{
    protected $fillable = [
        'title',
        'icon',
        'description',
        'sort_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'status' => 'boolean',
        ];
    }
}
