<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $table = 'order_items';

    // Only has created_at, no updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'order_id',
        'item_id',
        'quantity',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'price'    => 'decimal:2',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'item_id', 'item_id');
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    public function getLineTotalAttribute(): float
    {
        return $this->quantity * $this->price;
    }
}
