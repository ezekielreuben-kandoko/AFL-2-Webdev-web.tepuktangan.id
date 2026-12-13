@php
    $links = [
        ['label' => 'Daftar Klien', 'route' => 'admin.clients.index', 'active' => request()->routeIs('admin.clients.index', 'admin.clients.edit', 'admin.clients.assets')],
        ['label' => 'Tambah Klien', 'route' => 'admin.clients.create', 'active' => request()->routeIs('admin.clients.create')],
    ];
@endphp

<nav class="nav admin-nav" aria-label="Navigasi admin">
    <a href="{{ route('admin.clients.index') }}" class="nav__brand admin-nav__brand">
        <span class="nav__brand-logo">
            <img src="{{ asset('assets/Logo/nav/tepuktangan_white.png') }}" alt="Tepuk Tangan" />
        </span>
        <span class="admin-nav__tag">Admin</span>
    </a>
    <button
        class="nav__toggle"
        type="button"
        aria-label="Buka menu navigasi"
        aria-expanded="false"
        aria-controls="admin-navigation"
    >
        <span></span>
        <span></span>
        <span></span>
    </button>
    <div class="nav__menu admin-nav__menu" id="admin-navigation">
        @foreach ($links as $link)
            <a
                @class(['nav__link', 'is-active' => $link['active']])
                href="{{ route($link['route']) }}"
                @if ($link['active']) aria-current="page" @endif
            >{{ $link['label'] }}</a>
        @endforeach

        <form method="POST" action="{{ route('logout') }}" class="admin-nav__logout">
            @csrf
            <button type="submit" class="nav__link admin-nav__logout-button">
                <x-admin-icon name="logout" :size="16" />
                Logout
            </button>
        </form>
    </div>
</nav>
