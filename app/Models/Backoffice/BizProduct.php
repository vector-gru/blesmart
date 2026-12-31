<?php

namespace App\Models\Backoffice;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BizProduct extends Model
{
    use SoftDeletes;

    protected $table = 'biz_products';

    protected $fillable = [
        'name',
        'category',
        'buying_price',
        'selling_price',
        'quantity',
        'low_stock_threshold',
        'image_path',
        'notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'buying_price'       => 'decimal:2',
            'selling_price'      => 'decimal:2',
            'quantity'           => 'integer',
            'low_stock_threshold'=> 'integer',
            'is_active'          => 'boolean',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function purchases(): HasMany
    {
        return $this->hasMany(BizPurchase::class, 'biz_product_id');
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(BizSaleItem::class, 'biz_product_id');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ── Stock status helpers ─────────────────────────────────────────────────

    /**
     * Returns one of: 'out_of_stock' | 'low_stock' | 'in_stock'
     */
    public function getStockStatusAttribute(): string
    {
        if ($this->quantity <= 0) {
            return 'out_of_stock';
        }

        if ($this->quantity <= $this->low_stock_threshold) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    /**
     * Bootstrap badge colour class for the stock status.
     */
    public function getStockBadgeClassAttribute(): string
    {
        return match ($this->stock_status) {
            'out_of_stock' => 'danger',
            'low_stock'    => 'warning',
            default        => 'success',
        };
    }

    /**
     * Human-readable stock status label.
     */
    public function getStockLabelAttribute(): string
    {
        return match ($this->stock_status) {
            'out_of_stock' => 'Out of Stock',
            'low_stock'    => 'Low Stock',
            default        => 'In Stock',
        };
    }

    /**
     * Gross margin percentage: (selling - buying) / selling × 100
     */
    public function getMarginPercentAttribute(): float
    {
        if ((float) $this->selling_price <= 0) {
            return 0.0;
        }

        return round(
            (($this->selling_price - $this->buying_price) / $this->selling_price) * 100,
            1
        );
    }

    /**
     * Total units sold across all sale items (not cached — use with care on large sets).
     */
    public function getTotalSoldAttribute(): int
    {
        return (int) $this->saleItems()->sum('quantity');
    }
}
