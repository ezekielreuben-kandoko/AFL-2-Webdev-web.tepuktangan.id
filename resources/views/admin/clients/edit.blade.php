@extends('layouts.app-admin')

@section('title', 'Edit Klien | Admin Tepuk Tangan')

@section('content')
    <section class="" style="padding: clamp(48px, 7vw, 88px) clamp(64px, 9vw, 112px);">
        <div class="home-intro-copy" style="max-width:1000px;margin:0 auto;">
            <x-flash />

            <h1 style="font-family:'Bodoni Moda',Georgia,serif;font-size:clamp(32px,5vw,48px);line-height:1.1;margin:0 0 32px;">Edit Klien</h1>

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
