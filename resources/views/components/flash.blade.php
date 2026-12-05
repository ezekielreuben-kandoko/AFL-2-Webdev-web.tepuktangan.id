@props(['margin' => '24px'])

@if (session('success'))
    <div style="background:#dcfce7;color:#166534;padding:12px;border-radius:8px;margin-bottom:{{ $margin }};">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;margin-bottom:{{ $margin }};">{{ session('error') }}</div>
@endif

@if (session('warning'))
    <div style="background:#fef3c7;color:#92400e;padding:12px;border-radius:8px;margin-bottom:{{ $margin }};">{{ session('warning') }}</div>
@endif

@if ($errors->any())
    <div style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;margin-bottom:{{ $margin }};">
        <ul style="margin:0;padding-left:20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
