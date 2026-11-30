{{--
  Reusable star-rating display (read-only).

  Parameters:
    $rating   float  0–5      Average rating to display.
    $count    int    ≥ 0      Number of real user ratings.
    $size     string          'sm' (default) or 'md' — icon size.
    $compact  bool            If true, hide the "No ratings yet" text
                              (useful for product cards). Default false.
    $id       string|null     Optional wrapper id for JS targeting.
--}}
@php
    $rating  = (float) ($rating  ?? 0);
    $count   = (int)   ($count   ?? 0);
    $size    = $size   ?? 'sm';
    $compact = $compact ?? false;
    $id      = $id     ?? null;
@endphp

<div class="d-flex align-items-center gap-1"
     @if($id) id="{{ $id }}" @endif>

    {{-- Stars ---------------------------------------------------------------- --}}
    <span class="text-warning {{ $size === 'md' ? 'font-size-16' : 'font-size-12' }} rating-stars">
        @for ($i = 1; $i <= 5; $i++)
            @if ($rating >= $i - 0.25)
                <i class="fas fa-star"></i>
            @elseif ($rating >= $i - 0.75)
                <i class="fas fa-star-half-alt"></i>
            @else
                <i class="far fa-star"></i>
            @endif
        @endfor
    </span>

    {{-- Count / average text ------------------------------------------------ --}}
    @if ($count > 0)
        <small class="text-muted rating-count-text" data-count="{{ $count }}">
            {{ number_format($rating, 1) }}&nbsp;({{ $count }})
        </small>
    @elseif (! $compact)
        <small class="text-muted rating-count-text" data-count="0">
            No ratings yet
        </small>
    @endif

</div>
