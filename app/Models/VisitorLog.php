<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitorLog extends Model
{
    use MassPrunable;

    // No updated_at column
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'session_id',
        'ip_address',
        'user_agent',
        'browser',
        'browser_version',
        'os',
        'device_type',
        'url',
        'path',
        'referer',
        'event_type',
        'product_id',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Product uses a non-standard PK (item_id), so we map it explicitly.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'item_id');
    }

    // ── Pruning ──────────────────────────────────────────────────────────────

    /**
     * Delete rows older than the configured retention window.
     * Default: 90 days.  Override via config('analytics.retention_days').
     *
     * Run daily by the scheduler:  Schedule::command('model:prune', ['--model' => VisitorLog::class])->daily();
     */
    public function prunable(): Builder
    {
        $days = max(1, (int) config('analytics.retention_days', 90));
        return static::where('created_at', '<', now()->subDays($days));
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Human-readable event type label.
     */
    public function getEventLabelAttribute(): string
    {
        return match ($this->event_type) {
            'home_view'    => 'Home',
            'shop_view'    => 'Shop',
            'product_view' => 'Product',
            'cart_view'    => 'Cart',
            'page_view'    => 'Page',
            default        => ucwords(str_replace('_', ' ', $this->event_type)),
        };
    }

    /**
     * Bootstrap badge colour for the event type.
     */
    public function getEventBadgeColorAttribute(): string
    {
        return match ($this->event_type) {
            'home_view'    => 'primary',
            'shop_view'    => 'success',
            'product_view' => 'danger',
            'cart_view'    => 'warning',
            default        => 'secondary',
        };
    }

    /**
     * Bootstrap badge colour for device type.
     */
    public function getDeviceBadgeColorAttribute(): string
    {
        return match ($this->device_type) {
            'desktop' => 'primary',
            'mobile'  => 'success',
            'tablet'  => 'info',
            'bot'     => 'secondary',
            default   => 'light',
        };
    }

    /**
     * Font Awesome icon class for device type.
     */
    public function getDeviceIconAttribute(): string
    {
        return match ($this->device_type) {
            'desktop' => 'fa-desktop',
            'mobile'  => 'fa-mobile-alt',
            'tablet'  => 'fa-tablet-alt',
            'bot'     => 'fa-robot',
            default   => 'fa-question-circle',
        };
    }
}
