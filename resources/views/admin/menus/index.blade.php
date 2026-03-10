@extends('layouts.admin')

@section('title', 'Kelola Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="mb-0" style="color: #888; font-size: 0.88rem; font-weight: 500;">Total: <strong style="color: #1a1a1a;">{{ $menus->count() }}</strong> menu</p>
    <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Menu
    </a>
</div>

{{-- Live Search --}}
<div class="mb-3">
    <div style="position:relative;max-width:400px;">
        <i class="bi bi-search" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#aaa;font-size:0.9rem;"></i>
        <input type="text" id="menuSearch" class="form-control" placeholder="Cari menu..." autocomplete="off"
               style="padding-left:2.4rem;border-radius:12px;border:1.5px solid var(--cn-blue-border);background:#f8fafc;font-size:0.88rem;">
    </div>
</div>

<div class="table-glass">
    <div class="table-responsive">
        <table class="table" id="menuTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Menu</th>
                    <th>Kategori</th>
                    <th>Kantin</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $i => $menu)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($menu->image)
                                    <img src="{{ $menu->image_url }}" style="width:45px;height:45px;object-fit:cover;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                                @else
                                    <div style="width:45px;height:45px;border-radius:10px;background:linear-gradient(135deg,#60A5FA,#1A56DB);color:white;display:flex;align-items:center;justify-content:center;">
                                        <i class="bi bi-cup-hot"></i>
                                    </div>
                                @endif
                                <div>
                                    <span style="font-weight:700;color:#1a1a1a;">{{ $menu->name }}</span>
                                    <br><small style="color:#999;font-size:0.78rem;">{{ Str::limit($menu->description, 40) }}</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge" style="background:rgba(232,93,4,0.1);color:var(--cn-primary);">{{ $menu->category->name }}</span></td>
                        <td>
                            @if($menu->store)
                                <span class="badge" style="background:rgba(21,101,192,0.1);color:#1565C0;">
                                    <i class="bi bi-shop me-1"></i>{{ $menu->store->name }}
                                </span>
                            @else
                                <span class="text-muted" style="font-size:0.8rem;">-</span>
                            @endif
                        </td>
                        <td class="text-end" style="font-weight:700;color:#1a1a1a;">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($menu->is_available)
                                <span class="badge" style="background:rgba(45,106,79,0.12);color:#2d6a4f;">Tersedia</span>
                            @else
                                <span class="badge" style="background:rgba(220,47,2,0.1);color:#dc2f02;">Habis</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-outline-primary" style="padding:4px 10px;">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.menus.delete', $menu) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus menu ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" style="padding:4px 10px;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4" style="color:#aaa;">Belum ada menu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('menuSearch').addEventListener('input', function() {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('#menuTable tbody tr').forEach(function(row) {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
});
</script>
@endpush
@endsection
