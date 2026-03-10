@extends('layouts.admin')

@section('title', 'Kelola Pembeli')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="mb-0" style="color: #888; font-size: 0.88rem; font-weight: 500;">Total: <strong style="color: #1a1a1a;">{{ $buyers->count() }}</strong> pembeli</p>
    <a href="{{ route('admin.buyers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pembeli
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
                    <th>Alamat</th>
                    <th>Saldo</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($buyers as $i => $buyer)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $buyer->name }}</strong></td>
                    <td>{{ $buyer->email }}</td>
                    <td>{{ $buyer->phone ?? '-' }}</td>
                    <td>{{ $buyer->address ?? '-' }}</td>
                    <td>
                        <span style="font-weight:600;color:#059669;">Rp {{ number_format($buyer->balance ?? 0, 0, ',', '.') }}</span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            <a href="{{ route('admin.buyers.edit', $buyer) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.buyers.delete', $buyer) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus pembeli ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada pembeli. <a href="{{ route('admin.buyers.create') }}">Tambah sekarang</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
