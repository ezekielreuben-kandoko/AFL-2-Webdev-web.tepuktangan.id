@extends('layouts.app-admin')

@section('title', 'Edit Klien | Admin Tepuk Tangan')

@section('content')
    <section class="admin-page">
        <div class="admin-container admin-container--narrow">
            <a href="{{ route('admin.clients.assets', $client) }}" class="admin-back">
                <x-admin-icon name="arrow-left" :size="16" />
                Aset {{ $client->client_name }}
            </a>

            <x-flash />

            <header class="admin-header">
                <div class="admin-header__text">
                    <h1 class="admin-title">Edit Klien</h1>
                    <p class="admin-subtitle">{{ $client->client_name }}</p>
                </div>
            </header>

            @include('admin.clients._form', [
                'client' => $client,
                'action' => route('admin.clients.update', $client),
                'method' => 'PUT',
                'submitLabel' => 'Perbarui Klien',
                'cancelUrl' => route('admin.clients.index'),
            ])
        </div>
    </section>
@endsection
