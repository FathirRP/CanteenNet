@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<div class="container py-4">
    <h2 class="page-title mb-4"><i class="bi bi-receipt"></i> Pesanan Saya</h2>

    @if($orders->count() > 0)
        <div class="glass-table">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Kode Ambil</th>
                            <th>Status</th>
                            <th>Pembayaran</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td style="font-weight:700;color:var(--cn-primary);">{{ $order->order_number }}</td>
                                <td style="color:#888;font-size:0.85rem;">{{ $order->created_at->format('d M Y, H:i') }}</td>
                                <td style="font-weight:700;color:#1a1a1a;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    @if($order->pickup_token && !in_array($order->status, ['completed', 'cancelled']))
                                        <span style="font-family:monospace;font-weight:900;font-size:0.9rem;background:linear-gradient(135deg,#FF8F00,#FF6F00);color:#fff;padding:2px 8px;border-radius:8px;letter-spacing:3px;">{{ $order->pickup_token }}</span>
                                    @else
                                        <span style="color:#ccc;font-size:0.8rem;">—</span>
                                    @endif
                                </td>
                                <td>
                                    @switch($order->status)
                                        @case('pending') <span class="badge" style="background:rgba(240,173,78,0.15);color:#b8860b;">Menunggu</span> @break
                                        @case('confirmed') <span class="badge" style="background:rgba(23,162,184,0.12);color:#117a8b;">Dikonfirmasi</span> @break
                                        @case('preparing') <span class="badge" style="background:rgba(232,93,4,0.12);color:var(--cn-primary);">Diproses</span> @break
                                        @case('ready') <span class="badge" style="background:rgba(45,106,79,0.12);color:#2d6a4f;">Siap Diambil</span> @break
                                        @case('completed') <span class="badge" style="background:rgba(26,26,26,0.1);color:#1a1a1a;">Selesai</span> @break
                                        @case('cancelled') <span class="badge" style="background:rgba(220,47,2,0.1);color:#dc2f02;">Dibatalkan</span> @break
                                    @endswitch
                                </td>
                                <td>
                                    @if($order->payment_status === 'paid')
                                        <span class="badge" style="background:rgba(45,106,79,0.12);color:#2d6a4f;">Lunas</span>
                                    @else
                                        <span class="badge" style="background:rgba(240,173,78,0.15);color:#b8860b;">Belum Bayar</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary" style="border-radius:10px;padding:4px 14px;font-weight:600;font-size:0.8rem;">
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3 d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <div style="width:80px;height:80px;margin:0 auto 1rem;border-radius:50%;background:rgba(232,93,4,0.08);display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-receipt-cutoff" style="font-size:2rem;color:var(--cn-primary);"></i>
            </div>
            <h5 style="color:#888;font-weight:600;">Belum ada pesanan</h5>
            <a href="{{ route('menu.index') }}" class="btn btn-primary mt-3" style="border-radius:14px;font-weight:700;">
                <i class="bi bi-book me-1"></i> Pesan Sekarang
            </a>
        </div>
    @endif
</div>
@endsection
