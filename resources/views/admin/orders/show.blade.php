@extends('layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')
<a href="{{ route('admin.orders') }}" class="btn btn-sm btn-outline-secondary mb-3" style="border-radius:10px;">
    <i class="bi bi-arrow-left me-1"></i> Kembali
</a>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Order Items grouped by store --}}
        <div class="table-glass">
            <div class="card-header-glass">
                <h5>Pesanan #{{ $order->order_number }}</h5>
            </div>
            @php
                $ibc = ['pending'=>'warning','confirmed'=>'info','preparing'=>'primary','ready'=>'success','completed'=>'success','cancelled'=>'danger'];
                $ibl = ['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','preparing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','cancelled'=>'Dibatalkan'];
                $grouped = $order->items->groupBy(fn($item) => $item->menu->store_id ?? 0);
            @endphp
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Subtotal</th>
                            <th class="text-center">Status Item</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grouped as $storeId => $items)
                            @php $storeName = $items->first()->menu->store->name ?? 'Toko Dihapus'; @endphp
                            <tr style="background:var(--cn-yellow-bg);">
                                <td colspan="5" style="font-weight:700;font-size:0.88rem;"><i class="bi bi-shop me-1" style="color:var(--cn-primary);"></i>{{ $storeName }}</td>
                            </tr>
                            @foreach($items as $item)
                            <tr>
                                <td style="font-weight:600;padding-left:2rem;">{{ $item->menu->name ?? 'Menu dihapus' }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="text-end" style="font-weight:700;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                <td class="text-center"><span class="badge bg-{{ $ibc[$item->status] ?? 'secondary' }}">{{ $ibl[$item->status] ?? $item->status }}</span></td>
                            </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background:rgba(232,93,4,0.04);">
                            <td colspan="3" class="text-end" style="font-weight:800;font-size:1.05rem;">Total</td>
                            <td class="text-end" style="font-weight:800;font-size:1.05rem;color:var(--cn-primary);">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        @if($order->notes)
            <div class="admin-card mt-3 p-4">
                <h6 style="font-weight:700;color:#1a1a1a;"><i class="bi bi-chat-text me-1" style="color:var(--cn-primary);"></i> Catatan Pelanggan</h6>
                <p class="mb-0" style="color:#666;font-size:0.9rem;">{{ $order->notes }}</p>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        {{-- Customer Info --}}
        <div class="admin-card p-4 mb-3">
            <h6 style="font-weight:700;color:#1a1a1a;margin-bottom:0.8rem;"><i class="bi bi-person me-1" style="color:var(--cn-primary);"></i> Info Pelanggan</h6>
            <p class="mb-1" style="font-weight:600;">{{ $order->user->name }}</p>
            <p class="mb-1" style="color:#888;font-size:0.85rem;">{{ $order->user->email }}</p>
            @if($order->user->phone)
                <p class="mb-1" style="color:#888;font-size:0.85rem;"><i class="bi bi-phone"></i> {{ $order->user->phone }}</p>
            @endif
            @if($order->class_name)
                <p class="mb-1" style="color:#888;font-size:0.85rem;"><i class="bi bi-building" style="color:var(--cn-primary);"></i> Kelas: <strong>{{ $order->class_name }}</strong></p>
            @endif
            @if($order->pickup_time)
                <p class="mb-0" style="color:#888;font-size:0.85rem;"><i class="bi bi-clock" style="color:var(--cn-primary);"></i> Pengambilan: <strong>{{ $order->pickup_time }}</strong></p>
            @endif
            @if($order->pickup_token)
                <div class="mt-2 pt-2" style="border-top:1px solid #eee;">
                    <small style="color:#999;font-size:0.75rem;">Kode Pengambilan</small>
                    <div style="background:linear-gradient(135deg,#2563EB,#1A56DB);color:#fff;font-weight:900;font-size:1.4rem;letter-spacing:8px;padding:0.4rem 1rem;border-radius:12px;text-align:center;font-family:monospace;margin-top:4px;">{{ $order->pickup_token }}</div>
                </div>
            @endif
        </div>

        {{-- Update Status --}}
        <div class="admin-card p-4 mb-3">
            <h6 style="font-weight:700;color:#1a1a1a;margin-bottom:0.8rem;"><i class="bi bi-arrow-repeat me-1" style="color:var(--cn-primary);"></i> Update Status</h6>

            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="mb-3">
                @csrf
                @method('PATCH')
                <label class="form-label" style="font-size:0.8rem;">Status Pesanan</label>
                <div class="input-group">
                    <select name="status" class="form-control" style="font-size:0.85rem;">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                        <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>Diproses</option>
                        <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Siap Diambil</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Batal</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                </div>
            </form>

            <form action="{{ route('admin.orders.updatePayment', $order) }}" method="POST">
                @csrf
                @method('PATCH')
                <label class="form-label" style="font-size:0.8rem;">Status Pembayaran</label>
                <div class="input-group">
                    <select name="payment_status" class="form-control" style="font-size:0.85rem;">
                        <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Lunas</option>
                    </select>
                    <button type="submit" class="btn btn-sm" style="background:rgba(45,106,79,0.9);color:#fff;border:none;border-radius:0 12px 12px 0;">Update</button>
                </div>
            </form>
        </div>

        {{-- Payment Info --}}
        @if($order->payment)
            <div class="admin-card p-4">
                <h6 style="font-weight:700;color:#1a1a1a;margin-bottom:0.8rem;"><i class="bi bi-credit-card me-1" style="color:var(--cn-primary);"></i> Info Pembayaran</h6>
                <div class="mb-2">
                    <small style="color:#999;font-size:0.78rem;">Metode</small>
                    <div style="font-weight:600;font-size:0.9rem;">
                        @switch($order->payment->payment_method)
                            @case('cash') Tunai @break
                            @case('transfer') Transfer Bank @break
                            @case('e-wallet') E-Wallet @break
                            @case('saldo') <i class="bi bi-wallet2" style="color:var(--cn-primary);"></i> Saldo Virtual @break
                        @endswitch
                    </div>
                </div>
                <div class="mb-2">
                    <small style="color:#999;font-size:0.78rem;">Jumlah</small>
                    <div style="font-weight:700;font-size:0.95rem;color:var(--cn-primary);">Rp {{ number_format($order->payment->amount, 0, ',', '.') }}</div>
                </div>
                <div>
                    <small style="color:#999;font-size:0.78rem;">Status</small>
                    <div>
                        @switch($order->payment->status)
                            @case('pending') <span class="badge" style="background:rgba(240,173,78,0.15);color:#b8860b;">Pending</span> @break
                            @case('confirmed') <span class="badge" style="background:rgba(45,106,79,0.12);color:#2d6a4f;">Dikonfirmasi</span> @break
                            @case('failed') <span class="badge" style="background:rgba(220,47,2,0.1);color:#dc2f02;">Gagal</span> @break
                        @endswitch
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
