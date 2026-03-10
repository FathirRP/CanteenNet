@extends('layouts.admin')

@section('title', isset($user) ? 'Edit Pembeli' : 'Tambah Pembeli')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="admin-card">
            <div class="card-header-glass d-flex align-items-center gap-2">
                <i class="bi bi-{{ isset($user) ? 'pencil-square' : 'person-plus' }}" style="color: var(--cn-primary); font-size: 1.1rem;"></i>
                <h5>{{ isset($user) ? 'Edit Pembeli' : 'Tambah Pembeli Baru' }}</h5>
            </div>
            <div class="p-4">
                <form action="{{ isset($user) ? route('admin.buyers.update', $user) : route('admin.buyers.store') }}"
                      method="POST">
                    @csrf
                    @if(isset($user)) @method('PUT') @endif

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama <span style="color:var(--cn-primary);">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               name="name" value="{{ old('name', $user->name ?? '') }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span style="color:var(--cn-primary);">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email', $user->email ?? '') }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Telepon</label>
                            <input type="text" class="form-control" name="phone" value="{{ old('phone', $user->phone ?? '') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }} <span style="color:var(--cn-primary);">{{ isset($user) ? '' : '*' }}</span></label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                               name="password" {{ isset($user) ? '' : 'required' }} minlength="6">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea class="form-control @error('address') is-invalid @enderror"
                                  name="address" rows="3">{{ old('address', $user->address ?? '') }}</textarea>
                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> {{ isset($user) ? 'Perbarui' : 'Simpan' }}
                        </button>
                        <a href="{{ route('admin.buyers') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
