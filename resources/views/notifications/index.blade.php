@extends('layouts.app')

@section('title', 'Notifications — Blesmart')

@section('content')
<div class="container py-4" style="max-width:680px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="font-rubik mb-0">Notifications</h4>
        @if($notifications->total() > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}" id="read-all-form">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-secondary">
                    Mark all read
                </button>
            </form>
        @endif
    </div>

    @if($notifications->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="fas fa-bell-slash fa-3x mb-3 opacity-25"></i>
            <p class="mb-0">You have no notifications yet.</p>
        </div>
    @else
        <div class="list-group">
            @foreach($notifications as $n)
                @php
                    $meta = match($n->data['type'] ?? '') {
                        'new_product'     => ['icon' => 'fas fa-box-open',    'color' => '#0d6efd'],
                        'review_approved' => ['icon' => 'fas fa-comment-dots','color' => '#198754'],
                        'order_status'    => ['icon' => 'fas fa-shopping-bag','color' => '#6f42c1'],
                        default           => ['icon' => 'fas fa-bell',        'color' => '#6c757d'],
                    };
                @endphp
                <a href="{{ $n->data['url'] ?? '#' }}"
                   class="list-group-item list-group-item-action d-flex gap-3 py-3
                          {{ $n->read_at ? '' : 'notif-unread' }}">
                    <div class="notif-icon-wrap flex-shrink-0"
                         style="background:{{ $meta['color'] }}1a; color:{{ $meta['color'] }};">
                        <i class="{{ $meta['icon'] }}"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <strong class="font-size-14">{{ $n->data['title'] ?? 'Notification' }}</strong>
                            <small class="text-muted ms-2 flex-shrink-0">{{ $n->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-0 text-muted font-size-14">{{ $n->data['body'] ?? '' }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
