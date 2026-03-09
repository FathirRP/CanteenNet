@extends('layouts.seller')

@section('title', 'Pesanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 style="font-weight:800;color:#1a1a1a;margin:0;">Pesanan Masuk</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('seller.orders') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
        @foreach(['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','preparing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai'] as $k => $v)
            <a href="{{ route('seller.orders', ['status' => $k]) }}" class="btn btn-sm {{ request('status') == $k ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $v }}</a>
        @endforeach
    </div>
</div>

<div class="table-glass">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pembeli</th>
                    <th>Kelas</th>
                    <th>Waktu Ambil</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><a href="{{ route('seller.orders.show', $order) }}" style="color:var(--cn-primary);font-weight:600;text-decoration:none;">{{ $order->order_number }}</a></td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->class_name ?? '-' }}</td>
                    <td>{{ $order->pickup_time ?? '-' }}</td>
                    <td><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                    <td>
                        @php
                            $st = $order->store_item_status ?? $order->status;
                            $bc = ['pending'=>'warning','confirmed'=>'info','preparing'=>'primary','ready'=>'success','completed'=>'success','cancelled'=>'danger'];
                            $bl = ['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','preparing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','cancelled'=>'Dibatalkan'];
                        @endphp
                        <span class="badge bg-{{ $bc[$st] ?? 'secondary' }}">{{ $bl[$st] ?? $st }}</span>
                    </td>
                    <td>
                        <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">{{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum' }}</span>
                    </td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('seller.orders.show', $order) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $orders->withQueryString()->links() }}</div>
@endsection
