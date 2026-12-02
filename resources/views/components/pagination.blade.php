<div style="margin-top:24px;display:flex;justify-content:center;align-items:center;gap:12px;flex-wrap:wrap;">
    @if ($paginator->onFirstPage())
        <span style="color:#999;padding:8px 12px;border:1px solid #d4cfc7;border-radius:6px;">Previous</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" style="padding:8px 12px;border:1px solid #d4cfc7;border-radius:6px;color:#263317;text-decoration:none;font-weight:500;">Previous</a>
    @endif

    @for ($i = 1; $i <= $paginator->lastPage(); $i++)
        @if ($i === $paginator->currentPage())
            <span style="padding:8px 12px;border:1px solid #263317;border-radius:6px;background:#263317;color:#fff;">{{ $i }}</span>
        @else
            <a href="{{ $paginator->url($i) }}" style="padding:8px 12px;border:1px solid #d4cfc7;border-radius:6px;color:#1a1814;text-decoration:none;">{{ $i }}</a>
        @endif
    @endfor

    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" style="padding:8px 12px;border:1px solid #d4cfc7;border-radius:6px;color:#263317;text-decoration:none;font-weight:500;">Next</a>
    @else
        <span style="color:#999;padding:8px 12px;border:1px solid #d4cfc7;border-radius:6px;">Next</span>
    @endif
</div>