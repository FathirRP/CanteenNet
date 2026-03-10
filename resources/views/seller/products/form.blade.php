@extends('layouts.seller')

@section('title', isset($menu) ? 'Edit Produk' : 'Tambah Produk')

@push('styles')
<style>
    .image-upload-zone {
        border: 2px dashed #ddd;
        border-radius: 16px;
        padding: 1.5rem;
        text-align: center;
        transition: all 0.3s;
        cursor: pointer;
        background: #fafafa;
        position: relative;
    }
    .image-upload-zone:hover,
    .image-upload-zone.drag-over {
        border-color: var(--cn-primary);
        background: #EFF6FF;
    }
    .image-upload-zone .zone-icon {
        font-size: 2.5rem;
        color: #ccc;
        margin-bottom: 0.5rem;
        transition: color 0.3s;
    }
    .image-upload-zone:hover .zone-icon,
    .image-upload-zone.drag-over .zone-icon {
        color: var(--cn-primary);
    }
    .image-upload-zone .zone-text {
        font-size: 0.85rem;
        color: #999;
        margin-bottom: 0.3rem;
    }
    .image-upload-zone .zone-hint {
        font-size: 0.75rem;
        color: #bbb;
    }
    .image-preview-box {
        position: relative;
        display: inline-block;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        border: 2px solid #eee;
    }
    .image-preview-box img {
        width: 200px;
        height: 140px;
        object-fit: cover;
        display: block;
    }
    .image-preview-box .preview-remove {
        position: absolute;
        top: 6px;
        right: 6px;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(0,0,0,0.6);
        color: #fff;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.2s;
    }
    .image-preview-box .preview-remove:hover {
        background: #D84315;
        transform: scale(1.1);
    }
    .image-preview-box .preview-source {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(0,0,0,0.55);
        color: #fff;
        font-size: 0.65rem;
        font-weight: 600;
        padding: 3px 8px;
        text-align: center;
    }
    .image-method-tabs {
        display: flex;
        gap: 0;
        margin-bottom: 0.8rem;
        border: 1px solid #eee;
        border-radius: 12px;
        overflow: hidden;
        background: #f8f8f8;
    }
    .image-method-tabs .tab-btn {
        flex: 1;
        padding: 0.5rem 0.8rem;
        font-size: 0.78rem;
        font-weight: 600;
        color: #888;
        background: transparent;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }
    .image-method-tabs .tab-btn.active {
        background: var(--cn-primary);
        color: #fff;
    }
    .image-method-tabs .tab-btn:hover:not(.active) {
        background: #eee;
        color: #555;
    }
    .tab-pane-img { display: none; }
    .tab-pane-img.active { display: block; }
    .url-input-wrap {
        position: relative;
    }
    .url-input-wrap .form-control {
        padding-right: 80px;
    }
    .url-input-wrap .btn-load-url {
        position: absolute;
        right: 4px;
        top: 50%;
        transform: translateY(-50%);
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.35rem 0.8rem;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card" style="padding:0;">
            <div class="card-header-glass">
                <h5><i class="bi bi-{{ isset($menu) ? 'pencil' : 'plus-circle' }} me-2"></i>{{ isset($menu) ? 'Edit Produk' : 'Tambah Produk Baru' }}</h5>
            </div>
            <div style="padding:1.5rem;">
                <form id="productForm" action="{{ isset($menu) ? route('seller.products.update', $menu) : route('seller.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($menu)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $menu->name ?? '') }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $menu->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $menu->description ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $menu->price ?? '') }}" min="0" required>
                        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Image Upload Section --}}
                    <div class="mb-3">
                        <label class="form-label">Gambar Produk</label>

                        {{-- Preview --}}
                        <div id="imagePreviewWrap" class="mb-3" style="{{ (isset($menu) && $menu->image) ? '' : 'display:none;' }}">
                            <div class="image-preview-box">
                                <img id="imagePreview" src="{{ isset($menu) && $menu->image ? $menu->image_url : '' }}" alt="Preview">
                                <button type="button" class="preview-remove" onclick="removeImage()" title="Hapus gambar"><i class="bi bi-x"></i></button>
                                <div class="preview-source" id="previewSourceLabel">{{ isset($menu) && $menu->image ? 'Gambar saat ini' : '' }}</div>
                            </div>
                        </div>

                        {{-- Method Tabs --}}
                        <div class="image-method-tabs">
                            <button type="button" class="tab-btn active" data-tab="upload"><i class="bi bi-cloud-arrow-up"></i> Upload</button>
                            <button type="button" class="tab-btn" data-tab="url"><i class="bi bi-link-45deg"></i> URL</button>
                            <button type="button" class="tab-btn" data-tab="paste"><i class="bi bi-clipboard-check"></i> Paste</button>
                        </div>

                        {{-- Tab: Upload File --}}
                        <div class="tab-pane-img active" id="tab-upload">
                            <div class="image-upload-zone" id="dropZone" onclick="document.getElementById('fileInput').click()">
                                <div class="zone-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                                <div class="zone-text">Klik atau seret gambar ke sini</div>
                                <div class="zone-hint">Format: JPG, PNG, GIF, WebP (Maks 4MB)</div>
                            </div>
                            <input type="file" id="fileInput" name="image" class="d-none" accept="image/jpeg,image/png,image/gif,image/webp">
                        </div>

                        {{-- Tab: URL --}}
                        <div class="tab-pane-img" id="tab-url">
                            <div class="url-input-wrap">
                                <input type="url" id="urlInput" name="image_url" class="form-control" placeholder="Paste URL gambar di sini... (https://...)" value="{{ old('image_url') }}">
                                <button type="button" class="btn btn-primary btn-load-url" onclick="loadFromUrl()">Muat</button>
                            </div>
                            <small class="text-muted mt-1 d-block">Mendukung link langsung ke gambar dan Copy Image Address.</small>
                        </div>

                        {{-- Tab: Paste --}}
                        <div class="tab-pane-img" id="tab-paste">
                            <div class="image-upload-zone" id="pasteZone" tabindex="0">
                                <div class="zone-icon"><i class="bi bi-clipboard-check"></i></div>
                                <div class="zone-text">Klik di sini lalu tekan <kbd>Ctrl+V</kbd></div>
                                <div class="zone-hint">Paste gambar dari clipboard (Copy Image)</div>
                            </div>
                        </div>

                        {{-- Hidden field to store pasted image data --}}
                        <input type="hidden" name="image_paste" id="imagePasteData">
                        <input type="hidden" name="image_source" id="imageSource" value="">

                        @error('image') <div class="text-danger mt-1" style="font-size:0.82rem;">{{ $message }}</div> @enderror
                        @error('image_url') <div class="text-danger mt-1" style="font-size:0.82rem;">{{ $message }}</div> @enderror
                        @error('image_paste') <div class="text-danger mt-1" style="font-size:0.82rem;">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input type="hidden" name="is_available" value="0">
                            <input class="form-check-input" type="checkbox" name="is_available" value="1" {{ old('is_available', $menu->is_available ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" style="font-weight:600;">Tersedia</label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> {{ isset($menu) ? 'Simpan Perubahan' : 'Tambah Produk' }}</button>
                        <a href="{{ route('seller.products') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    const fileInput = document.getElementById('fileInput');
    const urlInput = document.getElementById('urlInput');
    const pasteData = document.getElementById('imagePasteData');
    const imageSource = document.getElementById('imageSource');
    const preview = document.getElementById('imagePreview');
    const previewWrap = document.getElementById('imagePreviewWrap');
    const sourceLabel = document.getElementById('previewSourceLabel');
    const dropZone = document.getElementById('dropZone');
    const pasteZone = document.getElementById('pasteZone');

    // --- Tab switching ---
    document.querySelectorAll('.image-method-tabs .tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.image-method-tabs .tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-pane-img').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('tab-' + this.dataset.tab).classList.add('active');
            if (this.dataset.tab === 'paste') pasteZone.focus();
        });
    });

    // --- Show preview helper ---
    function showPreview(src, label) {
        preview.src = src;
        sourceLabel.textContent = label;
        previewWrap.style.display = '';
    }

    // --- Remove image ---
    window.removeImage = function() {
        preview.src = '';
        previewWrap.style.display = 'none';
        fileInput.value = '';
        urlInput.value = '';
        pasteData.value = '';
        imageSource.value = '';
    };

    // --- Tab 1: File upload / drag-drop ---
    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            if (file.size > 4 * 1024 * 1024) {
                alert('Ukuran file maks 4MB');
                this.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = e => {
                showPreview(e.target.result, 'Upload file: ' + file.name);
                imageSource.value = 'file';
                urlInput.value = '';
                pasteData.value = '';
            };
            reader.readAsDataURL(file);
        }
    });

    // Drag & drop
    ['dragenter', 'dragover'].forEach(evt => {
        dropZone.addEventListener(evt, e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
    });
    ['dragleave', 'drop'].forEach(evt => {
        dropZone.addEventListener(evt, e => { e.preventDefault(); dropZone.classList.remove('drag-over'); });
    });
    dropZone.addEventListener('drop', e => {
        const files = e.dataTransfer.files;
        if (files.length > 0 && files[0].type.startsWith('image/')) {
            fileInput.files = e.dataTransfer.files;
            fileInput.dispatchEvent(new Event('change'));
        }
    });

    // --- Tab 2: URL ---
    window.loadFromUrl = function() {
        const url = urlInput.value.trim();
        if (!url) return;
        showPreview(url, 'URL: ' + (url.length > 50 ? url.substring(0, 50) + '...' : url));
        imageSource.value = 'url';
        fileInput.value = '';
        pasteData.value = '';
    };

    // Auto-load when pasting URL
    urlInput.addEventListener('paste', function() {
        setTimeout(() => {
            const val = this.value.trim();
            if (val && (val.startsWith('http://') || val.startsWith('https://'))) {
                loadFromUrl();
            }
        }, 100);
    });

    // Also load on Enter key
    urlInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') { e.preventDefault(); loadFromUrl(); }
    });

    // --- Tab 3: Paste from clipboard (Ctrl+V) ---
    function handlePaste(e) {
        const items = (e.clipboardData || e.originalEvent.clipboardData).items;

        // Check for image blob first (Copy Image)
        for (let i = 0; i < items.length; i++) {
            if (items[i].type.startsWith('image/')) {
                e.preventDefault();
                const blob = items[i].getAsFile();
                const reader = new FileReader();
                reader.onload = ev => {
                    pasteData.value = ev.target.result;
                    showPreview(ev.target.result, 'Paste: gambar dari clipboard');
                    imageSource.value = 'paste';
                    fileInput.value = '';
                    urlInput.value = '';
                };
                reader.readAsDataURL(blob);
                return;
            }
        }

        // Check for text (Copy Image Address → URL)
        for (let i = 0; i < items.length; i++) {
            if (items[i].type === 'text/plain') {
                items[i].getAsString(text => {
                    text = text.trim();
                    if (text.match(/^https?:\/\/.+\.(jpe?g|png|gif|webp|bmp|svg)/i) || text.match(/^https?:\/\/images\./i)) {
                        urlInput.value = text;
                        showPreview(text, 'URL: ' + (text.length > 50 ? text.substring(0, 50) + '...' : text));
                        imageSource.value = 'url';
                        fileInput.value = '';
                        pasteData.value = '';
                        // Switch to URL tab to show context
                        document.querySelectorAll('.image-method-tabs .tab-btn').forEach(b => b.classList.remove('active'));
                        document.querySelectorAll('.tab-pane-img').forEach(p => p.classList.remove('active'));
                        document.querySelector('[data-tab="url"]').classList.add('active');
                        document.getElementById('tab-url').classList.add('active');
                    }
                });
                return;
            }
        }
    }

    pasteZone.addEventListener('paste', handlePaste);
    // Also allow paste anywhere on the form when paste tab is active
    document.addEventListener('paste', function(e) {
        const pasteTabActive = document.querySelector('[data-tab="paste"]').classList.contains('active');
        if (pasteTabActive && e.target !== urlInput) {
            handlePaste(e);
        }
    });
})();
</script>
@endpush
