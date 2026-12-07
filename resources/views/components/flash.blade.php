@props(['margin' => '24px'])

@php
    $boxStyle = 'padding:12px;border-radius:8px;margin-bottom:'.$margin.';';
    $colors = [
        'success' => 'background:#dcfce7;color:#166534;',
        'error' => 'background:#fee2e2;color:#991b1b;',
        'warning' => 'background:#fef3c7;color:#92400e;',
    ];
@endphp

@foreach ($colors as $type => $color)
    @if (session($type))
        <div style="{{ $color.$boxStyle }}">{{ session($type) }}</div>
    @endif
@endforeach

@if ($errors->any())
    <div style="{{ $colors['error'].$boxStyle }}">
        <ul style="margin:0;padding-left:20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
