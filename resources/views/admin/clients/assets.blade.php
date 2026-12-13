@extends('layouts.app-admin')

@section('title', 'Aset ' . $client->client_name . ' | Admin Tepuk Tangan')

@php
    $typeLabels = [
        'gallery' => 'Gallery',
        'photobooth' => 'Photobooth',
        'lumenara' => 'Lumenara',
        'livestream' => 'Livestreaming',
    ];
    $assets = $client->assets->sortBy('sort_order');
@endphp

@section('content')
    <section class="admin-page">
        <div class="admin-container">
            <a href="{{ route('admin.clients.index') }}" class="admin-back">
                <x-admin-icon name="arrow-left" :size="16" />
                Daftar Klien
            </a>

            <x-flash />

            <header class="admin-header">
                <div class="admin-header__text">
                    <h1 class="admin-title">{{ $client->client_name }}</h1>
                    <p class="admin-client__meta">
                        <span class="admin-badge">{{ $typeLabels[$client->client_type] ?? ucfirst($client->client_type) }}</span>
                        @if ($client->month_date)
                            <span>{{ $client->month_date }}</span>
                        @endif
                    </p>
                </div>
                <div class="admin-header__actions">
                    <a href="{{ route('admin.clients.edit', $client) }}" class="admin-button admin-button--secondary">
                        <x-admin-icon name="pencil" :size="16" />
                        Edit Klien
                    </a>
                    <form method="POST" action="{{ route('admin.clients.destroy', $client) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="admin-button admin-button--danger-ghost" onclick="return confirm('Hapus klien ini? Aset terkait juga akan terhapus.')">
                            <x-admin-icon name="trash" :size="16" />
                            Hapus Klien
                        </button>
                    </form>
                </div>
            </header>

            <section class="admin-panel admin-sources" aria-labelledby="sources-title">
                <div class="admin-sources__head">
                    <div>
                        <h2 class="admin-section-title" id="sources-title">Sumber Google Drive</h2>
                        @if ($client->driveSources->isNotEmpty())
                            <p class="admin-hint">
                                Terakhir sync:
                                {{ $client->drive_synced_at ? $client->drive_synced_at->format('d M Y H:i') : 'Belum pernah' }}
                                · {{ $client->assets->count() }} aset
                            </p>
                        @endif
                    </div>
                    @if ($client->driveSources->isNotEmpty())
                        <form method="POST" action="{{ route('admin.clients.assets.sync', $client) }}" class="admin-sync-form">
                            @csrf
                            <button type="submit" class="admin-button admin-button--primary">
                                <x-admin-icon name="refresh" :size="16" />
                                Sync dari Google Drive
                            </button>
                        </form>
                    @endif
                </div>

                @if ($client->driveSources->isNotEmpty())
                    <ul class="admin-sources__list" role="list">
                        @foreach ($client->driveSources as $source)
                            <li>
                                <span class="admin-badge admin-badge--muted">{{ $source->link_type }}</span>
                                <a href="{{ $source->url }}" target="_blank" rel="noopener" class="admin-sources__link">
                                    <span>{{ $source->url }}</span>
                                    <x-admin-icon name="external" :size="14" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="admin-sources__empty">
                        Belum ada link Google Drive yang ditetapkan untuk klien ini. Semua aset diambil dari link Google Drive (bukan upload lokal).
                        <a href="{{ route('admin.clients.edit', $client) }}">Edit klien</a> untuk menambahkan link Google Drive.
                    </p>
                @endif
            </section>

            <div class="admin-section-head">
                <h2 class="admin-section-title">Aset Saat Ini</h2>
                <span class="admin-count">{{ $assets->count() }}</span>
            </div>

            @if ($assets->isEmpty())
                <div class="admin-empty">
                    <x-admin-icon name="image" :size="32" class="admin-empty__icon" />
                    <p class="admin-empty__title">Belum ada aset.</p>
                    <p class="admin-empty__text">Tambahkan link Google Drive lalu klik Sync.</p>
                </div>
            @else
                <ul class="admin-asset-grid" role="list">
                    @foreach ($assets as $asset)
                        @php($isVideo = $asset->file_type === 'video')
                        <li class="admin-asset">
                            <img
                                src="{{ $isVideo ? $asset->thumbnail_url : $asset->url }}"
                                alt="{{ $asset->alt ?: $client->client_name }}"
                                referrerpolicy="no-referrer"
                                loading="lazy"
                                decoding="async"
                            >
                            @if ($isVideo)
                                <span class="admin-asset__badge">
                                    <x-admin-icon name="play" :size="12" />
                                    Video
                                </span>
                            @endif
                            <form method="POST" action="{{ route('admin.assets.destroy', $asset) }}" class="admin-asset__delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-asset__delete-button" onclick="return confirm('Hapus aset ini dari website? File di Google Drive tidak akan terhapus.')">
                                    <x-admin-icon name="trash" :size="14" />
                                    Hapus dari web
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
@endsection
