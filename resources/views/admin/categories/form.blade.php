@extends('layouts.admin')

@section('title', isset($category) ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="admin-card">
            <div class="card-header-glass d-flex align-items-center gap-2">
                <i class="bi bi-{{ isset($category) ? 'pencil-square' : 'plus-circle' }}" style="color: var(--cn-primary); font-size: 1.1rem;"></i>
                <h5>{{ isset($category) ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h5>
            </div>
            <div class="p-4">
                <form action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($category))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Kategori <span style="color: var(--cn-primary);">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name" value="{{ old('name', $category->name ?? '') }}" required
                               placeholder="Nama kategori">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description" name="description" rows="3"
                                  placeholder="Deskripsi singkat kategori (opsional)" style="resize: none;">{{ old('description', $category->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        @if(isset($category) && $category->image)
                            <div class="mb-2">
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}"
                                     style="width:100px;height:100px;object-fit:cover;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                            </div>
                        @endif

                        {{-- Toggle Tabs --}}
                        <div class="d-flex gap-1 mb-2">
                            <button type="button" class="btn btn-sm img-tab active" id="tabFile" onclick="switchTab('file')" style="border-radius:10px;font-size:0.8rem;font-weight:600;">
                                <i class="bi bi-upload me-1"></i> Upload File
                            </button>
                            <button type="button" class="btn btn-sm img-tab" id="tabUrl" onclick="switchTab('url')" style="border-radius:10px;font-size:0.8rem;font-weight:600;">
                                <i class="bi bi-link-45deg me-1"></i> Link URL
                            </button>
                        </div>

                        {{-- File Upload --}}
                        <div id="inputFile">
                            <input type="file" class="form-control @error('image') is-invalid @enderror"
                                   id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- URL / Paste Input --}}
                        <div id="inputUrl" style="display:none;">
                            <div class="paste-zone" id="pasteZone" tabindex="0">
                                <i class="bi bi-clipboard-plus" style="font-size:2rem;color:#1A56DB;margin-bottom:0.5rem;"></i>
                                <div style="font-weight:700;font-size:0.88rem;color:#444;">Klik di sini lalu Ctrl+V</div>
                                <small style="color:#999;font-size:0.75rem;">Paste gambar (Copy Image) atau link gambar (Copy Image Address)</small>
                                <div id="pasteStatus" style="display:none;margin-top:0.5rem;"></div>
                            </div>
                            <div class="input-group mt-2">
                                <span class="input-group-text" style="background:#EFF6FF;border-color:#DBEAFE;color:#1A56DB;border-radius:12px 0 0 12px;">
                                    <i class="bi bi-link-45deg"></i>
                                </span>
                                <input type="url" class="form-control @error('image_url') is-invalid @enderror"
                                       id="imageUrlInput" name="image_url" value="{{ old('image_url') }}"
                                       placeholder="Atau ketik/paste URL gambar di sini..."
                                       style="border-radius:0 12px 12px 0;">
                            </div>
                            @error('image_url')
                                <div class="text-danger mt-1" style="font-size:0.82rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Preview --}}
                        <div id="imagePreview" class="mt-2" style="display:none;">
                            <img id="previewImg" src="" alt="Preview" style="max-width:200px;max-height:150px;object-fit:cover;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                   {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active" style="font-weight: 500; font-size: 0.88rem; color: #555;">Aktif</label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> {{ isset($category) ? 'Perbarui' : 'Simpan' }}
                        </button>
                        <a href="{{ route('admin.categories') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .img-tab { background:#f0f0f0; border:1px solid #ddd; color:#777; }
    .img-tab:hover { background:#EFF6FF; border-color:#DBEAFE; color:#1A56DB; }
    .img-tab.active { background:#1A56DB; border-color:#1A56DB; color:#fff; }
    .paste-zone {
        border:2px dashed #ddd; border-radius:16px; padding:1.5rem 1rem;
        text-align:center; cursor:pointer; transition:all 0.3s; background:#fafafa; outline:none;
    }
    .paste-zone:hover, .paste-zone:focus { border-color:#93C5FD; background:#EFF6FF; }
    .paste-zone:focus { box-shadow:0 0 0 3px rgba(26,86,219,0.15); border-color:#1A56DB; }
    .paste-zone.uploading { opacity:0.6; pointer-events:none; }
    @keyframes spin { to { transform:rotate(360deg); } }
    .spin { display:inline-block; animation:spin 1s linear infinite; }
</style>
@endpush

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const urlInput = document.getElementById('imageUrlInput');
    const pasteZone = document.getElementById('pasteZone');
    const pasteStatus = document.getElementById('pasteStatus');
    const previewImg = document.getElementById('previewImg');
    const imagePreview = document.getElementById('imagePreview');

    function switchTab(tab) {
        document.getElementById('inputFile').style.display = tab === 'file' ? '' : 'none';
        document.getElementById('inputUrl').style.display = tab === 'url' ? '' : 'none';
        document.getElementById('tabFile').classList.toggle('active', tab === 'file');
        document.getElementById('tabUrl').classList.toggle('active', tab === 'url');
        if (tab === 'file') { urlInput.value = ''; }
        else { document.getElementById('image').value = ''; setTimeout(() => pasteZone.focus(), 100); }
        imagePreview.style.display = 'none';
        pasteStatus.style.display = 'none';
    }

    function showStatus(msg, type) {
        pasteStatus.style.display = '';
        pasteStatus.innerHTML = `<span style="font-size:0.78rem;font-weight:600;color:${type === 'success' ? '#2E7D32' : type === 'error' ? '#D84315' : '#1A56DB'};">${msg}</span>`;
    }

    function showPreview(src) { previewImg.src = src; imagePreview.style.display = ''; }

    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) { const r = new FileReader(); r.onload = ev => showPreview(ev.target.result); r.readAsDataURL(file); }
    });

    let urlTimeout;
    urlInput.addEventListener('input', function() {
        clearTimeout(urlTimeout);
        const url = this.value.trim();
        if (url) { urlTimeout = setTimeout(() => { const img = new Image(); img.onload = () => showPreview(url); img.onerror = () => { imagePreview.style.display = 'none'; }; img.src = url; }, 500); }
        else { imagePreview.style.display = 'none'; }
    });

    function handlePaste(e) {
        const items = (e.clipboardData || e.originalEvent.clipboardData).items;
        for (const item of items) {
            if (item.type.indexOf('image') !== -1) {
                e.preventDefault();
                uploadPastedImage(item.getAsFile());
                return;
            }
        }
        const text = e.clipboardData.getData('text/plain').trim();
        if (text && (text.startsWith('http://') || text.startsWith('https://'))) {
            e.preventDefault();
            urlInput.value = text;
            showStatus('<i class="bi bi-check-circle"></i> Link gambar berhasil di-paste', 'success');
            const img = new Image();
            img.onload = () => showPreview(text);
            img.onerror = () => showStatus('<i class="bi bi-exclamation-triangle"></i> URL tidak mengandung gambar yang valid', 'error');
            img.src = text;
        }
    }

    pasteZone.addEventListener('paste', handlePaste);
    urlInput.addEventListener('paste', function(e) {
        const items = (e.clipboardData || e.originalEvent.clipboardData).items;
        for (const item of items) {
            if (item.type.indexOf('image') !== -1) { e.preventDefault(); uploadPastedImage(item.getAsFile()); return; }
        }
    });

    function uploadPastedImage(blob) {
        showStatus('<i class="bi bi-arrow-repeat spin"></i> Mengupload gambar...', 'loading');
        pasteZone.classList.add('uploading');
        const fd = new FormData();
        fd.append('image', blob, 'pasted-image.png');
        fetch('{{ route("admin.categories.uploadImage") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: fd,
        })
        .then(r => r.json())
        .then(data => {
            pasteZone.classList.remove('uploading');
            if (data.success) { urlInput.value = data.url; showStatus('<i class="bi bi-check-circle"></i> Gambar berhasil di-upload!', 'success'); showPreview(data.url); }
            else { showStatus('<i class="bi bi-exclamation-triangle"></i> ' + (data.message || 'Gagal upload'), 'error'); }
        })
        .catch(() => { pasteZone.classList.remove('uploading'); showStatus('<i class="bi bi-exclamation-triangle"></i> Terjadi kesalahan saat upload', 'error'); });
    }

    document.addEventListener('paste', function(e) {
        if (document.getElementById('inputUrl').style.display !== 'none' && document.activeElement !== urlInput) { handlePaste(e); }
    });

    @if(old('image_url')) switchTab('url'); @endif
</script>
@endpush
