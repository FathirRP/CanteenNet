@extends('layouts.seller')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 style="font-weight:800;color:#1a1a1a;margin:0;">Laporan Penjualan — {{ $store->name }}</h5>
</div>

{{-- Date Filter --}}
<div class="admin-card mb-4" style="padding:1.2rem 1.5rem;">
    <form action="{{ route('seller.reports') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Akhir</label>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i> Filter</button>
        </div>
    </form>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-green"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-value" style="font-size:1.2rem;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-orange"><i class="bi bi-receipt"></i></div>
                <div>
                    <div class="stat-label">Total Pesanan</div>
                    <div class="stat-value">{{ $totalOrders }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-blue"><i class="bi bi-box-seam"></i></div>
                <div>
                    <div class="stat-label">Item Terjual</div>
                    <div class="stat-value">{{ $totalItemsSold }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Top Selling --}}
<div class="table-glass">
    <div style="background:var(--cn-yellow-bg);border-bottom:1px solid var(--cn-yellow-light);padding:1rem 1.5rem;">
        <h5 style="font-weight:700;font-size:0.95rem;color:#1a1a1a;margin:0;"><i class="bi bi-trophy me-2"></i>Produk Terlaris</h5>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Produk</th>
                    <th>Qty Terjual</th>
                    <th>Total Penjualan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topMenus as $i => $item)
                <tr>
                    <td><span class="badge bg-{{ $i < 3 ? 'warning text-dark' : 'secondary' }}">{{ $i + 1 }}</span></td>
                    <td><strong>{{ $item->name }}</strong></td>
                    <td>{{ $item->total_qty }}</td>
                    <td><strong>Rp {{ number_format($item->total_sales, 0, ',', '.') }}</strong></td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data penjualan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
