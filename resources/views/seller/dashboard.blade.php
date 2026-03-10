@extends('layouts.seller')

@section('title', 'Dashboard')

@push('styles')
<style>
    /* ── Dashboard 60/30/10 ── */
    .dash-greeting {
        background: linear-gradient(135deg, #2563EB, #1A56DB);
        border-radius: 20px;
        padding: 2rem 2.2rem;
        color: #fff;
        position: relative;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .dash-greeting::before {
        content: '';
        position: absolute;
        top: -50px; right: -40px;
        width: 200px; height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
        border-radius: 50%;
    }
    .dash-greeting::after {
        content: '';
        position: absolute;
        bottom: -30px; left: 30%;
        width: 150px; height: 150px;
        background: radial-gradient(circle, rgba(255,213,79,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    .dash-greeting h2 {
        font-weight: 800;
        font-size: 1.55rem;
        margin-bottom: 0.3rem;
        position: relative;
        z-index: 1;
    }
    .dash-greeting p {
        opacity: 0.85;
        font-size: 0.88rem;
        margin-bottom: 0;
        position: relative;
        z-index: 1;
    }
    .dash-greeting .greeting-icon {
        position: absolute;
        right: 2rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 4rem;
        opacity: 0.15;
        z-index: 0;
    }

    /* Stat cards */
    .stat-card-new {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 18px;
        padding: 1.3rem 1.4rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 2px 16px rgba(0,0,0,0.04);
        transition: all 0.3s;
    }
    .stat-card-new:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 32px rgba(0,0,0,0.08);
    }
    .stat-card-new .stat-icon-box {
        width: 50px; height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .stat-card-new .stat-label {
        font-size: 0.78rem;
        color: #999;
        font-weight: 500;
        margin-bottom: 2px;
    }
    .stat-card-new .stat-value {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1a1a1a;
        line-height: 1.2;
    }
    .stat-card-new .stat-stripe {
        position: absolute;
        bottom: 0; left: 0;
        width: 100%;
        height: 3px;
    }

    /* Icon color variants */
    .icon-orange { background: #EFF6FF; color: #1A56DB; }
    .icon-yellow { background: #EFF6FF; color: #FBBF24; }
    .icon-green  { background: #E8F5E9; color: #2E7D32; }
    .icon-blue   { background: #E3F2FD; color: #1565C0; }
    .icon-purple { background: #F3E5F5; color: #7B1FA2; }
    .icon-red    { background: #FBE9E7; color: #D84315; }

    /* Recent orders table */
    .dash-table-wrap {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 2px 16px rgba(0,0,0,0.04);
    }
    .dash-table-header {
        background: var(--cn-yellow-bg);
        border-bottom: 1px solid var(--cn-yellow-light);
        padding: 1rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .dash-table-header h5 {
        font-weight: 700;
        font-size: 0.95rem;
        color: #1a1a1a;
        margin: 0;
    }
    .dash-table-header .btn-view-all {
        background: linear-gradient(135deg, #2563EB, #1A56DB);
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 0.4rem 1.1rem;
        font-weight: 600;
        font-size: 0.78rem;
        text-decoration: none;
        transition: all 0.3s;
    }
    .dash-table-header .btn-view-all:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(26,86,219,0.3);
        color: #fff;
    }
    .dash-table .table { margin-bottom: 0; }
    .dash-table .table thead { background: #fafafa; }
    .dash-table .table thead th {
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #aaa;
        border-bottom: 1px solid #f0f0f0;
        padding: 0.8rem 1rem;
    }
    .dash-table .table tbody td {
        padding: 0.75rem 1rem;
        font-size: 0.86rem;
        color: #555;
        border-bottom: 1px solid #f5f5f5;
        vertical-align: middle;
    }
    .dash-table .table tbody tr:hover { background: var(--cn-yellow-bg); }
    .dash-table .table tbody tr:last-child td { border-bottom: none; }

    /* Status badges */
    .badge-status {
        font-weight: 600;
        font-size: 0.72rem;
        padding: 0.35em 0.8em;
        border-radius: 50px;
    }

    /* Quick actions */
    .quick-action-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 18px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 2px 16px rgba(0,0,0,0.04);
        transition: all 0.3s;
        text-decoration: none;
        display: block;
        color: inherit;
    }
    .quick-action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 32px rgba(0,0,0,0.08);
        color: inherit;
    }
    .quick-action-card .action-icon {
        width: 56px; height: 56px;
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        margin-bottom: 0.8rem;
    }
    .quick-action-card .action-label {
        font-weight: 600;
        font-size: 0.85rem;
        color: #444;
    }
</style>
@endpush

@section('content')
{{-- Greeting Banner --}}
<div class="dash-greeting">
    <h2>Halo, {{ auth()->user()->name }}! 👋</h2>
    <p>Selamat datang di panel penjual <strong>{{ $store->name }}</strong></p>
    <i class="bi bi-shop-window greeting-icon"></i>
</div>

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-blue">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <div class="stat-label">Total Produk</div>
                    <div class="stat-value">{{ number_format($stats['total_products']) }}</div>
                </div>
            </div>
            <div class="stat-stripe" style="background: linear-gradient(90deg, #1565C0, #42A5F5);"></div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-green">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <div class="stat-label">Produk Tersedia</div>
                    <div class="stat-value">{{ number_format($stats['available_products']) }}</div>
                </div>
            </div>
            <div class="stat-stripe" style="background: linear-gradient(90deg, #2E7D32, #43A047);"></div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-orange">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <div class="stat-label">Total Pesanan</div>
                    <div class="stat-value">{{ number_format($stats['total_orders']) }}</div>
                </div>
            </div>
            <div class="stat-stripe" style="background: linear-gradient(90deg, #1A56DB, #2563EB);"></div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-yellow">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <div class="stat-label">Pesanan Pending</div>
                    <div class="stat-value">{{ number_format($stats['pending_orders']) }}</div>
                </div>
            </div>
            <div class="stat-stripe" style="background: linear-gradient(90deg, #60A5FA, #93C5FD);"></div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-green">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-value">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="stat-stripe" style="background: linear-gradient(90deg, #2E7D32, #43A047);"></div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-purple">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div>
                    <div class="stat-label">Hari Ini</div>
                    <div class="stat-value">{{ number_format($stats['today_orders'] ?? 0) }}</div>
                </div>
            </div>
            <div class="stat-stripe" style="background: linear-gradient(90deg, #7B1FA2, #AB47BC);"></div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="row g-3 mb-4">
    <div class="col-12">
        <h6 style="font-weight: 700; font-size: 0.9rem; color: #999; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0;"><i class="bi bi-lightning-charge me-1" style="color: var(--cn-primary);"></i>Aksi Cepat</h6>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('seller.products.create') }}" class="quick-action-card">
            <div class="action-icon" style="background: #EFF6FF; color: #1A56DB;"><i class="bi bi-plus-circle"></i></div>
            <div class="action-label">Tambah Produk</div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('seller.orders') }}" class="quick-action-card">
            <div class="action-icon" style="background: #E3F2FD; color: #1565C0;"><i class="bi bi-receipt"></i></div>
            <div class="action-label">Kelola Pesanan</div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('seller.reports') }}" class="quick-action-card">
            <div class="action-icon" style="background: #E8F5E9; color: #2E7D32;"><i class="bi bi-bar-chart"></i></div>
            <div class="action-label">Lihat Laporan</div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('seller.profile') }}" class="quick-action-card">
            <div class="action-icon" style="background: #F3E5F5; color: #7B1FA2;"><i class="bi bi-shop-window"></i></div>
            <div class="action-label">Profil Toko</div>
        </a>
    </div>
</div>

{{-- Recent Orders --}}
<div class="dash-table-wrap">
    <div class="dash-table-header">
        <h5><i class="bi bi-receipt me-2" style="color: var(--cn-primary);"></i>Pesanan Terbaru</h5>
        <a href="{{ route('seller.orders') }}" class="btn-view-all">Lihat Semua <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
    <div class="dash-table">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pembeli</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('seller.orders.show', $order) }}" style="font-weight: 700; color: var(--cn-primary); text-decoration: none;">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td style="font-weight: 500;">{{ $order->user->name ?? '-' }}</td>
                            <td style="font-weight: 700; color: #1a1a1a;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td>
                                @switch($order->status)
                                    @case('pending') <span class="badge-status" style="background: #EFF6FF; color: #FBBF24;">Menunggu</span> @break
                                    @case('confirmed') <span class="badge-status" style="background: #E3F2FD; color: #1565C0;">Dikonfirmasi</span> @break
                                    @case('preparing') <span class="badge-status" style="background: #EFF6FF; color: #1A56DB;">Diproses</span> @break
                                    @case('ready') <span class="badge-status" style="background: #E8F5E9; color: #2E7D32;">Siap</span> @break
                                    @case('completed') <span class="badge-status" style="background: #F5F5F5; color: #555;">Selesai</span> @break
                                    @case('cancelled') <span class="badge-status" style="background: #FBE9E7; color: #D84315;">Batal</span> @break
                                @endswitch
                            </td>
                            <td>
                                @if($order->payment_status === 'paid')
                                    <span class="badge-status" style="background: #E8F5E9; color: #2E7D32;">Lunas</span>
                                @else
                                    <span class="badge-status" style="background: #EFF6FF; color: #FBBF24;">Belum</span>
                                @endif
                            </td>
                            <td style="color: #aaa; font-size: 0.8rem;">{{ $order->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4" style="color: #bbb;">
                                <i class="bi bi-inbox" style="font-size: 2rem; display: block; margin-bottom: 0.5rem;"></i>
                                Belum ada pesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
