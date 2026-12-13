<div class="pagination">
    @if ($paginator->onFirstPage())
        <span class="pagination__disabled">Previous</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" class="pagination__arrow">Previous</a>
    @endif

    @for ($i = 1; $i <= $paginator->lastPage(); $i++)
        @if ($i === $paginator->currentPage())
            <span class="pagination__current">{{ $i }}</span>
        @else
            <a href="{{ $paginator->url($i) }}" class="pagination__page">{{ $i }}</a>
        @endif
    @endfor

    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="pagination__arrow">Next</a>
    @else
        <span class="pagination__disabled">Next</span>
    @endif
</div>
