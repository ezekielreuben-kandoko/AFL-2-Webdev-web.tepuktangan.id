<div class="admin-field">
    <span class="admin-label" id="cover-label">Cover Foto <span class="admin-label__optional">(opsional)</span></span>

    <label id="cover-drop" class="admin-dropzone" aria-labelledby="cover-label">
        <input type="file" name="cover_image" accept="image/*" id="cover-input" class="visually-hidden" aria-describedby="cover-hint">

        <x-admin-icon name="upload" :size="32" class="admin-dropzone__icon" />
        <span class="admin-dropzone__title"><strong>Pilih file</strong> atau seret ke sini</span>
        <span id="cover-name" class="admin-dropzone__file">Belum ada file dipilih</span>
        <span id="cover-hint" class="admin-dropzone__hint">
            JPG/PNG/WebP. Gambar besar otomatis dikompres. Kalau dikosongkan, cover otomatis memakai foto pertama dari folder Google Drive.
        </span>
    </label>

    <img id="cover-preview" class="admin-dropzone__preview" @if (! empty($preview)) src="{{ $preview }}" @else hidden @endif alt="Pratinjau cover" referrerpolicy="no-referrer">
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

        async function handle(file) {
            if (!file) return;

            var f = await compress(file);

            try {
                var dt = new DataTransfer();
                dt.items.add(f);
                input.files = dt.files;
            } catch (e) {}

            nameEl.textContent = f.name;
            nameEl.classList.add('is-selected');

            if (preview) {
                if (preview.src.indexOf('blob:') === 0) URL.revokeObjectURL(preview.src);
                preview.src = URL.createObjectURL(f);
                preview.hidden = false;
            }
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
