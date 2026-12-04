<?php

namespace App\Http\Middleware;

use App\Models\Product;
use App\Models\VisitorLog;
use App\Services\UserAgentParser;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Terminable middleware — logging runs AFTER the response is sent to the
 * browser, so it never adds latency to the user's request.
 *
 * What we capture (all legally safe, no PII beyond IP):
 *   - IP address, user-agent string, browser/OS/device (parsed client-side info)
 *   - URL path and full URL visited
 *   - HTTP referer header
 *   - Which product was viewed (for product_view events)
 *   - Logged-in user ID (nullable)
 *   - Session ID
 */
class LogVisitorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        try {
            // ── Skip conditions ───────────────────────────────────────────────

            // Admin area
            if ($request->is('admin', 'admin/*')) {
                return;
            }

            // Only log successful HTML page loads (GET, not AJAX/JSON/redirects)
            if ($request->method() !== 'GET') {
                return;
            }
            if ($request->expectsJson() || $request->ajax()) {
                return;
            }

            // Skip health check and Vite HMR
            if ($request->is('up', '_ignition/*', '@vite/*')) {
                return;
            }

            // Skip internal data-fetch endpoints that return JSON/partial content
            $skipPaths = [
                'cart/data',
                'notifications/recent',
                'notifications',
            ];
            foreach ($skipPaths as $skip) {
                if ($request->is($skip)) {
                    return;
                }
            }

            // ── Determine event type ─────────────────────────────────────────

            $eventType = 'page_view';
            $productId = null;

            if ($request->routeIs('home')) {
                $eventType = 'home_view';
            } elseif ($request->routeIs('shop.index')) {
                $eventType = 'shop_view';
            } elseif ($request->routeIs('product.show')) {
                $eventType  = 'product_view';
                // The route parameter may already be a resolved Product model
                $routeProduct = $request->route('product');
                if ($routeProduct instanceof Product) {
                    $productId = $routeProduct->item_id;
                } elseif (is_numeric($routeProduct)) {
                    $productId = (int) $routeProduct;
                }
            } elseif ($request->routeIs('cart.index')) {
                $eventType = 'cart_view';
            }

            // ── Parse user agent ──────────────────────────────────────────────

            $ua     = $request->userAgent() ?? '';
            $parsed = UserAgentParser::parse($ua);

            // ── Write the log row ─────────────────────────────────────────────

            VisitorLog::create([
                'user_id'         => auth()->id(),
                'session_id'      => $this->safeSessionId(),
                'ip_address'      => $request->ip(),
                'user_agent'      => mb_substr($ua, 0, 1000),
                'browser'         => $parsed['browser'],
                'browser_version' => $parsed['browser_version'],
                'os'              => $parsed['os'],
                'device_type'     => $parsed['device_type'],
                'url'             => mb_substr((string) $request->fullUrl(), 0, 1000),
                'path'            => mb_substr($request->path(), 0, 500),
                'referer'         => mb_substr((string) ($request->header('referer') ?? ''), 0, 1000) ?: null,
                'event_type'      => $eventType,
                'product_id'      => $productId,
            ]);
        } catch (\Throwable) {
            // Never let logging errors surface to the user or crash the app.
        }
    }

    /**
     * Read the session ID without throwing if the session hasn't started.
     */
    private function safeSessionId(): ?string
    {
        try {
            if (! session()->isStarted()) {
                return null;
            }
            // Store a one-way hash rather than the raw token so a DB leak cannot
            // be used to hijack sessions or reconstruct browsing paths outside
            // the analytics context.
            return hash('sha256', session()->getId());
        } catch (\Throwable) {
            return null;
        }
    }
}
