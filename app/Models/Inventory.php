<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\VehicleSpecification;
use App\Models\Inquiry;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Inventory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'stock_number',
        'vin_number',
        'short_description',
        'description',
        'price',
        'sale_price',
        'body_style',
        'engine',
        'transmission',
        'drivetrain',
        'exterior_color',
        'interior_color',
        'mileage',
        'doors',
        'passengers',
        'fuel_type',
        'fuel_mileage',
        'condition',
        'owners',
        'warranty',
        'city_mpg',
        'highway_mpg',
        'location',
        'map_embed_url',
        'other_comments',
        'brochure',
        'video_url',
        'year',
        'make',
        'model',
        'is_certified',
        'is_carfax_verified',
        'is_featured',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'city_mpg' => 'decimal:2',
            'highway_mpg' => 'decimal:2',
            'mileage' => 'integer',
            'doors' => 'integer',
            'passengers' => 'integer',
            'is_featured' => 'boolean',
            'status' => 'boolean',
            'is_certified' => 'boolean',
            'is_carfax_verified' => 'boolean',
        ];
    }

    // Automatically generate slug when creating
    protected static function booted(): void
    {
        static::creating(function (Inventory $inventory) {
            if (empty($inventory->slug)) {
                $inventory->slug = Str::slug($inventory->name);
            }
        });
    }

    // Inventory Images
    public function images(): HasMany
    {
        return $this->hasMany(InventoryImage::class)
            ->orderBy('sort_order');
    }

    // Primary Image
    public function primaryImage(): HasMany
    {
        return $this->hasMany(InventoryImage::class)
            ->where('is_primary', true);
    }

    // Vehicle Features
    public function features(): BelongsToMany
    {
        return $this->belongsToMany(
            VehicleFeature::class,
            'inventory_feature'
        )->withTimestamps();
    }

    // Technical Specifications
    public function specifications(): HasMany
    {
        return $this->hasMany(VehicleSpecification::class)
            ->orderBy('sort_order');
    }

    // Customer Inquiries
    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    // Display Price
    public function getDisplayPriceAttribute(): string
    {
        return $this->sale_price && $this->sale_price > 0
            ? $this->sale_price
            : $this->price;
    }
}
