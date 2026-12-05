@php
    $clientType = old('client_type', $client?->client_type);
    $driveLinks = old('drive_links', $client?->driveSources->pluck('url')->implode("\n"));
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($method)
        @method($method)
    @endif

    <div style="margin-bottom:24px;">
        <label style="display:block;margin-bottom:6px;font-size:14px;color:#2b2a26;">Nama Klien</label>
        <input type="text" name="client_name" value="{{ old('client_name', $client?->client_name) }}" required style="width:100%;padding:12px;border:1px solid #d4cfc7;border-radius:6px;font-family:inherit;font-size:16px;">
    </div>

    <div style="margin-bottom:24px;">
        <label style="display:block;margin-bottom:6px;font-size:14px;color:#2b2a26;">Tipe Klien</label>
        <select name="client_type" required style="width:100%;padding:12px;border:1px solid #d4cfc7;border-radius:6px;font-family:inherit;font-size:16px;">
            <option value="gallery" {{ $clientType === 'gallery' ? 'selected' : '' }}>Gallery (Fotografi)</option>
            <option value="photobooth" {{ $clientType === 'photobooth' ? 'selected' : '' }}>Photobooth</option>
            <option value="lumenara" {{ $clientType === 'lumenara' ? 'selected' : '' }}>Lumenara</option>
            <option value="livestream" {{ $clientType === 'livestream' ? 'selected' : '' }}>Livestreaming</option>
        </select>
    </div>

    <div style="margin-bottom:24px;">
        <label style="display:block;margin-bottom:6px;font-size:14px;color:#2b2a26;">Bulan / Tanggal{{ $client ? '' : ' (contoh: Januari 2024)' }}</label>
        <input type="text" name="month_date" value="{{ old('month_date', $client?->month_date) }}" placeholder="Januari 2024" style="width:100%;padding:12px;border:1px solid #d4cfc7;border-radius:6px;font-family:inherit;font-size:16px;">
    </div>

    <div style="margin-bottom:24px;">
        <label style="display:block;margin-bottom:6px;font-size:14px;color:#2b2a26;">Link Google Drive (satu link per baris)</label>
        <textarea name="drive_links" rows="4" placeholder="https://drive.google.com/drive/folders/...&#10;https://drive.google.com/file/d/..." style="width:100%;padding:12px;border:1px solid #d4cfc7;border-radius:6px;font-family:inherit;font-size:15px;resize:vertical;">{{ $driveLinks }}</textarea>
        <p style="margin:6px 0 0;font-size:13px;color:#8a8274;">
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

    @if ($cancelUrl)
        <div style="display:flex;gap:12px;">
            <button type="submit" style="background:#263317;color:#fff;border:none;padding:14px 24px;border-radius:6px;font-family:'Bodoni Moda',Georgia,serif;font-size:18px;cursor:pointer;flex:1;">{{ $submitLabel }}</button>
            <a href="{{ $cancelUrl }}" style="background:transparent;color:#263317;border:1px solid #263317;padding:14px 24px;border-radius:6px;font-family:'Bodoni Moda',Georgia,serif;font-size:18px;cursor:pointer;text-decoration:none;text-align:center;flex:1;">Batal</a>
        </div>
    @else
        <button type="submit" style="background:#263317;color:#fff;border:none;padding:14px 24px;border-radius:6px;font-family:'Bodoni Moda',Georgia,serif;font-size:18px;cursor:pointer;width:100%;">{{ $submitLabel }}</button>
    @endif
</form>
