@extends('layouts.seller')

@section('title', 'Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 style="font-weight:800;color:#1a1a1a;margin:0;">Kelola Produk</h5>
        <p class="text-muted mb-0" style="font-size:0.85rem;">{{ $store->name }} — {{ $menus->count() }} produk</p>
    </div>
    <a href="{{ route('seller.products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk
    </a>
</div>

{{-- Live Search --}}
<div class="mb-3">
    <div style="position:relative;max-width:400px;">
        <i class="bi bi-search" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#aaa;font-size:0.9rem;"></i>
        <input type="text" id="productSearch" class="form-control" placeholder="Cari produk..." autocomplete="off"
               style="padding-left:2.4rem;border-radius:12px;border:1.5px solid #DBEAFE;background:#f8fafc;font-size:0.88rem;">
    </div>
</div>

<div class="table-glass">
    <div class="table-responsive">
        <table class="table" id="productTable">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $menu)
                <tr>
                    <td>
                        @if($menu->image)
                            <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" style="width:50px;height:50px;object-fit:cover;border-radius:10px;">
                        @else
                            <div style="width:50px;height:50px;background:linear-gradient(135deg,#60A5FA,#1A56DB);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;">
                                <i class="bi bi-cup-hot"></i>
                            </div>
                        @endif
                    </td>
                    <td><strong>{{ $menu->name }}</strong></td>
                    <td><span class="badge" style="background:rgba(26,86,219,0.1);color:#1A56DB;">{{ $menu->category->name ?? '-' }}</span></td>
                    <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                    <td>
                        @if($menu->is_available)
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-danger">Tidak Tersedia</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('seller.products.edit', $menu) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('seller.products.delete', $menu) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada produk. <a href="{{ route('seller.products.create') }}">Tambah sekarang</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('productSearch').addEventListener('input', function() {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('#productTable tbody tr').forEach(function(row) {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
});
</script>
@endpush
@endsection
