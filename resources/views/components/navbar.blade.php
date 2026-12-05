@php
    $brand = \App\Support\Brand::logo();

    $links = [
        ['label' => 'Home', 'route' => 'home', 'active' => request()->routeIs('home', 'root')],
        ['label' => 'Gallery', 'route' => 'gallery', 'active' => request()->routeIs('gallery', 'gallery.detail')],
        ['label' => 'Photobooth', 'route' => 'photobooth', 'active' => request()->routeIs('photobooth', 'photobooth.detail')],
        ['label' => 'LiveStreaming', 'route' => 'livestreaming', 'active' => request()->routeIs('livestreaming', 'livestreaming.detail')],
        ['label' => 'Lumenara', 'route' => 'lumenara', 'active' => request()->routeIs('lumenara', 'lumenara.detail')],
        ['label' => 'Inquiry', 'route' => 'inquiry', 'active' => request()->routeIs('inquiry')],
    ];
@endphp

<nav class="nav" aria-label="Navigasi utama">
    <a class="nav__brand" href="{{ route('home') }}">
        <span class="nav__brand-logo">
            <img src="{{ asset('assets/Logo/nav/'.$brand['logo']) }}" alt="{{ $brand['alt'] }}" />
        </span>
    </a>
    <button
        class="nav__toggle"
        type="button"
        aria-label="Buka menu navigasi"
        aria-expanded="false"
        aria-controls="primary-navigation"
    >
        <span></span>
        <span></span>
        <span></span>
    </button>
    <div class="nav__menu" id="primary-navigation">
        @foreach ($links as $link)
            <a
                @class(['nav__link', 'is-active' => $link['active']])
                href="{{ route($link['route']) }}"
                @if ($link['active']) aria-current="page" @endif
            >{{ $link['label'] }}</a>
        @endforeach

        <!-- Auth links di sisi kanan navbar -->
        <div class="nav__auth">
            @auth
                <a href="{{ route('admin.clients.index') }}" class="nav__link nav__avatar" title="Profil {{ auth()->user()->name }}">
                    <span class="avatar">?</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;" onsubmit="return confirm('Yakin ingin keluar?')">
                    @csrf
                    <button type="submit" class="nav__link nav__logout">Keluar</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="nav__link">Login</a>
            @endguest
        </div>
    </div>
</nav>
