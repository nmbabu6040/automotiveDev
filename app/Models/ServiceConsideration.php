<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceConsideration extends Model
{
    protected $fillable = [
        'title',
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
