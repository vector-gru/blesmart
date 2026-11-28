<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    protected $table = 'product_images';

    // Only has created_at, no updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'item_id',
        'image_path',
        'image_name',
        'is_primary',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Returns a web-accessible URL for this image, handling both legacy
     * "assets/uploads/..." paths and new Storage "products/..." paths.
     */
    public function getUrlAttribute(): string
    {
        if (str_starts_with($this->image_path, 'assets/')) {
            return asset($this->image_path);
        }

        return asset('storage/' . $this->image_path);
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'item_id', 'item_id');
    }
}
