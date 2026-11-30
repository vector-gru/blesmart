<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
    ];

    protected function casts(): array
    {
        return [
            'item_price'       => 'decimal:2',
            'old_price'        => 'decimal:2',
            'stock_quantity'   => 'integer',
            'is_top_sale'      => 'boolean',
            'is_special_price' => 'boolean',
            'is_new_arrival'   => 'boolean',
            'is_fairly_used'   => 'boolean',
            'is_active'        => 'boolean',
            'item_register'    => 'datetime',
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
        $formatted = number_format($this->item_price, 2);

        return $this->currency === 'USD' ? '$' . $formatted : $formatted . ' FCFA';
    }

    public function getFormattedSavingsAttribute(): string
    {
        $formatted = number_format($this->savings_amount, 2);

        return $this->currency === 'USD' ? '$' . $formatted : $formatted . ' FCFA';
    }

    public function getFormattedOldPriceAttribute(): ?string
    {
        if (! $this->old_price) {
            return null;
        }

        $formatted = number_format($this->old_price, 2);

        return $this->currency === 'USD' ? '$' . $formatted : $formatted . ' FCFA';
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
        return $this->stock_quantity > 0;
    }

    public function getPrimaryImagePathAttribute(): ?string
    {
        return $this->images->where('is_primary', true)->first()?->image_path;
    }
}
