@extends('layouts.app-admin')

@section('title', 'Tambah Klien | Admin Tepuk Tangan')

@section('content')
    <section class="admin-page">
        <div class="admin-container admin-container--narrow">
            <a href="{{ route('admin.clients.index') }}" class="admin-back">
                <x-admin-icon name="arrow-left" :size="16" />
                Daftar Klien
            </a>

            <x-flash />

            <header class="admin-header">
                <h1 class="admin-title">Tambah Klien Baru</h1>
            </header>

            @include('admin.clients._form', [
                'client' => null,
                'action' => route('admin.clients.store'),
                'method' => null,
                'submitLabel' => 'Simpan Klien',
                'cancelUrl' => route('admin.clients.index'),
            ])
        </div>
    </section>
@endsection
