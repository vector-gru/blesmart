<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Minishlink\WebPush\Subscription;

class PushSubscription extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'endpoint',
        'endpoint_hash',
        'public_key',
        'auth_token',
        'content_encoding',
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

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Convert to the Subscription value-object expected by minishlink/web-push.
     */
    public function toWebPushSubscription(): Subscription
    {
        return Subscription::create([
            'endpoint'        => $this->endpoint,
            'publicKey'       => $this->public_key,
            'authToken'       => $this->auth_token,
            'contentEncoding' => $this->content_encoding ?? 'aesgcm',
        ]);
    }

    /**
     * SHA-256 hash of the endpoint URL — used as the unique index key
     * because endpoint URLs can be very long (> 191 chars).
     */
    public static function hashEndpoint(string $endpoint): string
    {
        return hash('sha256', $endpoint);
    }
}
