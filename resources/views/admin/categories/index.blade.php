@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="mb-0" style="color: #888; font-size: 0.88rem; font-weight: 500;">Total: <strong style="color: #1a1a1a;">{{ $categories->count() }}</strong> kategori</p>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </a>
</div>

@if($categories->count() > 0)
{{-- Card Grid View --}}
<div class="row g-3 mb-4">
    @foreach($categories as $cat)
    <div class="col-sm-6 col-lg-4">
        <div class="admin-card p-0 h-100" style="overflow: hidden;">
            {{-- Category Image / Header --}}
            @if($cat->image)
                <div style="height: 140px; overflow: hidden;">
                    <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}"
                         style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            @else
                <div style="height: 140px; background: linear-gradient(135deg, var(--cn-accent) 0%, var(--cn-primary) 100%); display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-tags" style="font-size: 3rem; color: rgba(255,255,255,0.6);"></i>
                </div>
            @endif
            <div class="p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 style="font-weight: 700; color: #1a1a1a; margin-bottom: 0.2rem;">{{ $cat->name }}</h6>
                        <p style="color: #888; font-size: 0.8rem; margin-bottom: 0; line-height: 1.5;">{{ Str::limit($cat->description, 60) ?: 'Tidak ada deskripsi' }}</p>
                    </div>
                    @if($cat->is_active)
                        <span class="badge" style="background: rgba(45,106,79,0.12); color: #2d6a4f;">Aktif</span>
                    @else
                        <span class="badge" style="background: rgba(220,47,2,0.1); color: #dc2f02;">Nonaktif</span>
                    @endif
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3 pt-2" style="border-top: 1px solid rgba(0,0,0,0.05);">
                    <span style="font-size: 0.8rem; font-weight: 600; color: #666;">
                        <i class="bi bi-book me-1" style="color: var(--cn-primary);"></i> {{ $cat->menus_count }} menu
                    </span>
                    <div class="d-flex gap-1">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-outline-primary" style="padding: 4px 10px;">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.categories.delete', $cat) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus kategori ini? Semua menu dalam kategori ini juga akan terhapus.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" style="padding: 4px 10px;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="admin-card p-5 text-center">
    <i class="bi bi-tags" style="font-size: 3rem; color: #ccc;"></i>
    <p class="mt-3" style="color: #888; font-size: 0.9rem;">Belum ada kategori. Mulailah dengan menambahkan kategori pertama.</p>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary mt-2">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </a>
</div>
@endif
@endsection
