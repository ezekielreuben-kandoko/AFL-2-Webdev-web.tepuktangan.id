<!DOCTYPE html>
<html lang="en">
@include('layouts.partials.head')
<body>
    <main>
        @include('components.navbar_admin')
        @yield('content')
    </main>

    @include('layouts.footer')
    <script src="{{ asset('mydesign/app.js') }}?v={{ filemtime(public_path('mydesign/app.js')) }}" defer></script>
</body>
</html>
