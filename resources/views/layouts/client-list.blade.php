@extends('layouts.app')

@section('content')
    <section class="gallery-hero" aria-labelledby="gallery-title">
        <div class="gallery-hero__inner">
            <div class="gallery-hero__copy">
                <h1 class="gallery-hero__title" id="gallery-title">@yield('page-heading')</h1>
                <p class="gallery-hero__subtitle">@yield('page-subtitle')</p>

                <blockquote class="gallery-hero__quote">
                    <p>@yield('page-description')</p>
                    <cite>@yield('page-caption')</cite>
                </blockquote>
            </div>

        </div>
    </section>

    <section class="gallery-archive" aria-label="Client stories">
        <div class="gallery-card-grid">
            @forelse ($clients as $client)
                <a
                    class="gallery-card"
                    href="{{ route($detailRoute ?? 'gallery.detail', $client) }}"
                    aria-label="View full album for {{ $client->client_name }}"
                >
                    <span class="gallery-card__cover">
                        <img
                            src="{{ $client->cover_url ?: 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200&q=85' }}"
                            alt="{{ $client->client_name }} — Tepuk Tangan visual archive"
                            referrerpolicy="no-referrer"
                            loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                            decoding="async"
                            @if ($loop->first) fetchpriority="high" @endif
                        >
                        <span class="gallery-card__shade" aria-hidden="true"></span>
                    </span>

                    <span class="gallery-card__meta">
                        <span class="gallery-card__title">
                            <span class="gallery-card__name">{{ $client->client_name }}</span>
                            <span class="gallery-card__arrow" aria-hidden="true">→</span>
                        </span>
                    </span>
                    <span class="gallery-card__rule" aria-hidden="true"></span>
                </a>
            @empty
                <p class="client-list__empty">{{ $emptyMessage ?? 'No client stories yet.' }}</p>
            @endforelse
        </div>
    </section>

    <!-- Pagination -->
    <div style="margin-top:24px;display:flex;justify-content:center;align-items:center;gap:12px;flex-wrap:wrap;">
        @if ($clients->onFirstPage())
            <span style="color:#999;padding:8px 12px;border:1px solid #d4cfc7;border-radius:6px;">Previous</span>
        @else
            <a href="{{ $clients->previousPageUrl() }}" style="padding:8px 12px;border:1px solid #d4cfc7;border-radius:6px;color:#263317;text-decoration:none;font-weight:500;">Previous</a>
        @endif

        @for ($i = 1; $i <= $clients->lastPage(); $i++)
            @if ($i === $clients->currentPage())
                <span style="padding:8px 12px;border:1px solid #263317;border-radius:6px;background:#263317;color:#fff;">{{ $i }}</span>
            @else
                <a href="{{ $clients->url($i) }}" style="padding:8px 12px;border:1px solid #d4cfc7;border-radius:6px;color:#1a1814;text-decoration:none;">{{ $i }}</a>
            @endif
        @endfor

        @if ($clients->hasMorePages())
            <a href="{{ $clients->nextPageUrl() }}" style="padding:8px 12px;border:1px solid #d4cfc7;border-radius:6px;color:#263317;text-decoration:none;font-weight:500;">Next</a>
        @else
            <span style="color:#999;padding:8px 12px;border:1px solid #d4cfc7;border-radius:6px;">Next</span>
        @endif
    </div>
@endsection
