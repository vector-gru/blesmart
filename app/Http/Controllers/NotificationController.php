<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    // Icon and colour mappings kept in one place
    private const TYPE_META = [
        'new_product'    => ['icon' => 'fas fa-box-open',    'color' => '#0d6efd'],
        'review_approved'=> ['icon' => 'fas fa-comment-dots','color' => '#198754'],
        'order_status'   => ['icon' => 'fas fa-shopping-bag','color' => '#6f42c1'],
    ];

    /** All notifications — marks every unread one as read on visit. */
    public function index(): View
    {
        $user          = auth()->user();
        $notifications = $user->notifications()->paginate(20);

        // Mark all unread as read while the user is on this page
        $user->unreadNotifications()->update(['read_at' => now()]);

        return view('notifications.index', compact('notifications'));
    }

    /** Last 8 notifications as JSON — called by the navbar dropdown via AJAX. */
    public function recent(): JsonResponse
    {
        $user  = auth()->user();
        $items = $user->notifications()->latest()->take(8)->get();

        $data = $items->map(function ($n) {
            $meta = self::TYPE_META[$n->data['type'] ?? ''] ?? ['icon' => 'fas fa-bell', 'color' => '#6c757d'];

            return [
                'id'    => $n->id,
                'read'  => ! is_null($n->read_at),
                'title' => $n->data['title'] ?? 'Notification',
                'body'  => $n->data['body']  ?? '',
                'url'   => $n->data['url']   ?? '#',
                'icon'  => $meta['icon'],
                'color' => $meta['color'],
                'time'  => $n->created_at->diffForHumans(),
            ];
        });

        return response()->json($data);
    }

    /** Mark a single notification as read. */
    public function markRead(string $id): JsonResponse
    {
        auth()->user()
              ->notifications()
              ->where('id', $id)
              ->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    /** Mark every unread notification as read. */
    public function readAll(): JsonResponse
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }
}
