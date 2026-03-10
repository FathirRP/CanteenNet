@extends('layouts.admin')

@section('title', 'Detail Toko: ' . $store->name)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.stores') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
</div>

<div class="row g-4">
    {{-- Store Info --}}
    <div class="col-lg-4">
        <div class="admin-card text-center" style="padding:2rem;">
            @if($store->image)
                <img src="{{ $store->image_url }}" alt="{{ $store->name }}" style="width:140px;height:140px;object-fit:cover;border-radius:20px;margin-bottom:1rem;">
            @else
                <div style="width:140px;height:140px;background:linear-gradient(135deg,#60A5FA,#1A56DB);border-radius:20px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:3rem;margin:0 auto 1rem;">
                    <i class="bi bi-shop"></i>
                </div>
            @endif
            <h5 style="font-weight:800;color:#1a1a1a;">{{ $store->name }}</h5>
            @if($store->location)
                <p class="text-muted" style="font-size:0.88rem;"><i class="bi bi-geo-alt me-1"></i>{{ $store->location }}</p>
            @endif
            @if($store->description)
                <p style="font-size:0.85rem;color:#666;">{{ $store->description }}</p>
            @endif
            <span class="badge bg-{{ $store->is_active ? 'success' : 'danger' }}">{{ $store->is_active ? 'Aktif' : 'Nonaktif' }}</span>
            <div class="mt-3 d-flex gap-2 justify-content-center">
                <a href="{{ route('admin.stores.edit', $store) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i> Edit</a>
                <a href="{{ route('admin.stores.finance', $store) }}" class="btn btn-sm btn-warning"><i class="bi bi-wallet2 me-1"></i> Keuangan</a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        {{-- Sellers --}}
        <div class="table-glass mb-4">
            <div style="background:var(--cn-yellow-bg);border-bottom:1px solid var(--cn-yellow-light);padding:1rem 1.5rem;display:flex;justify-content:space-between;align-items:center;">
                <h5 style="font-weight:700;font-size:0.95rem;color:#1a1a1a;margin:0;"><i class="bi bi-people me-2"></i>Penjual ({{ $store->sellers->count() }})</h5>
                <a href="{{ route('admin.sellers.create') }}" class="btn btn-sm btn-primary" style="border-radius:50px;font-size:0.78rem;">+ Tambah</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr><th>Nama</th><th>Email</th><th>Telepon</th></tr>
                    </thead>
                    <tbody>
                        @forelse($store->sellers as $seller)
                        <tr>
                            <td><strong>{{ $seller->name }}</strong></td>
                            <td>{{ $seller->email }}</td>
                            <td>{{ $seller->phone ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">Belum ada penjual.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Menus --}}
        <div class="table-glass">
            <div style="background:var(--cn-yellow-bg);border-bottom:1px solid var(--cn-yellow-light);padding:1rem 1.5rem;">
                <h5 style="font-weight:700;font-size:0.95rem;color:#1a1a1a;margin:0;"><i class="bi bi-book me-2"></i>Menu Produk ({{ $store->menus->count() }})</h5>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($store->menus as $menu)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($menu->image)
                                        <img src="{{ $menu->image_url }}" style="width:38px;height:38px;object-fit:cover;border-radius:8px;">
                                    @endif
                                    <strong>{{ $menu->name }}</strong>
                                </div>
                            </td>
                            <td><span class="badge" style="background:rgba(232,93,4,0.1);color:var(--cn-primary);">{{ $menu->category->name ?? '-' }}</span></td>
                            <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                            <td><span class="badge bg-{{ $menu->is_available ? 'success' : 'danger' }}">{{ $menu->is_available ? 'Tersedia' : 'Habis' }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada menu.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
