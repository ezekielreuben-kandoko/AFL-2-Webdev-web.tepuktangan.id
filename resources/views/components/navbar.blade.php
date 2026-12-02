@php
    $brand = match (true) {
        request()->routeIs('photobooth', 'photobooth.detail') => [
            'logo' => 'logo_photobooth.png',
            'alt' => 'Lifetime',
        ],
        request()->routeIs('livestreaming', 'livestreaming.detail') => [
            'logo' => 'logo_livestream.png',
            'alt' => 'Liveplus',
        ],
        request()->routeIs('lumenara', 'lumenara.detail') => [
            'logo' => 'lumenaara_white.png',
            'alt' => 'Lumenara',
        ],
        default => [
            'logo' => 'tepuktangan_white.png',
            'alt' => 'Tepuk Tangan',
        ],
    };

    $active = [
        'home'         => request()->routeIs('home', 'root'),
        'gallery'      => request()->routeIs('gallery', 'gallery.detail'),
        'photobooth'   => request()->routeIs('photobooth', 'photobooth.detail'),
        'livestreaming'=> request()->routeIs('livestreaming', 'livestreaming.detail'),
        'lumenara'     => request()->routeIs('lumenara', 'lumenara.detail'),
        'inquiry'      => request()->routeIs('inquiry'),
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
        <a
            @class(['nav__link', 'is-active' => $active['home']])
            href="{{ route('home') }}"
            @if ($active['home']) aria-current="page" @endif
        >Home</a>
        <a
            @class(['nav__link', 'is-active' => $active['gallery']])
            href="{{ route('gallery') }}"
            @if ($active['gallery']) aria-current="page" @endif
        >Gallery</a>
        <a
            @class(['nav__link', 'is-active' => $active['photobooth']])
            href="{{ route('photobooth') }}"
            @if ($active['photobooth']) aria-current="page" @endif
        >Photobooth</a>
        <a
            @class(['nav__link', 'is-active' => $active['livestreaming']])
            href="{{ route('livestreaming') }}"
            @if ($active['livestreaming']) aria-current="page" @endif
        >LiveStreaming</a>
        <a
            @class(['nav__link', 'is-active' => $active['lumenara']])
            href="{{ route('lumenara') }}"
            @if ($active['lumenara']) aria-current="page" @endif
        >Lumenara</a>
        <a
            @class(['nav__link', 'is-active' => $active['inquiry']])
            href="{{ route('inquiry') }}"
            @if ($active['inquiry']) aria-current="page" @endif
        >Inquiry</a>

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
