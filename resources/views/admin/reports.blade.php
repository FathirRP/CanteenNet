@extends('layouts.admin')

@section('title', 'Laporan Penjualan')

@section('content')
{{-- Date Filter --}}
<div class="admin-card p-4 mb-4">
    <form action="{{ route('admin.reports') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label for="start_date" class="form-label">Dari Tanggal</label>
            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
        </div>
        <div class="col-md-4">
            <label for="end_date" class="form-label">Sampai Tanggal</label>
            <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-funnel me-1"></i> Filter
            </button>
        </div>
    </form>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-card p-3" style="border-color: #2d6a4f;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div style="color:#888;font-size:0.82rem;font-weight:500;">Total Pendapatan</div>
                    <div style="font-size:1.6rem;font-weight:800;color:#1a1a1a;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                </div>
                <i class="bi bi-cash-stack stat-icon" style="color: #2d6a4f;"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div style="color:#888;font-size:0.82rem;font-weight:500;">Total Pesanan (Lunas)</div>
                    <div style="font-size:1.6rem;font-weight:800;color:#1a1a1a;">{{ number_format($totalOrders) }}</div>
                </div>
                <i class="bi bi-receipt stat-icon"></i>
            </div>
        </div>
    </div>
</div>

{{-- Top Selling Items --}}
<div class="table-glass">
    <div class="card-header-glass d-flex align-items-center gap-2">
        <i class="bi bi-trophy" style="color:var(--cn-accent);font-size:1.1rem;"></i>
        <h5>Menu Terlaris</h5>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Menu</th>
                    <th class="text-center">Total Terjual</th>
                    <th class="text-end">Total Penjualan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topMenus as $i => $item)
                    <tr>
                        <td>
                            @if($i < 3)
                                <span class="badge" style="background:linear-gradient(135deg,var(--cn-accent),var(--cn-primary));color:#fff;">{{ $i + 1 }}</span>
                            @else
                                <span style="color:#888;">{{ $i + 1 }}</span>
                            @endif
                        </td>
                        <td style="font-weight:700;color:#1a1a1a;">{{ $item->name }}</td>
                        <td class="text-center" style="font-weight:600;">{{ number_format($item->total_qty) }}</td>
                        <td class="text-end" style="font-weight:700;color:var(--cn-primary);">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4" style="color:#aaa;">Tidak ada data penjualan pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
