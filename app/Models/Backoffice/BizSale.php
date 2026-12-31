<?php

namespace App\Models\Backoffice;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BizSale extends Model
{
    protected $table = 'biz_sales';

    protected $fillable = [
        'reference',
        'logged_by',
        'total_amount',
        'notes',
        'sold_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'sold_at'      => 'datetime',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function items(): HasMany
    {
        return $this->hasMany(BizSaleItem::class, 'biz_sale_id');
    }

    public function loggedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Generate a unique sale reference: SALE-YYYYMMDD-NNNN
     * The sequence resets each day; zero-padded to 4 digits.
     */
    public static function generateReference(): string
    {
        $today  = now()->format('Ymd');
        $prefix = "SALE-{$today}-";

        $last = static::where('reference', 'like', "{$prefix}%")
                       ->orderByDesc('reference')
                       ->value('reference');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
}
