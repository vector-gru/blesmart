<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HeroBanner extends Model
{
    protected $table    = 'hero_banners';
    protected $fillable = [
        'label', 'title', 'description',
        'cta_text', 'link_type', 'link_value',
        'bg_from', 'bg_to', 'theme',
        'image_path', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active'  => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getLinkUrlAttribute(): string
    {
        return match ($this->link_type) {
            'tag'  => route('shop.index', ['tag' => $this->link_value]),
            'cat'  => route('shop.index', ['cat' => $this->link_value]),
            'url'  => $this->link_value ?? route('shop.index'),
            default => route('shop.index'),
        };
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path
            ? asset('storage/' . $this->image_path)
            : null;
    }
}
