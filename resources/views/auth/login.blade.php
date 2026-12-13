@extends('layouts.app')

@section('title', 'Login | Tepuk Tangan')

@section('body-class', 'login-body')

@section('content')
    <section class="login-page">
        <div class="login-card">
            <header class="login-card__header">
                <h1 class="login-card__title">Masuk</h1>
                <p class="login-card__subtitle">Selamat datang kembali</p>
            </header>

            @if (session('error'))
                <div class="admin-flash admin-flash--error" role="alert">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="admin-flash admin-flash--error" role="alert">
                    @if ($errors->count() === 1)
                        {{ $errors->first() }}
                    @else
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="login-form">
                @csrf

                <div class="admin-field">
                    <label class="admin-label" for="login-email">Alamat Email</label>
                    <input
                        id="login-email"
                        class="admin-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        required
                        autofocus
                        @error('email') aria-invalid="true" @enderror
                        placeholder="test@tepuktangan.id"
                    >
                </div>

                <div class="admin-field">
                    <label class="admin-label" for="login-password">Kata Sandi</label>
                    <div class="login-password">
                        <input
                            id="login-password"
                            class="admin-input"
                            type="password"
                            name="password"
                            autocomplete="current-password"
                            required
                            @error('password') aria-invalid="true" @enderror
                            placeholder="Masukkan kata sandi"
                        >
                        <button type="button" class="login-password__toggle" aria-controls="login-password" aria-pressed="false" aria-label="Tampilkan kata sandi">
                            <x-admin-icon name="eye" />
                        </button>
                    </div>
                </div>

                <button type="submit" class="admin-button admin-button--primary admin-button--block">Masuk</button>
            </form>
        </div>
    </section>

    <script>
        (function () {
            var toggle = document.querySelector('.login-password__toggle');
            var input = document.getElementById('login-password');
            if (!toggle || !input) return;

            toggle.addEventListener('click', function () {
                var isVisible = input.type === 'text';
                input.type = isVisible ? 'password' : 'text';
                toggle.setAttribute('aria-pressed', String(!isVisible));
                toggle.setAttribute('aria-label', isVisible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
            });
        })();
    </script>
@endsection
