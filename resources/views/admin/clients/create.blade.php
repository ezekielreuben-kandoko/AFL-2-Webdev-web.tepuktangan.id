@extends('layouts.app-admin')

@section('title', 'Tambah Klien | Admin Tepuk Tangan')

@section('content')
    <section class="home-intro" style="padding: clamp(48px, 7vw, 88px) clamp(64px, 9vw, 112px);">
        <div class="home-intro-copy" style="max-width:600px;margin:0 auto;">
            <x-flash />

            <h1 style="font-family:'Bodoni Moda',Georgia,serif;font-size:clamp(32px,5vw,48px);line-height:1.1;margin:0 0 32px;">Tambah Klien Baru</h1>

            @include('admin.clients._form', [
                'client' => null,
                'action' => route('admin.clients.store'),
                'method' => null,
                'submitLabel' => 'Simpan Klien',
                'cancelUrl' => null,
            ])
        </div>
    </section>
@endsection
