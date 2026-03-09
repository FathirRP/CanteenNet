@extends('layouts.admin')

@section('title', 'Kelola Penjual')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="mb-0" style="color: #888; font-size: 0.88rem; font-weight: 500;">Total: <strong style="color: #1a1a1a;">{{ $sellers->count() }}</strong> penjual</p>
    <a href="{{ route('admin.sellers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Penjual
    </a>
</div>

<div class="table-glass">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Toko/Kantin</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sellers as $i => $seller)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $seller->name }}</strong></td>
                    <td>{{ $seller->email }}</td>
                    <td>{{ $seller->phone ?? '-' }}</td>
                    <td>
                        @if($seller->store)
                            <span class="badge" style="background:rgba(21,101,192,0.1);color:#1565C0;">
                                <i class="bi bi-shop me-1"></i>{{ $seller->store->name }}
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            <a href="{{ route('admin.sellers.edit', $seller) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.sellers.delete', $seller) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus penjual ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada penjual. <a href="{{ route('admin.sellers.create') }}">Tambah sekarang</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
