@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Pesanan Saya</a></li>
            <li class="breadcrumb-item active">{{ $order->order_number }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="glass-table">
                <div class="card-header-glass d-flex align-items-center gap-2">
                    <i class="bi bi-receipt" style="color:var(--cn-primary);font-size:1.1rem;"></i>
                    <h5>Detail Pesanan #{{ $order->order_number }}</h5>
                </div>
                <div class="table-responsive">
                    @php
                        $ibc = ['pending'=>'warning','confirmed'=>'info','preparing'=>'primary','ready'=>'success','completed'=>'success','cancelled'=>'danger'];
                        $ibl = ['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','preparing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','cancelled'=>'Dibatalkan'];
                        $grouped = $order->items->groupBy(fn($item) => $item->menu->store_id ?? 0);
                    @endphp
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($grouped as $storeId => $items)
                                @php $storeName = $items->first()->menu->store->name ?? 'Toko'; @endphp
                                <tr style="background:rgba(255,193,7,0.08);">
                                    <td colspan="5" style="font-weight:700;font-size:0.88rem;"><i class="bi bi-shop me-1" style="color:var(--cn-primary);"></i>{{ $storeName }}</td>
                                </tr>
                                @foreach($items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2" style="padding-left:0.8rem;">
                                            @if($item->menu && $item->menu->image)
                                                <img src="{{ $item->menu->image_url }}" style="width:45px;height:45px;object-fit:cover;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                                            @else
                                                <div style="width:45px;height:45px;border-radius:10px;background:linear-gradient(135deg,#fcbf49,#e85d04);color:white;display:flex;align-items:center;justify-content:center;">
                                                    <i class="bi bi-cup-hot"></i>
                                                </div>
                                            @endif
                                            <span style="font-weight:600;">{{ $item->menu->name ?? 'Menu dihapus' }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-end" style="font-weight:700;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    <td class="text-center"><span class="badge" style="background:rgba({{ $item->status === 'completed' ? '45,106,79' : ($item->status === 'pending' ? '240,173,78' : '232,93,4') }},0.12);color:{{ $item->status === 'completed' ? '#2d6a4f' : ($item->status === 'pending' ? '#b8860b' : 'var(--cn-primary)') }};font-size:0.78rem;padding:0.35em 0.7em;">{{ $ibl[$item->status] ?? $item->status }}</span></td>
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
                <div class="glass-card mt-3 p-4">
                    <h6 style="font-weight:700;color:#1a1a1a;"><i class="bi bi-chat-text me-1" style="color:var(--cn-primary);"></i> Catatan</h6>
                    <p class="mb-0" style="color:#666;font-size:0.9rem;">{{ $order->notes }}</p>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="glass-card p-4">
                <h5 style="font-weight:800;color:#1a1a1a;margin-bottom:1.2rem;">Info Pesanan</h5>

                <div class="mb-3">
                    <small style="color:#999;font-size:0.78rem;">Status Pesanan (Keseluruhan)</small>
                    <div class="mt-1">
                        @switch($order->status)
                            @case('pending') <span class="badge" style="background:rgba(240,173,78,0.15);color:#b8860b;font-size:0.85rem;padding:0.4em 0.8em;">Menunggu Konfirmasi</span> @break
                            @case('confirmed') <span class="badge" style="background:rgba(23,162,184,0.12);color:#117a8b;font-size:0.85rem;padding:0.4em 0.8em;">Dikonfirmasi</span> @break
                            @case('preparing') <span class="badge" style="background:rgba(232,93,4,0.12);color:var(--cn-primary);font-size:0.85rem;padding:0.4em 0.8em;">Sedang Diproses</span> @break
                            @case('ready') <span class="badge" style="background:rgba(45,106,79,0.12);color:#2d6a4f;font-size:0.85rem;padding:0.4em 0.8em;">Siap Diambil</span> @break
                            @case('completed') <span class="badge" style="background:rgba(26,26,26,0.1);color:#1a1a1a;font-size:0.85rem;padding:0.4em 0.8em;">Selesai</span> @break
                            @case('cancelled') <span class="badge" style="background:rgba(220,47,2,0.1);color:#dc2f02;font-size:0.85rem;padding:0.4em 0.8em;">Dibatalkan</span> @break
                        @endswitch
                    </div>
                </div>

                {{-- Per-store progress --}}
                @if($grouped->count() > 1)
                <div class="mb-3">
                    <small style="color:#999;font-size:0.78rem;">Progress Per Toko</small>
                    @foreach($grouped as $sid => $sitems)
                        @php
                            $sn = $sitems->first()->menu->store->name ?? 'Toko';
                            $active = $sitems->where('status','!=','cancelled');
                            $ss = $active->isNotEmpty() ? $active->sortBy(fn($i)=>['pending'=>0,'confirmed'=>1,'preparing'=>2,'ready'=>3,'completed'=>4][$i->status]??0)->first()->status : 'cancelled';
                        @endphp
                        <div class="d-flex justify-content-between align-items-center mt-1" style="font-size:0.82rem;">
                            <span style="font-weight:600;"><i class="bi bi-shop me-1" style="color:var(--cn-primary);font-size:0.75rem;"></i>{{ $sn }}</span>
                            <span class="badge bg-{{ $ibc[$ss] ?? 'secondary' }}" style="font-size:0.72rem;">{{ $ibl[$ss] ?? $ss }}</span>
                        </div>
                    @endforeach
                </div>
                @endif

                <div class="mb-3">
                    <small style="color:#999;font-size:0.78rem;">Status Pembayaran</small>
                    <div class="mt-1">
                        @if($order->payment_status === 'paid')
                            <span class="badge" style="background:rgba(45,106,79,0.12);color:#2d6a4f;font-size:0.85rem;padding:0.4em 0.8em;">Lunas</span>
                        @else
                            <span class="badge" style="background:rgba(240,173,78,0.15);color:#b8860b;font-size:0.85rem;padding:0.4em 0.8em;">Belum Bayar</span>
                        @endif
                    </div>
                </div>

                @if($order->class_name)
                    <div class="mb-3">
                        <small style="color:#999;font-size:0.78rem;">Kelas</small>
                        <div class="mt-1" style="font-weight:600;"><i class="bi bi-building me-1" style="color:var(--cn-primary);"></i> {{ $order->class_name }}</div>
                    </div>
                @endif

                @if($order->pickup_time)
                    <div class="mb-3">
                        <small style="color:#999;font-size:0.78rem;">Waktu Pengambilan</small>
                        <div class="mt-1" style="font-weight:600;"><i class="bi bi-clock me-1" style="color:var(--cn-primary);"></i> {{ $order->pickup_time }}</div>
                    </div>
                @endif

                @if($order->pickup_token && !in_array($order->status, ['completed', 'cancelled']))
                    <div class="mb-3">
                        <small style="color:#999;font-size:0.78rem;">Kode Pengambilan</small>
                        <div class="mt-1 d-flex align-items-center gap-2">
                            <div style="background:linear-gradient(135deg,#FF8F00,#FF6F00);color:#fff;font-weight:900;font-size:1.5rem;letter-spacing:8px;padding:0.5rem 1.2rem;border-radius:14px;text-align:center;font-family:monospace;">{{ $order->pickup_token }}</div>
                        </div>
                        <small style="color:#aaa;font-size:0.72rem;margin-top:4px;display:block;">Tunjukkan kode ini saat mengambil pesanan</small>
                    </div>
                @endif

                @if($order->payment)
                    <div class="mb-3">
                        <small style="color:#999;font-size:0.78rem;">Metode Pembayaran</small>
                        <div class="mt-1" style="font-weight:600;">
                            @switch($order->payment->payment_method)
                                @case('cash') <i class="bi bi-cash" style="color:var(--cn-primary);"></i> Tunai @break
                                @case('transfer') <i class="bi bi-bank" style="color:var(--cn-primary);"></i> Transfer Bank @break
                                @case('e-wallet') <i class="bi bi-phone" style="color:var(--cn-primary);"></i> E-Wallet @break
                                @case('saldo') <i class="bi bi-wallet2" style="color:var(--cn-primary);"></i> Saldo Virtual @break
                            @endswitch
                        </div>
                    </div>
                @endif

                <div class="mb-3">
                    <small style="color:#999;font-size:0.78rem;">Tanggal Pesanan</small>
                    <div style="font-weight:600;">{{ $order->created_at->format('d M Y, H:i') }}</div>
                </div>

                @if($order->status === 'pending')
                    <hr style="border-color:rgba(0,0,0,0.06);">
                    <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline-danger w-100" style="border-radius:14px;font-weight:600;">
                            <i class="bi bi-x-circle me-1"></i> Batalkan Pesanan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
