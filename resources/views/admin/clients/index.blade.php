@extends('layouts.app-admin')

@section('title', 'Kelola Klien | Admin Tepuk Tangan')

@php
    $typeLabels = [
        'gallery' => 'Gallery',
        'photobooth' => 'Photobooth',
        'lumenara' => 'Lumenara',
        'livestream' => 'Livestreaming',
    ];
@endphp

@section('content')
    <section class="admin-page">
        <div class="admin-container">
            <x-flash />

            <header class="admin-header">
                <div class="admin-header__text">
                    <h1 class="admin-title">Kelola Klien</h1>
                    <p class="admin-subtitle">
                        {{ $clients->total() }} klien{{ $search ? ' cocok dengan “'.$search.'”' : '' }}
                    </p>
                </div>
                <div class="admin-header__actions">
                    <a href="{{ route('admin.clients.create') }}" class="admin-button admin-button--primary">
                        <x-admin-icon name="plus" />
                        Tambah Klien Baru
                    </a>
                </div>
            </header>

            <form method="GET" action="{{ route('admin.clients.index') }}" class="admin-search" role="search">
                <label for="client-search" class="visually-hidden">Cari nama klien</label>
                <div class="admin-search__field">
                    <x-admin-icon name="search" class="admin-search__icon" />
                    <input
                        id="client-search"
                        class="admin-input admin-search__input"
                        type="search"
                        name="search"
                        value="{{ $search ?? '' }}"
                        placeholder="Cari nama klien..."
                    >
                </div>
                <button type="submit" class="admin-button admin-button--secondary">Cari</button>
                @if ($search)
                    <a href="{{ route('admin.clients.index') }}" class="admin-button admin-button--ghost">Reset</a>
                @endif
            </form>

            @if ($clients->isEmpty())
                <div class="admin-empty">
                    <x-admin-icon name="image" :size="32" class="admin-empty__icon" />
                    @if ($search)
                        <p class="admin-empty__title">Tidak ada klien bernama “{{ $search }}”.</p>
                        <p class="admin-empty__text">Periksa ejaan atau tampilkan semua klien.</p>
                        <a href="{{ route('admin.clients.index') }}" class="admin-button admin-button--secondary">Tampilkan semua klien</a>
                    @else
                        <p class="admin-empty__title">Belum ada klien.</p>
                        <p class="admin-empty__text">Tambahkan klien pertama beserta link Google Drive-nya.</p>
                        <a href="{{ route('admin.clients.create') }}" class="admin-button admin-button--primary">
                            <x-admin-icon name="plus" />
                            Tambah Klien Baru
                        </a>
                    @endif
                </div>
            @else
                <ul class="admin-client-grid" role="list">
                    @foreach ($clients as $client)
                        <li class="admin-client">
                            <a href="{{ route('admin.clients.assets', $client) }}" class="admin-client__cover">
                                @if ($client->cover_url)
                                    <img src="{{ $client->cover_url }}" alt="" referrerpolicy="no-referrer" loading="lazy" decoding="async">
                                @else
                                    <span class="admin-client__placeholder">
                                        <x-admin-icon name="image" :size="28" />
                                        Belum ada cover
                                    </span>
                                @endif
                                <span class="visually-hidden">Kelola aset {{ $client->client_name }}</span>
                            </a>

                            <div class="admin-client__body">
                                <h2 class="admin-client__name">
                                    <a href="{{ route('admin.clients.assets', $client) }}">{{ $client->client_name }}</a>
                                </h2>
                                <p class="admin-client__meta">
                                    <span class="admin-badge">{{ $typeLabels[$client->client_type] ?? ucfirst($client->client_type) }}</span>
                                    @if ($client->month_date)
                                        <span>{{ $client->month_date }}</span>
                                    @endif
                                </p>
                            </div>

                            <div class="admin-client__actions">
                                <a href="{{ route('admin.clients.edit', $client) }}" class="admin-button admin-button--small admin-button--ghost">
                                    <x-admin-icon name="pencil" :size="15" />
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.clients.destroy', $client) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-button admin-button--small admin-button--danger-ghost" onclick="return confirm('Hapus klien ini? Aset terkait juga akan terhapus.')">
                                        <x-admin-icon name="trash" :size="15" />
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>

                @if ($clients->hasPages())
                    <x-pagination :paginator="$clients" />
                @endif
            @endif
        </div>
    </section>
@endsection
