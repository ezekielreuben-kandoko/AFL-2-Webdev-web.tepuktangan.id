<div style="margin-bottom:24px;">
    <label for="cover-input" style="display:block;margin-bottom:8px;font-size:14px;color:#2b2a26;">Cover Foto (opsional)</label>

    <style>
        #cover-drop { display:block; border:2px dashed #d4cfc7; border-radius:12px; background:#faf9f6; padding:36px 24px; text-align:center; cursor:pointer; transition:border-color .2s ease,background .2s ease; }
        #cover-drop.is-drag { border-color:#263317; background:#f1f0e9; }
    </style>

    <label id="cover-drop">
        <input type="file" name="cover_image" accept="image/*" id="cover-input" style="display:none;">

        <div style="display:flex;flex-direction:column;align-items:center;gap:14px;">
            <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#8a8274" stroke-width="1.4"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
            </svg>

            <div style="font-size:16px;color:#2b2a26;line-height:1.4;">
                <strong style="font-weight:700;">Pilih file</strong> atau seret ke sini
            </div>

            <div id="cover-name" style="font-size:13px;color:#8a8274;">Belum ada file dipilih</div>

            <p style="margin:0;max-width:440px;font-size:13px;color:#8a8274;line-height:1.5;">
                JPG/PNG/WebP. Gambar besar otomatis dikompres. Kalau dikosongkan, cover otomatis memakai foto pertama dari folder Google Drive.
            </p>
        </div>
    </label>

    <img id="cover-preview" @if (! empty($preview)) src="{{ $preview }}" @endif alt="Cover" referrerpolicy="no-referrer"
         style="max-width:200px;border-radius:8px;margin:16px auto 0;display:{{ ! empty($preview) ? 'block' : 'none' }};">
</div>

<script>
    (function () {
        var drop = document.getElementById('cover-drop');
        var input = document.getElementById('cover-input');
        var nameEl = document.getElementById('cover-name');
        var preview = document.getElementById('cover-preview');
        if (!drop || !input || !nameEl) return;

        function compress(file) {
            if (!file.type || file.type.indexOf('image/') !== 0 || file.type === 'image/gif') {
                return Promise.resolve(file);
            }

            return new Promise(function (resolve) {
                var img = new Image();

                img.onload = function () {
                    URL.revokeObjectURL(img.src);
                    var scale = Math.min(1, 1600 / Math.max(img.width, img.height));
                    if (scale === 1 && file.size <= 1.8 * 1024 * 1024) return resolve(file);

                    var canvas = document.createElement('canvas');
                    canvas.width = Math.round(img.width * scale);
                    canvas.height = Math.round(img.height * scale);
                    var ctx = canvas.getContext('2d');
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

                    canvas.toBlob(function (blob) {
                        if (!blob) return resolve(file);
                        var out = new File([blob], file.name.replace(/\.[^.]+$/, '') + '.jpg', { type: 'image/jpeg' });
                        resolve(out.size < file.size ? out : file);
                    }, 'image/jpeg', 0.85);
                };

                img.onerror = function () {
                    URL.revokeObjectURL(img.src);
                    resolve(file);
                };

                img.src = URL.createObjectURL(file);
            });
        }

        function handle(file) {
            if (!file) return;

            compress(file).then(function (f) {
                try {
                    var dt = new DataTransfer();
                    dt.items.add(f);
                    input.files = dt.files;
                } catch (e) {}

                nameEl.textContent = f.name;
                nameEl.style.color = '#263317';
                nameEl.style.fontWeight = '600';

                if (preview) {
                    if (preview.src.indexOf('blob:') === 0) URL.revokeObjectURL(preview.src);
                    preview.src = URL.createObjectURL(f);
                    preview.style.display = 'block';
                }
            });
        }

        input.addEventListener('change', function () {
            handle(input.files[0]);
        });

        ['dragenter', 'dragover'].forEach(function (ev) {
            drop.addEventListener(ev, function (e) {
                e.preventDefault();
                drop.classList.add('is-drag');
            });
        });

        ['dragleave', 'dragend'].forEach(function (ev) {
            drop.addEventListener(ev, function (e) {
                e.preventDefault();
                drop.classList.remove('is-drag');
            });
        });

        drop.addEventListener('drop', function (e) {
            e.preventDefault();
            drop.classList.remove('is-drag');
            handle(e.dataTransfer.files[0]);
        });
    })();
</script>
