<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestDriveCta extends Model
{
    protected $fillable = [
        'heading',
        'highlight_text',
        'button_text',
        'button_url',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }
}
