<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class FeaturedItem extends Model
{
    protected $fillable = [
        'image',
        'back_title',
        'heading',
        'description',
        'link_url',
        'detail_url',
        'filter_type',
        'filter_value',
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

    public function getImageUrlAttribute(): ?string
    {
        return $this->image
            ? Storage::disk('public')->url($this->image)
            : null;
    }

    public function scopeActive($query)
    {
        return $query->where('status', true)
            ->orderBy('sort_order')
            ->latest('id');
    }
}
