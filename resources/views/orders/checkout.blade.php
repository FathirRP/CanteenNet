@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-4">
    <h2 class="page-title mb-4"><i class="bi bi-bag-check"></i> Checkout</h2>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius:14px;border:none;font-weight:500;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST" id="checkoutForm">
        @csrf
        <div class="row g-4">
            <div class="col-lg-8">
                {{-- Item Summary --}}
                <div class="glass-table">
                    <div class="card-header-glass">
                        <h5>Ringkasan Item</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                    <tr data-id="{{ $item['menu']->id }}" data-price="{{ $item['menu']->price }}">
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if($item['menu']->image)
                                                    <img src="{{ $item['menu']->image_url }}" style="width:45px;height:45px;object-fit:cover;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                                                @else
                                                    <div style="width:45px;height:45px;border-radius:10px;background:linear-gradient(135deg,#93C5FD,#1A56DB);color:white;display:flex;align-items:center;justify-content:center;">
                                                        <i class="bi bi-cup-hot"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <span style="font-weight:600;">{{ $item['menu']->name }}</span>
                                                    <br><small style="color:#999;">Rp {{ number_format($item['menu']->price, 0, ',', '.') }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex align-items-center justify-content-center gap-1">
                                                <button type="button" class="qty-btn qty-minus" data-id="{{ $item['menu']->id }}">
                                                    <i class="bi bi-dash"></i>
                                                </button>
                                                <span class="qty-value" id="qty-{{ $item['menu']->id }}">{{ $item['quantity'] }}</span>
                                                <button type="button" class="qty-btn qty-plus" data-id="{{ $item['menu']->id }}">
                                                    <i class="bi bi-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td class="text-end" style="font-weight:700;">
                                            <span class="item-subtotal" id="sub-{{ $item['menu']->id }}">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr style="background:#EFF6FF;">
                                    <td colspan="2" class="text-end" style="font-weight:800;font-size:1.05rem;">Total</td>
                                    <td class="text-end" style="font-weight:800;font-size:1.05rem;color:#1A56DB;"><span id="checkout-total">Rp {{ number_format($total, 0, ',', '.') }}</span></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- Pre-Order Section --}}
                <div class="glass-card mt-4 p-4">
                    <h5 style="font-weight:800;color:#1a1a1a;margin-bottom:0.3rem;">
                        <i class="bi bi-clock-fill me-2" style="color:#1A56DB;"></i>Pre-Order
                    </h5>
                    <p style="color:#999;font-size:0.82rem;margin-bottom:1.2rem;">Pesan dari kelas dan tentukan waktu pengambilan pesananmu.</p>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:0.88rem;">Kelas <span style="color:#1A56DB;">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:#EFF6FF;border-color:#DBEAFE;color:#1A56DB;border-radius:12px 0 0 12px;">
                                    <i class="bi bi-building"></i>
                                </span>
                                <input type="text" class="form-control @error('class_name') is-invalid @enderror"
                                       name="class_name" value="{{ old('class_name') }}" required
                                       placeholder="Contoh: XII RPL 1"
                                       style="border-radius:0 12px 12px 0;border-color:#eee;">
                            </div>
                            @error('class_name')
                                <div class="text-danger mt-1" style="font-size:0.8rem;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:0.88rem;">Waktu Pengambilan <span style="color:#1A56DB;">*</span></label>
                            <div class="d-flex gap-2">
                                <label class="pickup-option flex-fill {{ old('pickup_time') == 'istirahat_1' ? 'active' : '' }}">
                                    <input type="radio" name="pickup_time" value="istirahat_1" {{ old('pickup_time') == 'istirahat_1' ? 'checked' : '' }} required class="d-none">
                                    <div class="pickup-card text-center p-3">
                                        <i class="bi bi-sun" style="font-size:1.4rem;"></i>
                                        <div style="font-weight:700;font-size:0.85rem;margin-top:4px;">Istirahat 1</div>
                                        <small style="color:#999;font-size:0.72rem;">09:30 - 10:00</small>
                                    </div>
                                </label>
                                <label class="pickup-option flex-fill {{ old('pickup_time') == 'istirahat_2' ? 'active' : '' }}">
                                    <input type="radio" name="pickup_time" value="istirahat_2" {{ old('pickup_time') == 'istirahat_2' ? 'checked' : '' }} class="d-none">
                                    <div class="pickup-card text-center p-3">
                                        <i class="bi bi-brightness-high" style="font-size:1.4rem;"></i>
                                        <div style="font-weight:700;font-size:0.85rem;margin-top:4px;">Istirahat 2</div>
                                        <small style="color:#999;font-size:0.72rem;">12:00 - 12:30</small>
                                    </div>
                                </label>
                            </div>
                            @error('pickup_time')
                                <div class="text-danger mt-1" style="font-size:0.8rem;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                {{-- Payment Section --}}
                <div class="glass-card p-4">
                    <h5 style="font-weight:800;color:#1a1a1a;margin-bottom:1rem;">Detail Pembayaran</h5>

                    {{-- Saldo Balance Display --}}
                    <div style="background:linear-gradient(135deg,#2563EB,#1A56DB);border-radius:16px;padding:1rem 1.2rem;margin-bottom:1rem;color:#fff;position:relative;overflow:hidden;">
                        <div style="position:absolute;top:-20px;right:-20px;width:80px;height:80px;background:rgba(255,255,255,0.1);border-radius:50%;"></div>
                        <div style="font-size:0.75rem;opacity:0.8;font-weight:500;">Saldo Virtual</div>
                        <div style="font-size:1.4rem;font-weight:800;letter-spacing:-0.5px;">Rp {{ number_format($userBalance, 0, ',', '.') }}</div>
                        <a href="{{ route('balance.index') }}" style="color:#93C5FD;font-size:0.75rem;font-weight:600;text-decoration:none;">
                            <i class="bi bi-plus-circle me-1"></i>Top Up
                        </a>
                    </div>

                    {{-- Payment Method --}}
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.88rem;">Metode Pembayaran <span style="color:#1A56DB;">*</span></label>
                        <div class="payment-methods">
                            <label class="payment-option {{ old('payment_method') == 'saldo' ? 'active' : '' }}">
                                <input type="radio" name="payment_method" value="saldo" {{ old('payment_method') == 'saldo' ? 'checked' : '' }} required class="d-none">
                                <div class="payment-card d-flex align-items-center gap-3 p-3">
                                    <div style="width:40px;height:40px;border-radius:12px;background:#EFF6FF;display:flex;align-items:center;justify-content:center;color:#1A56DB;font-size:1.1rem;">
                                        <i class="bi bi-wallet2"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight:700;font-size:0.85rem;">Saldo Virtual</div>
                                        <small style="color:#999;font-size:0.72rem;">Bayar otomatis dari saldo</small>
                                    </div>
                                    @if($userBalance >= $total)
                                        <span class="ms-auto saldo-badge" style="background:#E8F5E9;color:#2E7D32;font-size:0.68rem;font-weight:600;padding:3px 8px;border-radius:50px;">Cukup</span>
                                    @else
                                        <span class="ms-auto saldo-badge" style="background:#FBE9E7;color:#D84315;font-size:0.68rem;font-weight:600;padding:3px 8px;border-radius:50px;">Kurang</span>
                                    @endif
                                </div>
                            </label>
                            <label class="payment-option {{ old('payment_method') == 'cash' ? 'active' : '' }}">
                                <input type="radio" name="payment_method" value="cash" {{ old('payment_method') == 'cash' ? 'checked' : '' }} class="d-none">
                                <div class="payment-card d-flex align-items-center gap-3 p-3">
                                    <div style="width:40px;height:40px;border-radius:12px;background:#E8F5E9;display:flex;align-items:center;justify-content:center;color:#2E7D32;font-size:1.1rem;">
                                        <i class="bi bi-cash"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight:700;font-size:0.85rem;">Tunai (Cash)</div>
                                        <small style="color:#999;font-size:0.72rem;">Bayar saat ambil pesanan</small>
                                    </div>
                                </div>
                            </label>

                        </div>
                        @error('payment_method')
                            <div class="text-danger mt-1" style="font-size:0.8rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label" style="font-weight:600;font-size:0.88rem;">Catatan (opsional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" style="resize:none;border-radius:12px;border-color:#eee;"
                                  placeholder="Contoh: Tidak pakai sambal, tambah nasi...">{{ old('notes') }}</textarea>
                    </div>

                    <hr style="border-color:#eee;">

                    <div class="d-flex justify-content-between mb-3">
                        <span style="font-weight:800;font-size:1.1rem;">Total Bayar</span>
                        <span style="font-weight:800;font-size:1.1rem;color:#1A56DB;" id="sidebar-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" style="border-radius:14px;font-weight:700;padding:0.7rem;">
                        <i class="bi bi-check-circle me-1"></i> Buat Pesanan
                    </button>
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary w-100 mt-2" style="border-radius:14px;font-weight:600;">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Keranjang
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

@push('styles')
<style>
    /* Pickup time cards */
    .pickup-option .pickup-card {
        background: #f8f8f8;
        border: 2px solid #eee;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.25s;
        color: #888;
    }
    .pickup-option .pickup-card:hover {
        border-color: #DBEAFE;
        background: #EFF6FF;
        color: #1A56DB;
    }
    .pickup-option.active .pickup-card,
    .pickup-option input:checked ~ .pickup-card {
        border-color: #1A56DB;
        background: #EFF6FF;
        color: #1A56DB;
        box-shadow: 0 4px 16px rgba(26,86,219,0.12);
    }

    /* Quantity buttons */
    .qty-btn {
        width: 30px;
        height: 30px;
        border-radius: 10px;
        border: 2px solid #eee;
        background: #f8f8f8;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        color: #555;
        font-size: 0.9rem;
        padding: 0;
    }
    .qty-btn:hover {
        border-color: #1A56DB;
        background: #EFF6FF;
        color: #1A56DB;
    }
    .qty-btn:active {
        transform: scale(0.9);
    }
    .qty-value {
        min-width: 28px;
        text-align: center;
        font-weight: 700;
        font-size: 0.92rem;
    }

    /* Payment method cards */
    .payment-methods {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .payment-option .payment-card {
        background: #f8f8f8;
        border: 2px solid #eee;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.25s;
    }
    .payment-option .payment-card:hover {
        border-color: #DBEAFE;
        background: #EFF6FF;
    }
    .payment-option.active .payment-card,
    .payment-option input:checked ~ .payment-card {
        border-color: #1A56DB;
        background: #EFF6FF;
        box-shadow: 0 4px 16px rgba(26,86,219,0.12);
    }
</style>
@endpush

@push('scripts')
<script>
    // Toggle active class on radio select
    document.querySelectorAll('.pickup-option input, .payment-option input').forEach(radio => {
        radio.addEventListener('change', function() {
            const group = this.closest('.pickup-option') ? '.pickup-option' : '.payment-option';
            document.querySelectorAll(group).forEach(opt => opt.classList.remove('active'));
            this.closest(group).classList.add('active');
        });
    });

    // Format number to Rp
    function formatRp(n) {
        return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // Recalculate totals on client side
    function recalcTotals() {
        let total = 0;
        document.querySelectorAll('tbody tr[data-id]').forEach(row => {
            const price = parseInt(row.dataset.price);
            const id = row.dataset.id;
            const qty = parseInt(document.getElementById('qty-' + id).textContent);
            const sub = price * qty;
            document.getElementById('sub-' + id).textContent = formatRp(sub);
            total += sub;
        });
        document.getElementById('checkout-total').textContent = formatRp(total);
        document.getElementById('sidebar-total').textContent = formatRp(total);

        // Update saldo badge
        const balance = {{ $userBalance }};
        const badge = document.querySelector('.saldo-badge');
        if (badge) {
            if (balance >= total) {
                badge.style.background = '#E8F5E9';
                badge.style.color = '#2E7D32';
                badge.textContent = 'Cukup';
            } else {
                badge.style.background = '#FBE9E7';
                badge.style.color = '#D84315';
                badge.textContent = 'Kurang';
            }
        }
    }

    // AJAX cart update
    function updateCart(id, qty) {
        fetch(`/cart/update/${id}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ quantity: qty })
        }).catch(err => console.error(err));
    }

    // Plus / Minus buttons
    document.querySelectorAll('.qty-plus').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const el = document.getElementById('qty-' + id);
            let qty = parseInt(el.textContent) + 1;
            if (qty > 99) qty = 99;
            el.textContent = qty;
            recalcTotals();
            updateCart(id, qty);
        });
    });

    document.querySelectorAll('.qty-minus').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const el = document.getElementById('qty-' + id);
            let qty = parseInt(el.textContent) - 1;
            if (qty < 1) qty = 1;
            el.textContent = qty;
            recalcTotals();
            updateCart(id, qty);
        });
    });
</script>
@endpush
@endsection
