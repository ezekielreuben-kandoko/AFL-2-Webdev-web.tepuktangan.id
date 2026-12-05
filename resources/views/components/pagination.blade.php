@php
    $base = 'padding:8px 12px;border-radius:6px;';
    $disabled = 'color:#999;'.$base.'border:1px solid #d4cfc7;';
    $navArrow = $base.'border:1px solid #d4cfc7;color:#263317;text-decoration:none;font-weight:500;';
    $current = $base.'border:1px solid #263317;background:#263317;color:#fff;';
    $pageLink = $base.'border:1px solid #d4cfc7;color:#1a1814;text-decoration:none;';
@endphp

<div style="margin-top:24px;display:flex;justify-content:center;align-items:center;gap:12px;flex-wrap:wrap;">
    @if ($paginator->onFirstPage())
        <span style="{{ $disabled }}">Previous</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" style="{{ $navArrow }}">Previous</a>
    @endif

    @for ($i = 1; $i <= $paginator->lastPage(); $i++)
        @if ($i === $paginator->currentPage())
            <span style="{{ $current }}">{{ $i }}</span>
        @else
            <a href="{{ $paginator->url($i) }}" style="{{ $pageLink }}">{{ $i }}</a>
        @endif
    @endfor

    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" style="{{ $navArrow }}">Next</a>
    @else
        <span style="{{ $disabled }}">Next</span>
    @endif
</div>
