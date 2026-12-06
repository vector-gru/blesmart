<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\VisitorLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VisitorLogController extends Controller
{
    // ── Index ────────────────────────────────────────────────────────────────

    public function index(Request $request): View
    {
        // ── Date range (default: last 7 days) ────────────────────────────────
        $dateFrom = $request->input('date_from', now()->subDays(6)->toDateString());
        $dateTo   = $request->input('date_to',   now()->toDateString());

        $from = Carbon::parse($dateFrom)->startOfDay();
        $to   = Carbon::parse($dateTo)->endOfDay();

        // ── Sorting ──────────────────────────────────────────────────────────
        $allowedSorts = ['created_at', 'ip_address', 'browser', 'os', 'device_type', 'event_type'];
        $sortBy  = in_array($request->input('sort'), $allowedSorts, true)
                    ? $request->input('sort')
                    : 'created_at';
        $sortDir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        // ── Build query ──────────────────────────────────────────────────────
        $query = VisitorLog::with(['user:id,username,email', 'product:item_id,item_name'])
            ->whereBetween('created_at', [$from, $to]);

        // Helper: escape LIKE metacharacters to prevent wildcard injection
        $escapeLike = fn (string $v): string => str_replace(
            ['\\', '%', '_'],
            ['\\\\', '\\%', '\\_'],
            $v
        );

        // User type
        if ($request->filled('user_type')) {
            match ($request->input('user_type')) {
                'logged_in' => $query->whereNotNull('user_id'),
                'guest'     => $query->whereNull('user_id'),
                default     => null,
            };
        }

        // Device type
        if ($request->input('device_type') && $request->input('device_type') !== 'all') {
            $query->where('device_type', $request->input('device_type'));
        }

        // Event type
        if ($request->input('event_type') && $request->input('event_type') !== 'all') {
            $query->where('event_type', $request->input('event_type'));
        }

        // Browser (partial match — LIKE metacharacters escaped)
        if ($request->filled('browser')) {
            $query->where('browser', 'like', '%' . $escapeLike($request->input('browser')) . '%');
        }

        // OS (partial match — LIKE metacharacters escaped)
        if ($request->filled('os')) {
            $query->where('os', 'like', '%' . $escapeLike($request->input('os')) . '%');
        }

        // IP search (LIKE metacharacters escaped)
        if ($request->filled('ip')) {
            $query->where('ip_address', 'like', '%' . $escapeLike($request->input('ip')) . '%');
        }

        // Path / URL search (LIKE metacharacters escaped)
        if ($request->filled('path')) {
            $query->where('path', 'like', '%' . $escapeLike($request->input('path')) . '%');
        }

        // Bots: excluded by default
        if ($request->input('include_bots') !== '1') {
            $query->where('device_type', '!=', 'bot');
        }

        $query->orderBy($sortBy, $sortDir);

        $logs = $query->paginate(30)->withQueryString();

        // ── Period stats (always exclude bots for the summary numbers) ───────
        $statsBase = fn () => VisitorLog::whereBetween('created_at', [$from, $to])
            ->where('device_type', '!=', 'bot');

        $stats = [
            'total'         => (clone $statsBase())->count(),
            'unique_ips'    => (clone $statsBase())->distinct('ip_address')->count('ip_address'),
            'logged_in'     => (clone $statsBase())->whereNotNull('user_id')->count(),
            'product_views' => (clone $statsBase())->where('event_type', 'product_view')->count(),
            'today'         => VisitorLog::where('device_type', '!=', 'bot')
                                ->whereDate('created_at', today())->count(),
        ];

        // ── Breakdown queries (for summary cards) ────────────────────────────
        $topPages = VisitorLog::whereBetween('created_at', [$from, $to])
            ->where('device_type', '!=', 'bot')
            ->select('path', DB::raw('COUNT(*) as visits'))
            ->groupBy('path')
            ->orderByDesc('visits')
            ->limit(8)
            ->get();

        $browserBreakdown = VisitorLog::whereBetween('created_at', [$from, $to])
            ->where('device_type', '!=', 'bot')
            ->select('browser', DB::raw('COUNT(*) as cnt'))
            ->groupBy('browser')
            ->orderByDesc('cnt')
            ->limit(6)
            ->get();

        $deviceBreakdown = VisitorLog::whereBetween('created_at', [$from, $to])
            ->where('device_type', '!=', 'bot')
            ->select('device_type', DB::raw('COUNT(*) as cnt'))
            ->groupBy('device_type')
            ->orderByDesc('cnt')
            ->get();

        // Top viewed products
        $topProductRows = VisitorLog::whereBetween('created_at', [$from, $to])
            ->where('event_type', 'product_view')
            ->whereNotNull('product_id')
            ->select('product_id', DB::raw('COUNT(*) as views'))
            ->groupBy('product_id')
            ->orderByDesc('views')
            ->limit(5)
            ->get();

        $productMap = Product::whereIn('item_id', $topProductRows->pluck('product_id'))
            ->with('primaryImage')
            ->get()
            ->keyBy('item_id');

        $topProducts = $topProductRows->map(fn ($row) => [
            'product' => $productMap[$row->product_id] ?? null,
            'views'   => $row->views,
        ])->filter(fn ($r) => $r['product'] !== null)->values();

        return view('admin.visitors.index', compact(
            'logs',
            'stats',
            'topPages',
            'browserBreakdown',
            'deviceBreakdown',
            'topProducts',
            'dateFrom',
            'dateTo',
            'sortBy',
            'sortDir',
        ));
    }

    // ── CSV Export ───────────────────────────────────────────────────────────

    public function export(Request $request): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $dateFrom = $request->input('date_from', now()->subDays(6)->toDateString());
        $dateTo   = $request->input('date_to',   now()->toDateString());

        $from = Carbon::parse($dateFrom)->startOfDay();
        $to   = Carbon::parse($dateTo)->endOfDay();

        // Hard cap: max 90-day window to prevent multi-GB exports on shared hosting
        $maxDays = 90;
        if ($from->diffInDays($to) > $maxDays) {
            $from     = $to->copy()->subDays($maxDays)->startOfDay();
            $dateFrom = $from->toDateString();
        }

        $query = VisitorLog::with(['user:id,username,email', 'product:item_id,item_name'])
            ->whereBetween('created_at', [$from, $to]);

        if ($request->input('user_type') === 'logged_in') {
            $query->whereNotNull('user_id');
        } elseif ($request->input('user_type') === 'guest') {
            $query->whereNull('user_id');
        }

        if ($request->input('device_type') && $request->input('device_type') !== 'all') {
            $query->where('device_type', $request->input('device_type'));
        }

        if ($request->input('event_type') && $request->input('event_type') !== 'all') {
            $query->where('event_type', $request->input('event_type'));
        }

        if ($request->input('include_bots') !== '1') {
            $query->where('device_type', '!=', 'bot');
        }

        $query->orderByDesc('created_at');

        // Hard row cap: prevent memory exhaustion on shared hosting
        // (50,000 rows at ~500 bytes each ≈ 25 MB CSV — safe upper bound)
        $query->limit(50_000);

        $filename = 'visitor-logs-' . $dateFrom . '-to-' . $dateTo . '.csv';

        $headers = [
            'Content-Type'              => 'text/csv; charset=UTF-8',
            'Content-Disposition'       => "attachment; filename=\"{$filename}\"",
            'X-Accel-Buffering'         => 'no',  // disable nginx buffering for streaming
            'Cache-Control'             => 'no-cache, no-store',
        ];

        // StreamedResponse writes directly to php://output — no in-memory accumulation
        // regardless of how many rows the query returns.
        return response()->stream(function () use ($query) {
            $out = fopen('php://output', 'w');

            // UTF-8 BOM so Excel opens the file correctly without encoding prompts
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'ID', 'Date & Time', 'IP Address', 'User', 'User ID',
                'Session ID', 'Device Type', 'Browser', 'Browser Version',
                'OS', 'Event Type', 'Path', 'Full URL', 'Referer',
                'Product ID', 'Product Name',
            ]);

            $query->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $log) {
                    fputcsv($out, [
                        $log->id,
                        $log->created_at->format('Y-m-d H:i:s'),
                        $log->ip_address,
                        $log->user?->username ?? 'Guest',
                        $log->user_id ?? '',
                        $log->session_id ?? '',
                        $log->device_type,
                        $log->browser,
                        $log->browser_version,
                        $log->os,
                        $log->event_type,
                        $log->path,
                        $log->url,
                        $log->referer ?? '',
                        $log->product_id ?? '',
                        $log->product?->item_name ?? '',
                    ]);
                }
                // Flush buffer after each chunk so the browser receives data progressively
                if (ob_get_level() > 0) {
                    ob_flush();
                }
                flush();
            });

            fclose($out);
        }, 200, $headers);
    }
}
