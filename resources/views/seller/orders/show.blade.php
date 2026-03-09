@extends('layouts.seller')

@section('title', 'Detail Pesanan')

@section('content')
<div class="mb-3">
    <a href="{{ route('seller.orders') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card" style="padding:0;">
            <div class="card-header-glass d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>{{ $order->order_number }}</h5>
                @php
                    $bc = ['pending'=>'warning','confirmed'=>'info','preparing'=>'primary','ready'=>'success','completed'=>'success','cancelled'=>'danger'];
                    $bl = ['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','preparing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','cancelled'=>'Dibatalkan'];
                @endphp
                <span class="badge bg-{{ $bc[$storeStatus] ?? 'secondary' }}" style="font-size:0.82rem;">{{ $bl[$storeStatus] ?? $storeStatus }} (Toko Anda)</span>
            </div>
            <div style="padding:1.5rem;">
                <h6 style="font-weight:700;color:#1a1a1a;margin-bottom:1rem;">Item dari {{ $store->name }}</h6>
                <div class="table-responsive">
                    <table class="table">
                        <thead style="background:#f8f8f8;">
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($storeItems as $item)
                            @php
                                $ibc = ['pending'=>'warning','confirmed'=>'info','preparing'=>'primary','ready'=>'success','completed'=>'success','cancelled'=>'danger'];
                                $ibl = ['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','preparing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','cancelled'=>'Dibatalkan'];
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($item->menu && $item->menu->image)
                                            <img src="{{ $item->menu->image_url }}" style="width:40px;height:40px;object-fit:cover;border-radius:8px;">
                                        @endif
                                        <strong>{{ $item->menu->name ?? 'Menu dihapus' }}</strong>
                                    </div>
                                </td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                                <td class="text-center"><span class="badge bg-{{ $ibc[$item->status] ?? 'secondary' }}">{{ $ibl[$item->status] ?? $item->status }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end"><strong>Subtotal Toko:</strong></td>
                                <td><strong style="color:var(--cn-primary);">Rp {{ number_format($storeSubtotal, 0, ',', '.') }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($order->notes)
                    <div class="mt-3 p-3" style="background:#FFF8E1;border-radius:12px;">
                        <strong style="font-size:0.85rem;"><i class="bi bi-sticky me-1"></i> Catatan:</strong>
                        <p class="mb-0" style="font-size:0.88rem;">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Customer Info --}}
        <div class="admin-card mb-3" style="padding:1.3rem;">
            <h6 style="font-weight:700;margin-bottom:1rem;"><i class="bi bi-person me-2"></i>Info Pembeli</h6>
            <p style="margin-bottom:0.3rem;"><strong>{{ $order->user->name }}</strong></p>
            <p style="margin-bottom:0.3rem;font-size:0.85rem;color:#888;">{{ $order->user->email }}</p>
            @if($order->user->phone)
                <p style="margin-bottom:0.3rem;font-size:0.85rem;color:#888;"><i class="bi bi-telephone me-1"></i>{{ $order->user->phone }}</p>
            @endif
            @if($order->class_name)
                <p style="margin-bottom:0;font-size:0.85rem;"><i class="bi bi-building me-1"></i> Kelas: <strong>{{ $order->class_name }}</strong></p>
            @endif
            @if($order->pickup_time)
                <p style="margin-bottom:0;font-size:0.85rem;"><i class="bi bi-clock me-1"></i> Ambil: <strong>{{ $order->pickup_time }}</strong></p>
            @endif
            @if($order->pickup_token && !in_array($order->status, ['completed', 'cancelled']))
                <div class="mt-2 pt-2" style="border-top:1px solid #eee;">
                    <small style="color:#999;font-size:0.75rem;">Kode Pengambilan</small>
                    <div style="background:linear-gradient(135deg,#FF8F00,#FF6F00);color:#fff;font-weight:900;font-size:1.4rem;letter-spacing:8px;padding:0.4rem 1rem;border-radius:12px;text-align:center;font-family:monospace;margin-top:4px;">{{ $order->pickup_token }}</div>
                </div>
            @endif
        </div>

        {{-- Payment Info --}}
        <div class="admin-card mb-3" style="padding:1.3rem;">
            <h6 style="font-weight:700;margin-bottom:1rem;"><i class="bi bi-credit-card me-2"></i>Pembayaran</h6>
            <p style="margin-bottom:0.3rem;">Metode: <strong>{{ ucfirst($order->payment->payment_method ?? '-') }}</strong></p>
            <p style="margin-bottom:0.3rem;">Status:
                <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">{{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum Bayar' }}</span>
            </p>
            <p style="margin-bottom:0;">Total Pesanan: <strong style="color:var(--cn-primary);">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></p>
        </div>

        {{-- Update Status --}}
        @if(!in_array($storeStatus, ['completed', 'cancelled']))
        <div class="admin-card" style="padding:1.3rem;">
            <h6 style="font-weight:700;margin-bottom:0.5rem;"><i class="bi bi-arrow-repeat me-2"></i>Update Status</h6>
            <p style="font-size:0.8rem;color:#888;margin-bottom:0.8rem;">Berlaku untuk semua item <strong>{{ $store->name }}</strong> di pesanan ini.</p>
            <form action="{{ route('seller.orders.updateStatus', $order) }}" method="POST">
                @csrf @method('PATCH')
                <select name="status" class="form-select mb-2">
                    <option value="confirmed" {{ $storeStatus === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="preparing" {{ $storeStatus === 'preparing' ? 'selected' : '' }}>Diproses</option>
                    <option value="ready" {{ $storeStatus === 'ready' ? 'selected' : '' }}>Siap Diambil</option>
                    <option value="completed" {{ $storeStatus === 'completed' ? 'selected' : '' }}>Selesai</option>
                </select>
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-lg me-1"></i> Update</button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
