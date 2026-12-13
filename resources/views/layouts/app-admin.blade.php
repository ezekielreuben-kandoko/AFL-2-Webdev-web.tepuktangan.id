<!DOCTYPE html>
<html lang="id">
@include('layouts.head')
<body class="admin-body">
    @include('components.navbar_admin')

    <main class="admin-main">
        @yield('content')
    </main>

    @include('layouts.footer')
    <script src="{{ asset('mydesign/app.js') }}?v={{ filemtime(public_path('mydesign/app.js')) }}" defer></script>
</body>
</html>
