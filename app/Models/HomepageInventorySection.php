<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageInventorySection extends Model
{
    protected $fillable = [
        'heading',
        'sub_heading',
        'description_one',
        'highlight_one',
        'description_two',
        'highlight_two',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }
}
