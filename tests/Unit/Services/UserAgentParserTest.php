<?php

namespace Tests\Unit\Services;

use App\Services\UserAgentParser;
use Tests\TestCase;

/**
 * Tests for the zero-dependency UserAgentParser service.
 *
 * Each UA string is a real-world example from that browser/OS/device.
 */
class UserAgentParserTest extends TestCase
{
    // ── Real-world UA strings ────────────────────────────────────────────────

    private const CHROME_WINDOWS  = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';
    private const SAFARI_MAC      = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 14_0) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Safari/605.1.15';
    private const FIREFOX_WIN     = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:109.0) Gecko/20100101 Firefox/119.0';
    private const EDGE_WIN        = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36 Edg/120.0.0.0';
    private const OPERA_WIN       = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36 OPR/105.0.0.0';
    private const SAMSUNG_BROWSER = 'Mozilla/5.0 (Linux; Android 13; SM-S918B) AppleWebKit/537.36 (KHTML, like Gecko) SamsungBrowser/22.0 Chrome/111.0.5563.116 Mobile Safari/537.36';
    private const ANDROID_MOBILE  = 'Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Mobile Safari/537.36';
    private const ANDROID_TABLET  = 'Mozilla/5.0 (Linux; Android 12; SM-T870) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/112.0.0.0 Safari/537.36';
    private const IPHONE          = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1';
    private const IPAD            = 'Mozilla/5.0 (iPad; CPU OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1';
    private const GOOGLEBOT       = 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)';
    private const CURL            = 'curl/7.84.0';
    private const PYTHON_REQUESTS = 'python-requests/2.31.0';

    // ── Browser detection ────────────────────────────────────────────────────

    public function test_detects_chrome_on_windows(): void
    {
        $result = UserAgentParser::parse(self::CHROME_WINDOWS);

        $this->assertEquals('Chrome', $result['browser']);
        $this->assertEquals('120', $result['browser_version']);
    }

    public function test_detects_safari_on_macos(): void
    {
        $result = UserAgentParser::parse(self::SAFARI_MAC);

        $this->assertEquals('Safari', $result['browser']);
        $this->assertEquals('17', $result['browser_version']);
    }

    public function test_detects_firefox(): void
    {
        $result = UserAgentParser::parse(self::FIREFOX_WIN);

        $this->assertEquals('Firefox', $result['browser']);
        $this->assertEquals('119', $result['browser_version']);
    }

    public function test_detects_edge_instead_of_chrome_when_both_tokens_present(): void
    {
        // Edge UA contains "Chrome/" too — parser must prefer Edge and report Edge's version
        $result = UserAgentParser::parse(self::EDGE_WIN);

        $this->assertEquals('Edge', $result['browser']);
        $this->assertEquals('120', $result['browser_version']); // must be Edge's version, not Chrome's
    }

    public function test_detects_opera(): void
    {
        $result = UserAgentParser::parse(self::OPERA_WIN);

        $this->assertEquals('Opera', $result['browser']);
    }

    public function test_detects_samsung_browser(): void
    {
        $result = UserAgentParser::parse(self::SAMSUNG_BROWSER);

        $this->assertEquals('Samsung Browser', $result['browser']);
    }

    // ── OS detection ─────────────────────────────────────────────────────────

    public function test_detects_windows_os(): void
    {
        $result = UserAgentParser::parse(self::CHROME_WINDOWS);

        $this->assertEquals('Windows 10/11', $result['os']);
    }

    public function test_detects_macos(): void
    {
        $result = UserAgentParser::parse(self::SAFARI_MAC);

        $this->assertStringStartsWith('macOS', $result['os']);
    }

    public function test_detects_android_with_version(): void
    {
        $result = UserAgentParser::parse(self::ANDROID_MOBILE);

        $this->assertStringStartsWith('Android', $result['os']);
        $this->assertStringContainsString('13', $result['os']);
    }

    public function test_detects_ios_on_iphone(): void
    {
        $result = UserAgentParser::parse(self::IPHONE);

        $this->assertStringStartsWith('iOS', $result['os']);
        $this->assertStringContainsString('17', $result['os']);
    }

    public function test_detects_ipados_on_ipad(): void
    {
        $result = UserAgentParser::parse(self::IPAD);

        $this->assertStringStartsWith('iPadOS', $result['os']);
    }

    // ── Device type detection ────────────────────────────────────────────────

    public function test_desktop_windows_is_desktop(): void
    {
        $result = UserAgentParser::parse(self::CHROME_WINDOWS);

        $this->assertEquals('desktop', $result['device_type']);
    }

    public function test_desktop_mac_is_desktop(): void
    {
        $result = UserAgentParser::parse(self::SAFARI_MAC);

        $this->assertEquals('desktop', $result['device_type']);
    }

    public function test_android_with_mobile_token_is_mobile(): void
    {
        $result = UserAgentParser::parse(self::ANDROID_MOBILE);

        $this->assertEquals('mobile', $result['device_type']);
    }

    public function test_iphone_is_mobile(): void
    {
        $result = UserAgentParser::parse(self::IPHONE);

        $this->assertEquals('mobile', $result['device_type']);
    }

    public function test_ipad_is_tablet(): void
    {
        $result = UserAgentParser::parse(self::IPAD);

        $this->assertEquals('tablet', $result['device_type']);
    }

    public function test_android_tablet_without_mobile_token_is_tablet(): void
    {
        // Android tablet UAs omit "Mobile" in the token; Chrome on Android phone adds it
        $result = UserAgentParser::parse(self::ANDROID_TABLET);

        $this->assertEquals('tablet', $result['device_type']);
    }

    public function test_googlebot_is_bot(): void
    {
        $result = UserAgentParser::parse(self::GOOGLEBOT);

        $this->assertEquals('bot', $result['device_type']);
    }

    public function test_curl_is_bot(): void
    {
        $result = UserAgentParser::parse(self::CURL);

        $this->assertEquals('bot', $result['device_type']);
    }

    public function test_python_requests_is_bot(): void
    {
        $result = UserAgentParser::parse(self::PYTHON_REQUESTS);

        $this->assertEquals('bot', $result['device_type']);
    }

    // ── Edge cases ───────────────────────────────────────────────────────────

    public function test_empty_user_agent_returns_unknown_values(): void
    {
        $result = UserAgentParser::parse('');

        $this->assertEquals('Unknown', $result['browser']);
        $this->assertEquals('',        $result['browser_version']);
        $this->assertEquals('Unknown', $result['os']);
        $this->assertEquals('unknown', $result['device_type']);
    }

    public function test_parse_returns_all_expected_keys(): void
    {
        $result = UserAgentParser::parse(self::CHROME_WINDOWS);

        $this->assertArrayHasKey('browser',         $result);
        $this->assertArrayHasKey('browser_version', $result);
        $this->assertArrayHasKey('os',              $result);
        $this->assertArrayHasKey('device_type',     $result);
    }
}
