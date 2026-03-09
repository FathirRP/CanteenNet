@extends('layouts.admin')

@section('title', isset($store) ? 'Edit Toko' : 'Tambah Toko')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="admin-card">
            <div class="card-header-glass d-flex align-items-center gap-2">
                <i class="bi bi-{{ isset($store) ? 'pencil-square' : 'plus-circle' }}" style="color: var(--cn-primary); font-size: 1.1rem;"></i>
                <h5>{{ isset($store) ? 'Edit Toko/Kantin' : 'Tambah Toko/Kantin Baru' }}</h5>
            </div>
            <div class="p-4">
                <form action="{{ isset($store) ? route('admin.stores.update', $store) : route('admin.stores.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($store)) @method('PUT') @endif

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Toko/Kantin <span style="color:var(--cn-primary);">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name" value="{{ old('name', $store->name ?? '') }}" required placeholder="Contoh: Kantin 1 - Bu Sari">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Deskripsi toko (opsional)">{{ old('description', $store->description ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Lokasi</label>
                        <input type="text" class="form-control" id="location" name="location"
                               value="{{ old('location', $store->location ?? '') }}" placeholder="Contoh: Gedung A, Lantai 1, Stand No. 3">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        @if(isset($store) && $store->image)
                            <div class="mb-2">
                                <img src="{{ $store->image_url }}" alt="{{ $store->name }}"
                                     style="width:100px;height:100px;object-fit:cover;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                            </div>
                        @endif
                        <input type="file" class="form-control" name="image" accept="image/*">
                        <small class="text-muted">Atau masukkan URL:</small>
                        <input type="url" class="form-control mt-1" name="image_url" placeholder="https://..." value="{{ old('image_url') }}">
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                   {{ old('is_active', $store->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active" style="font-weight:500;">Aktif</label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> {{ isset($store) ? 'Perbarui' : 'Simpan' }}
                        </button>
                        <a href="{{ route('admin.stores') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
