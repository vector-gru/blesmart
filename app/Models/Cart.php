<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    protected $table = 'cart';

    protected $fillable = [
        'user_id',
        'item_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'item_id', 'item_id');
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    public function getLineTotalAttribute(): float
    {
        return $this->quantity * ($this->product?->item_price ?? 0);
    }

    /**
     * Single source-of-truth for a user's cart subtotal.
     * Used by CartController::index(), CartController::updateQuantity(),
     * and OrderController::process() so the three sites can never drift.
     */
    public static function totalFor(int $userId): float
    {
        return (float) self::where('cart.user_id', $userId)
            ->join('product', 'cart.item_id', '=', 'product.item_id')
            ->sum(\Illuminate\Support\Facades\DB::raw('cart.quantity * product.item_price'));
    }
}
