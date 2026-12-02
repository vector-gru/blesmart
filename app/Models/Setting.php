<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey  = 'key';
    protected $keyType     = 'string';
    public    $incrementing = false;
    protected $fillable    = ['key', 'value'];

    // ── Static helpers ───────────────────────────────────────────────────────

    /**
     * Read a setting value. Returns $default when the key doesn't exist.
     * Wraps DB access so it's safe to call even before the table exists
     * (e.g. during early migrations).
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        try {
            return static::find($key)?->value ?? $default;
        } catch (\Throwable) {
            return $default;
        }
    }

    /** Persist a setting value (insert or update). */
    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
