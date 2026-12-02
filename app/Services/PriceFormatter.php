<?php

namespace App\Services;

use App\Models\Setting;

/**
 * Central price formatting service.
 *
 * Settings are read once per HTTP request (or test method) and cached in
 * the app service container — the same per-request pattern used for cart
 * data, wishlist data, and nav categories throughout the app.
 *
 * Settings (stored in the `settings` table):
 *   price_decimals  string  '0' | '1' | '2'   Number of decimal places
 *   price_use_k     string  '0' | '1'          Use K notation (50,000 → 50k)
 */
class PriceFormatter
{
    private const CACHE_KEY = '_blesmart.price_settings';

    // ── Public API ────────────────────────────────────────────────────────────

    public static function format(float $amount, string $currency): string
    {
        ['decimals' => $decimals, 'useK' => $useK] = self::settings();

        if ($useK && $amount >= 1000) {
            $k       = $amount / 1000;
            $rounded = round($k, 1);
            // Strip trailing ".0" — show "50k" not "50.0k"
            $kStr  = (fmod($rounded, 1.0) === 0.0)
                ? number_format((int) $rounded, 0)
                : number_format($rounded, 1);
            $value = $kStr . 'k';
        } else {
            $value = number_format($amount, $decimals);
        }

        return $currency === 'USD' ? '$' . $value : $value . ' FCFA';
    }

    /**
     * Return the current settings array.
     * Exposed so views / window.App can read decimals and useK directly.
     */
    public static function settings(): array
    {
        try {
            if (! app()->bound(self::CACHE_KEY)) {
                app()->instance(self::CACHE_KEY, [
                    'decimals' => (int) Setting::get('price_decimals', '2'),
                    'useK'     => filter_var(
                        Setting::get('price_use_k', '0'),
                        FILTER_VALIDATE_BOOLEAN
                    ),
                ]);
            }

            return app(self::CACHE_KEY);
        } catch (\Throwable) {
            // DB unavailable (unit tests without migrations) — use safe defaults
            return ['decimals' => 2, 'useK' => false];
        }
    }

    /**
     * Flush the per-request cache after settings are saved.
     * The next call to format() will re-read from the database.
     */
    public static function flush(): void
    {
        try {
            if (app()->bound(self::CACHE_KEY)) {
                app()->forgetInstance(self::CACHE_KEY);
            }
        } catch (\Throwable) {
            // Ignore if container is unavailable
        }
    }
}
