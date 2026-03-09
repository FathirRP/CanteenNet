@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@section('content')
{{-- Filter --}}
<div class="d-flex flex-wrap gap-2 mb-3">
    @php
        $filters = [
            '' => ['label' => 'Semua', 'active' => 'background:linear-gradient(135deg,var(--cn-primary),var(--cn-primary-dark));color:#fff;border-color:transparent;', 'default' => 'background:rgba(255,255,255,0.5);color:#666;border:1px solid rgba(0,0,0,0.08);'],
            'pending' => ['label' => 'Pending', 'active' => 'background:rgba(240,173,78,0.2);color:#b8860b;border:1px solid rgba(240,173,78,0.3);', 'default' => 'background:rgba(255,255,255,0.5);color:#888;border:1px solid rgba(0,0,0,0.06);'],
            'confirmed' => ['label' => 'Dikonfirmasi', 'active' => 'background:rgba(23,162,184,0.15);color:#117a8b;border:1px solid rgba(23,162,184,0.25);', 'default' => 'background:rgba(255,255,255,0.5);color:#888;border:1px solid rgba(0,0,0,0.06);'],
            'preparing' => ['label' => 'Diproses', 'active' => 'background:rgba(232,93,4,0.12);color:var(--cn-primary);border:1px solid rgba(232,93,4,0.2);', 'default' => 'background:rgba(255,255,255,0.5);color:#888;border:1px solid rgba(0,0,0,0.06);'],
            'ready' => ['label' => 'Siap', 'active' => 'background:rgba(45,106,79,0.12);color:#2d6a4f;border:1px solid rgba(45,106,79,0.2);', 'default' => 'background:rgba(255,255,255,0.5);color:#888;border:1px solid rgba(0,0,0,0.06);'],
            'completed' => ['label' => 'Selesai', 'active' => 'background:rgba(26,26,26,0.1);color:#1a1a1a;border:1px solid rgba(26,26,26,0.15);', 'default' => 'background:rgba(255,255,255,0.5);color:#888;border:1px solid rgba(0,0,0,0.06);'],
            'cancelled' => ['label' => 'Batal', 'active' => 'background:rgba(220,47,2,0.1);color:#dc2f02;border:1px solid rgba(220,47,2,0.2);', 'default' => 'background:rgba(255,255,255,0.5);color:#888;border:1px solid rgba(0,0,0,0.06);'],
        ];
    @endphp
    @foreach($filters as $status => $f)
        @php $isActive = request('status') == $status || (!request('status') && $status === ''); @endphp
        <a href="{{ route('admin.orders', $status ? ['status' => $status] : []) }}"
           class="btn btn-sm" style="border-radius:10px;font-weight:600;font-size:0.82rem;{{ $isActive ? $f['active'] : $f['default'] }}">
            {{ $f['label'] }}
        </a>
    @endforeach
</div>

<div class="table-glass">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pelanggan</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Pembayaran</th>
                    <th>Waktu</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td style="font-weight:700;color:var(--cn-primary);">{{ $order->order_number }}</td>
                        <td style="font-weight:500;">{{ $order->user->name ?? '-' }}</td>
                        <td class="text-end" style="font-weight:700;color:#1a1a1a;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @switch($order->status)
                                @case('pending') <span class="badge" style="background:rgba(240,173,78,0.15);color:#b8860b;">Pending</span> @break
                                @case('confirmed') <span class="badge" style="background:rgba(23,162,184,0.12);color:#117a8b;">Dikonfirmasi</span> @break
                                @case('preparing') <span class="badge" style="background:rgba(232,93,4,0.12);color:var(--cn-primary);">Diproses</span> @break
                                @case('ready') <span class="badge" style="background:rgba(45,106,79,0.12);color:#2d6a4f;">Siap</span> @break
                                @case('completed') <span class="badge" style="background:rgba(26,26,26,0.1);color:#1a1a1a;">Selesai</span> @break
                                @case('cancelled') <span class="badge" style="background:rgba(220,47,2,0.1);color:#dc2f02;">Batal</span> @break
                            @endswitch
                        </td>
                        <td class="text-center">
                            @if($order->payment_status === 'paid')
                                <span class="badge" style="background:rgba(45,106,79,0.12);color:#2d6a4f;">Lunas</span>
                            @else
                                <span class="badge" style="background:rgba(240,173,78,0.15);color:#b8860b;">Belum</span>
                            @endif
                        </td>
                        <td style="color:#888;font-size:0.82rem;">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary" style="padding:4px 12px;">
                                <i class="bi bi-eye me-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4" style="color:#aaa;">Tidak ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $orders->withQueryString()->links() }}
</div>
@endsection
