<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryInquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_id',
        'inquiry_type',
        'name',
        'email',
        'phone',
        'preferred_date',
        'offer_amount',
        'message',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
            'offer_amount' => 'decimal:2',
        ];
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }
}
