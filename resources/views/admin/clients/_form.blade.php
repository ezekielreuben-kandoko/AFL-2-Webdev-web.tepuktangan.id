@php
    $clientType = old('client_type', $client?->client_type);
    $driveLinks = old('drive_links', $client?->driveSources->pluck('url')->implode("\n"));
    $typeOptions = [
        'gallery' => 'Gallery (Fotografi)',
        'photobooth' => 'Photobooth',
        'lumenara' => 'Lumenara',
        'livestream' => 'Livestreaming',
    ];
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="admin-panel admin-form">
    @csrf
    @if ($method)
        @method($method)
    @endif

    <div class="admin-field">
        <label class="admin-label" for="client_name">Nama Klien</label>
        <input id="client_name" class="admin-input" type="text" name="client_name" value="{{ old('client_name', $client?->client_name) }}" required @error('client_name') aria-invalid="true" @enderror>
        @error('client_name')
            <p class="admin-hint admin-hint--error">{{ $message }}</p>
        @enderror
    </div>

    <div class="admin-form__row">
        <div class="admin-field">
            <label class="admin-label" for="client_type">Tipe Klien</label>
            <select id="client_type" class="admin-input admin-select" name="client_type" required @error('client_type') aria-invalid="true" @enderror>
                @foreach ($typeOptions as $value => $label)
                    <option value="{{ $value }}" @selected($clientType === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('client_type')
                <p class="admin-hint admin-hint--error">{{ $message }}</p>
            @enderror
        </div>

        <div class="admin-field">
            <label class="admin-label" for="month_date">Bulan / Tanggal</label>
            <input id="month_date" class="admin-input" type="text" name="month_date" value="{{ old('month_date', $client?->month_date) }}" placeholder="Januari 2024" aria-describedby="month_date-hint" @error('month_date') aria-invalid="true" @enderror>
            <p class="admin-hint" id="month_date-hint">Contoh: Januari 2024</p>
        </div>
    </div>

    <div class="admin-field">
        <label class="admin-label" for="drive_links">Link Google Drive</label>
        <textarea id="drive_links" class="admin-input admin-textarea" name="drive_links" rows="4" placeholder="https://drive.google.com/drive/folders/...&#10;https://drive.google.com/file/d/..." aria-describedby="drive_links-hint" @error('drive_links') aria-invalid="true" @enderror>{{ $driveLinks }}</textarea>
        <p class="admin-hint" id="drive_links-hint">
            Satu link per baris.
            @if ($client && $client->drive_synced_at)
                Terakhir sync: {{ $client->drive_synced_at->format('d M Y H:i') }} — {{ $client->assets->count() }} aset.
            @elseif ($client)
                Belum pernah sync. Setel folder ke "Anyone with the link".
            @else
                Setel folder/file ke "Anyone with the link". Semua foto &amp; video diambil otomatis saat disimpan.
            @endif
        </p>
    </div>

    @include('components.cover-upload', ['preview' => $client?->cover_url])

    <div class="admin-form__actions">
        @if ($cancelUrl)
            <a href="{{ $cancelUrl }}" class="admin-button admin-button--ghost">Batal</a>
        @endif
        <button type="submit" class="admin-button admin-button--primary">{{ $submitLabel }}</button>
    </div>
</form>
