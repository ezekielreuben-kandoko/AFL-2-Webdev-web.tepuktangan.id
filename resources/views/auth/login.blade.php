@extends('layouts.app')

@section('title', 'Login | Tepuk Tangan')

@section('content')
    <section class="login-page" style="padding: clamp(48px, 7vw, 88px) clamp(64px, 9vw, 112px); background: #f5f2ec; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
        <div class="login-card" style="background: #ffffff; border-radius: 12px; width: 100%; max-width: 420px; box-shadow: 0 25px 50px rgba(38, 51, 23, 0.15); overflow: hidden;">
            <div class="login-header" style="background: linear-gradient(135deg, #263317, #1a1d1f); color: #ffffff; padding: 64px 40px; text-align: center;">
                <h1 style="font-family: 'Bodoni Moda', Georgia, serif; font-size: clamp(32px, 5vw, 48px); font-weight: 400; line-height: 1.1; margin: 0 0 8px;">Masuk</h1>
                <p style="font-family: 'Glacial Indifference', Arial, sans-serif; font-size: 16px; opacity: 0.9; margin: 0;">Selamat datang kembali</p>
            </div>

            <div class="login-body" style="padding: 40px 48px;">
                @if (session('error'))
                    <div style="background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 24px; text-align: center;">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div style="background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 24px;">
                        <ul style="margin: 0; padding-left: 20px; font-size: 14px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" style="max-width: 360px; margin: 0 auto;">
                    @csrf

                    <div style="margin-bottom: 24px;">
                        <label style="display: block; font-family: 'Glacial Indifference', Arial, sans-serif; font-size: 14px; color: #6b6a64; margin-bottom: 8px;">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            style="width: 100%; padding: 14px 16px; border: 1px solid #d4cfc7; border-radius: 8px; font-family: 'Glacial Indifference', Arial, sans-serif; font-size: 16px; transition: border-color 0.2s; box-sizing: border-box;"
                            placeholder="test@tepuktangan.id">
                    </div>

                    <div style="margin-bottom: 28px;">
                        <label style="display: block; font-family: 'Glacial Indifference', Arial, sans-serif; font-size: 14px; color: #6b6a64; margin-bottom: 8px;">Kata Sandi</label>
                        <input type="password" name="password" required
                            style="width: 100%; padding: 14px 16px; border: 1px solid #d4cfc7; border-radius: 8px; font-family: 'Glacial Indifference', Arial, sans-serif; font-size: 16px; transition: border-color 0.2s; box-sizing: border-box;"
                            placeholder="Masukkan kata sandi">
                    </div>

                    <button type="submit"
                        style="width: 100%; background: #263317; color: #ffffff; border: none; padding: 16px 24px; border-radius: 8px; font-family: 'Bodoni Moda', Georgia, serif; font-size: 18px; font-weight: 500; line-height: 1.4; cursor: pointer; margin-top: 8px; transition: background-color 0.2s; margin-bottom: 16px;">
                        Masuk
                    </button>

                    </div>
        </div>
    </section>
@endsection
