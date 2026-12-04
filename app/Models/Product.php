<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use App\Services\PriceFormatter;

class Product extends Model
{
    use HasFactory;
    // Match the existing DB table name and primary key
    protected $table      = 'product';
    protected $primaryKey = 'item_id';

    // The table uses item_register, not created_at/updated_at
    public $timestamps = false;

    protected $fillable = [
        'item_brand',
        'item_name',
        'item_price',
        'old_price',
        'item_image',
        'currency',
        'item_description',
        'stock_quantity',
        'is_top_sale',
        'is_special_price',
        'is_new_arrival',
        'is_fairly_used',
        'is_active',
        'category_id',
        'rating_average',
        'rating_count',
        'admin_rating_score',
        'admin_rating_weight',
        'total_sold',
        'last_purchased_at',
        'is_out_of_stock',
        'is_custom_cleared',
        // Per-product policy/trust badge visibility
        'policy_replacement',
        'policy_delivery',
        'policy_quality',
    ];

    protected function casts(): array
    {
        return [
            'item_price'          => 'decimal:2',
            'old_price'           => 'decimal:2',
            'stock_quantity'      => 'integer',
            'is_top_sale'         => 'boolean',
            'is_special_price'    => 'boolean',
            'is_new_arrival'      => 'boolean',
            'is_fairly_used'      => 'boolean',
            'is_active'           => 'boolean',
            'item_register'       => 'datetime',
            'rating_average'      => 'float',
            'rating_count'        => 'integer',
            'admin_rating_score'  => 'float',
            'admin_rating_weight' => 'integer',
            'total_sold'          => 'integer',
            'last_purchased_at'   => 'datetime',
            'is_out_of_stock'     => 'boolean',
            'is_custom_cleared'   => 'boolean',
            // Per-product policy badge visibility
            'policy_replacement'  => 'boolean',
            'policy_delivery'     => 'boolean',
            'policy_quality'      => 'boolean',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'item_id', 'item_id');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class, 'item_id', 'item_id')
                    ->where('is_primary', true);
    }

    public function sizes(): HasMany
    {
        return $this->hasMany(ProductSize::class, 'item_id', 'item_id')
                    ->orderBy('sort_order');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class, 'item_id', 'item_id');
    }

    public function wishlistItems(): HasMany
    {
        return $this->hasMany(Wishlist::class, 'item_id', 'item_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'item_id', 'item_id');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(ProductRating::class, 'item_id', 'item_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class, 'item_id', 'item_id');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeTopSale($query)
    {
        return $query->active()->where('is_top_sale', true);
    }

    public function scopeSpecialPrice($query)
    {
        return $query->active()->where('is_special_price', true);
    }

    public function scopeNewArrival($query)
    {
        return $query->active()->where('is_new_arrival', true);
    }

    public function scopeFairlyUsed($query)
    {
        return $query->active()->where('is_fairly_used', true);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    public function getFormattedPriceAttribute(): string
    {
        return PriceFormatter::format((float) $this->item_price, $this->currency);
    }

    public function getFormattedSavingsAttribute(): string
    {
        return PriceFormatter::format($this->savings_amount, $this->currency);
    }

    public function getFormattedOldPriceAttribute(): ?string
    {
        if (! $this->old_price) {
            return null;
        }

        return PriceFormatter::format((float) $this->old_price, $this->currency);
    }

    public function getSavingsAmountAttribute(): float
    {
        if ($this->old_price && $this->old_price > $this->item_price) {
            return $this->old_price - $this->item_price;
        }

        return 0;
    }

    public function getSavingsPercentageAttribute(): int
    {
        if ($this->old_price && $this->old_price > $this->item_price) {
            return (int) round((($this->old_price - $this->item_price) / $this->old_price) * 100);
        }

        return 0;
    }

    public function getIsInStockAttribute(): bool
    {
        // is_out_of_stock lets admin explicitly override regardless of stock_quantity
        return ! $this->is_out_of_stock && $this->stock_quantity > 0;
    }

    public function getPrimaryImagePathAttribute(): ?string
    {
        return $this->images->where('is_primary', true)->first()?->image_path;
    }

    /**
     * Recompute and persist the denormalised rating columns.
     *
     * Called after every user rating submission (and after the admin
     * updates the boost fields) so product cards/lists never need a
     * JOIN to show stars.
     *
     * Formula:
     *   average = (sum_real + admin_score × admin_weight)
     *           / (count_real + admin_weight)
     *
     * Falls back to 0 when no votes exist at all.
     * Wrapped in a transaction and uses a single SQL aggregate to avoid
     * the read-then-write race under concurrent submissions.
     */
    public function recomputeRating(): void
    {
        DB::transaction(function () {
            $agg = DB::table('product_ratings')
                      ->selectRaw('COUNT(*) as cnt, COALESCE(SUM(rating), 0) as s')
                      ->where('item_id', $this->item_id)
                      ->first();

            $adminScore  = (float) ($this->admin_rating_score  ?? 0);
            $adminWeight = (int)   ($this->admin_rating_weight ?? 0);

            $totalCount = $agg->cnt + $adminWeight;
            $totalSum   = $agg->s   + ($adminScore * $adminWeight);

            $this->update([
                'rating_average' => $totalCount > 0 ? round($totalSum / $totalCount, 2) : 0.0,
                'rating_count'   => $agg->cnt,
            ]);
        });
    }
}
