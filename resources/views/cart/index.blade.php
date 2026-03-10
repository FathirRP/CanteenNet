@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<div class="container py-4">
    <h2 class="page-title mb-4"><i class="bi bi-cart3"></i> Keranjang Belanja</h2>

    @if(count($cartItems) > 0)
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="glass-table">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th class="text-center" style="width: 140px;">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                    <th style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if($item['menu']->image)
                                                    <img src="{{ $item['menu']->image_url }}" style="width:60px;height:60px;object-fit:cover;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                                                @else
                                                    <div style="width:60px;height:60px;border-radius:12px;background:linear-gradient(135deg,#60A5FA,#1A56DB);color:white;font-size:1.2rem;display:flex;align-items:center;justify-content:center;">
                                                        <i class="bi bi-cup-hot"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <span style="font-weight:700;color:#1a1a1a;">{{ $item['menu']->name }}</span>
                                                    <br><small style="color:#999;">Rp {{ number_format($item['menu']->price, 0, ',', '.') }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <form action="{{ route('cart.update', $item['menu']->id) }}" method="POST" class="d-flex align-items-center justify-content-center gap-1">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="99" class="form-control form-control-sm text-center" style="width: 70px;" onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        <td class="text-end" style="font-weight:700;color:#1a1a1a;">
                                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                        </td>
                                        <td>
                                            <form action="{{ route('cart.remove', $item['menu']->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" style="border-radius:10px;padding:4px 10px;">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">
                    <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Kosongkan semua item?')" style="border-radius:10px;font-weight:600;font-size:0.82rem;">
                            <i class="bi bi-trash me-1"></i> Kosongkan Keranjang
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="glass-card p-4">
                    <h5 style="font-weight:800;color:#1a1a1a;margin-bottom:1rem;">Ringkasan Pesanan</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span style="color:#888;">Total Item</span>
                        <span style="font-weight:600;">{{ count($cartItems) }} item</span>
                    </div>
                    <hr style="border-color:rgba(0,0,0,0.06);">
                    <div class="d-flex justify-content-between mb-3">
                        <span style="font-weight:800;font-size:1.1rem;">Total</span>
                        <span style="font-weight:800;font-size:1.1rem;color:var(--cn-primary);">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <a href="{{ route('orders.checkout') }}" class="btn btn-primary w-100" style="border-radius:14px;font-weight:700;padding:0.7rem;">
                        <i class="bi bi-bag-check me-1"></i> Checkout
                    </a>
                    <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary w-100 mt-2" style="border-radius:14px;font-weight:600;">
                        <i class="bi bi-arrow-left me-1"></i> Lanjut Belanja
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <div style="width:80px;height:80px;margin:0 auto 1rem;border-radius:50%;background:rgba(232,93,4,0.08);display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-cart-x" style="font-size:2rem;color:var(--cn-primary);"></i>
            </div>
            <h5 style="color:#888;font-weight:600;">Keranjang Anda kosong</h5>
            <a href="{{ route('menu.index') }}" class="btn btn-primary mt-3" style="border-radius:14px;font-weight:700;">
                <i class="bi bi-book me-1"></i> Lihat Menu
            </a>
        </div>
    @endif
</div>
@endsection
