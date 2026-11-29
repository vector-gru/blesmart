<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PromoBanner extends Model
{
    protected $table    = 'promo_banners';
    protected $fillable = [
        'title', 'subtitle', 'cta_text',
        'link_type', 'link_value',
        'bg_from', 'bg_to',
        'image_path', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active'  => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    // ── Scopes ───────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    // ── Computed attributes ──────────────────────────────────────────────

    /** Resolves the CTA destination URL based on link_type + link_value. */
    public function getLinkUrlAttribute(): string
    {
        return match ($this->link_type) {
            'tag'  => route('shop.index', ['tag' => $this->link_value]),
            'cat'  => route('shop.index', ['cat' => $this->link_value]),
            'url'  => $this->link_value ?? route('shop.index'),
            default => route('shop.index'),
        };
    }

    /** Public URL for the optional hero image, or null. */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path
            ? asset('storage/' . $this->image_path)
            : null;
    }
}
