<?php

namespace App\Services;

/**
 * Lightweight user-agent parser — no external package needed.
 *
 * Returns:
 *   browser         string  Chrome / Firefox / Safari / Edge / Opera / IE / Samsung Browser / …
 *   browser_version string  Major version number (e.g. "120")
 *   os              string  Windows 10/11 / macOS 14.0 / Android 13 / iOS / Linux / …
 *   device_type     string  desktop | mobile | tablet | bot | unknown
 */
class UserAgentParser
{
    // ── Bot signals ─────────────────────────────────────────────────────────

    private static array $botSignals = [
        'bot', 'crawler', 'spider', 'slurp', 'facebookexternalhit', 'twitterbot',
        'googlebot', 'bingbot', 'duckduckbot', 'yandexbot', 'baiduspider', 'ahrefsbot',
        'semrushbot', 'mj12bot', 'dotbot', 'rogerbot', 'exabot', 'ia_archiver',
        'python-requests', 'python/', 'java/', 'go-http-client', 'libwww-perl',
        'curl/', 'wget/', 'postmanruntime', 'insomnia', 'okhttp', 'apache-httpclient',
        'whatsapp', 'linkedinbot', 'pinterest', 'applebot', 'petalbot', 'gptbot',
        'claudebot', 'anthropic-ai', 'cohere-ai',
    ];

    // ── Public API ───────────────────────────────────────────────────────────

    public static function parse(string $ua): array
    {
        return [
            'browser'         => self::detectBrowser($ua),
            'browser_version' => self::detectBrowserVersion($ua),
            'os'              => self::detectOS($ua),
            'device_type'     => self::detectDeviceType($ua),
        ];
    }

    // ── Browser ─────────────────────────────────────────────────────────────

    public static function detectBrowser(string $ua): string
    {
        // Order matters: more specific first to avoid false positives
        if (self::contains($ua, ['Edg/', 'EdgA/', 'EdgW/']))     return 'Edge';
        if (self::contains($ua, ['SamsungBrowser/']))             return 'Samsung Browser';
        if (self::contains($ua, ['OPR/', 'Opera/']))              return 'Opera';
        if (self::contains($ua, ['YaBrowser/']))                  return 'Yandex Browser';
        if (self::contains($ua, ['UCBrowser/']))                  return 'UC Browser';
        if (str_contains($ua, 'Chromium/'))                       return 'Chromium';
        // Chrome must come after Edge/Opera (both include "Chrome/")
        if (str_contains($ua, 'Chrome/') && ! str_contains($ua, 'Chromium/')) return 'Chrome';
        if (str_contains($ua, 'Firefox/'))                        return 'Firefox';
        // Safari: has "Safari/" but NOT "Chrome/" (Chrome UA includes "Safari/")
        if (str_contains($ua, 'Safari/') && ! str_contains($ua, 'Chrome/') && str_contains($ua, 'Version/')) return 'Safari';
        if (self::contains($ua, ['MSIE ', 'Trident/']))           return 'Internet Explorer';
        return 'Unknown';
    }

    public static function detectBrowserVersion(string $ua): string
    {
        $patterns = [
            'Edg/'            => '/Edg\/([\d]+)/',      // must be before Chrome/
            'SamsungBrowser/' => '/SamsungBrowser\/([\d]+)/',
            'OPR/'            => '/OPR\/([\d]+)/',
            'YaBrowser/'      => '/YaBrowser\/([\d]+)/',
            'UCBrowser/'      => '/UCBrowser\/([\d]+)/',
            'Chrome/'         => '/Chrome\/([\d]+)/',
            'Firefox/'        => '/Firefox\/([\d]+)/',
            'Version/'        => '/Version\/([\d]+)/',   // Safari
            'MSIE '           => '/MSIE ([\d]+)/',
        ];

        foreach ($patterns as $needle => $regex) {
            if (str_contains($ua, $needle) && preg_match($regex, $ua, $m)) {
                return $m[1];
            }
        }

        return '';
    }

    // ── Operating system ─────────────────────────────────────────────────────

    public static function detectOS(string $ua): string
    {
        // Android must come before Linux (Android UA also contains "Linux")
        if (str_contains($ua, 'Android')) {
            if (preg_match('/Android ([\d.]+)/', $ua, $m)) {
                return 'Android ' . $m[1];
            }
            return 'Android';
        }

        // iOS devices
        if (str_contains($ua, 'iPhone') || str_contains($ua, 'iPod')) {
            if (preg_match('/OS ([\d_]+) like/', $ua, $m)) {
                return 'iOS ' . str_replace('_', '.', $m[1]);
            }
            return 'iOS';
        }
        if (str_contains($ua, 'iPad')) {
            if (preg_match('/OS ([\d_]+) like/', $ua, $m)) {
                return 'iPadOS ' . str_replace('_', '.', $m[1]);
            }
            return 'iPadOS';
        }

        // Windows — parse NT version to friendly name
        if (str_contains($ua, 'Windows NT')) {
            $ntMap = [
                '10.0' => '10/11',
                '6.3'  => '8.1',
                '6.2'  => '8',
                '6.1'  => '7',
                '6.0'  => 'Vista',
                '5.2'  => 'Server 2003',
                '5.1'  => 'XP',
            ];
            foreach ($ntMap as $nt => $name) {
                if (str_contains($ua, "Windows NT $nt")) {
                    return "Windows $name";
                }
            }
            return 'Windows';
        }

        if (str_contains($ua, 'CrOS'))     return 'ChromeOS';

        if (str_contains($ua, 'Mac OS X')) {
            if (preg_match('/Mac OS X ([\d_]+)/', $ua, $m)) {
                return 'macOS ' . str_replace('_', '.', $m[1]);
            }
            return 'macOS';
        }

        if (str_contains($ua, 'Linux'))    return 'Linux';

        return 'Unknown';
    }

    // ── Device type ──────────────────────────────────────────────────────────

    public static function detectDeviceType(string $ua): string
    {
        $lower = strtolower($ua);

        foreach (self::$botSignals as $signal) {
            if (str_contains($lower, $signal)) {
                return 'bot';
            }
        }

        // Tablet signals (before mobile, since some tablet UAs contain "Mobile")
        if (
            str_contains($ua, 'iPad') ||
            (str_contains($lower, 'tablet') && ! str_contains($lower, 'mobilestation')) ||
            (str_contains($ua, 'Android') && ! str_contains($ua, 'Mobile'))
        ) {
            return 'tablet';
        }

        if (
            str_contains($ua, 'Mobile')       ||
            str_contains($ua, 'iPhone')       ||
            str_contains($ua, 'iPod')         ||
            str_contains($ua, 'Windows Phone') ||
            str_contains($ua, 'BlackBerry')   ||
            str_contains($ua, 'IEMobile')
        ) {
            return 'mobile';
        }

        if (str_contains($ua, 'Macintosh') || str_contains($ua, 'Windows NT') || str_contains($ua, 'X11')) {
            return 'desktop';
        }

        return 'unknown';
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    private static function contains(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($haystack, $needle)) {
                return true;
            }
        }
        return false;
    }
}
