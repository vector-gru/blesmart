<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'total_amount',
        'currency',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    public function getFormattedTotalAttribute(): string
    {
        $formatted = number_format($this->total_amount, 2);

        return $this->currency === 'USD' ? '$' . $formatted : $formatted . ' XAF';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'completed'  => 'success',
            'processing' => 'info',
            'cancelled'  => 'danger',
            default      => 'warning',  // pending
        };
    }

    // ── Static helpers ───────────────────────────────────────────────────────

    public static function generateOrderNumber(): string
    {
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';

        do {
            $random      = '';
            for ($i = 0; $i < 4; $i++) {
                $random .= $characters[random_int(0, strlen($characters) - 1)];
            }
            $orderNumber = 'BL-' . date('Ymd') . '-' . $random;
        } while (self::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }
}
