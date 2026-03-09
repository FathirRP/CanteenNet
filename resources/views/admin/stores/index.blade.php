@extends('layouts.admin')

@section('title', 'Kelola Toko/Kantin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="mb-0" style="color: #888; font-size: 0.88rem; font-weight: 500;">Total: <strong style="color: #1a1a1a;">{{ $stores->count() }}</strong> toko/kantin</p>
    <a href="{{ route('admin.stores.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Toko
    </a>
</div>

<div class="row g-3">
    @forelse($stores as $store)
    <div class="col-md-6 col-lg-4">
        <div class="admin-card h-100" style="padding:0;overflow:hidden;">
            <div style="position:relative;height:160px;overflow:hidden;">
                @if($store->image)
                    <img src="{{ $store->image_url }}" style="width:100%;height:100%;object-fit:cover;">
                @else
                    <div style="width:100%;height:100%;background:linear-gradient(135deg,#1a2332,#2d3e50);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.3);font-size:3rem;">
                        <i class="bi bi-shop"></i>
                    </div>
                @endif
                <div style="position:absolute;top:12px;right:12px;">
                    <span class="badge bg-{{ $store->is_active ? 'success' : 'danger' }}">{{ $store->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </div>
            </div>
            <div style="padding:1.2rem;">
                <h6 style="font-weight:800;color:#1a1a1a;margin-bottom:0.3rem;">{{ $store->name }}</h6>
                @if($store->location)
                    <p style="font-size:0.82rem;color:#888;margin-bottom:0.5rem;"><i class="bi bi-geo-alt me-1"></i>{{ $store->location }}</p>
                @endif
                <div class="d-flex gap-3 mb-3" style="font-size:0.82rem;">
                    <span><i class="bi bi-box-seam me-1" style="color:var(--cn-primary);"></i><strong>{{ $store->menus_count }}</strong> menu</span>
                    <span><i class="bi bi-people me-1" style="color:var(--cn-primary);"></i><strong>{{ $store->sellers_count }}</strong> penjual</span>
                </div>
                <div class="d-flex gap-1">
                    <a href="{{ route('admin.stores.show', $store) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('admin.stores.finance', $store) }}" class="btn btn-sm btn-outline-warning" title="Keuangan"><i class="bi bi-wallet2"></i></a>
                    <a href="{{ route('admin.stores.edit', $store) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('admin.stores.delete', $store) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus toko ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">
        <i class="bi bi-shop" style="font-size:3rem;opacity:0.3;"></i>
        <p class="mt-2">Belum ada toko/kantin. <a href="{{ route('admin.stores.create') }}">Tambah sekarang</a></p>
    </div>
    @endforelse
</div>
@endsection
