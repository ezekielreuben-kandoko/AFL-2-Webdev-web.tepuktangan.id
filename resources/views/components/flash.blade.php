@php
    $messageTypes = ['success', 'error', 'warning'];
@endphp

@foreach ($messageTypes as $type)
    @if (session($type))
        <div class="admin-flash admin-flash--{{ $type }}" role="{{ $type === 'success' ? 'status' : 'alert' }}">
            {{ session($type) }}
        </div>
    @endif
@endforeach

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
