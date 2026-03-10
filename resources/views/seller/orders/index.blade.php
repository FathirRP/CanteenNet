@extends('layouts.seller')

@section('title', 'Pesanan')

@push('styles')
<style>
    .pickup-section {
        max-width: 600px;
        margin: 0 auto 2rem;
    }
    .code-input-group {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin: 1rem 0;
    }
    .code-input-group input {
        width: 56px;
        height: 64px;
        text-align: center;
        font-size: 1.6rem;
        font-weight: 800;
        font-family: 'Courier New', monospace;
        border: 2px solid #DBEAFE;
        border-radius: 14px;
        background: #f8fafc;
        color: #1a1a1a;
        transition: all 0.25s;
        outline: none;
    }
    .code-input-group input:focus {
        border-color: var(--cn-primary-light);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(26,86,219,0.1);
        transform: translateY(-2px);
    }
    .code-input-group input.filled { border-color: var(--cn-primary); background: #EFF6FF; }
    .code-input-group input.error { border-color: #dc2626; background: #FEF2F2; animation: shake 0.4s ease; }
    .code-input-group input.success { border-color: #059669; background: #ECFDF5; }
    @keyframes shake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-6px); } 75% { transform: translateX(6px); } }

    .result-card {
        background: #fff;
        border: 1px solid #DBEAFE;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(26,86,219,0.06);
        animation: slideUp 0.3s ease;
    }
    @keyframes slideUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
    .result-header { background: linear-gradient(135deg, #EFF6FF, #DBEAFE); padding: 1.2rem 1.5rem; border-bottom: 1px solid #DBEAFE; }
    .result-items { padding: 0; }
    .result-item { display: flex; align-items: center; gap: 12px; padding: 0.8rem 1.5rem; border-bottom: 1px solid #f1f5f9; }
    .result-item:last-child { border-bottom: none; }
    .result-item img { width: 48px; height: 48px; border-radius: 10px; object-fit: cover; }
    .result-item .item-placeholder { width: 48px; height: 48px; border-radius: 10px; background: linear-gradient(135deg, #93C5FD, #2563EB); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.1rem; }
    .result-item .item-info { flex: 1; }
    .result-item .item-name { font-weight: 600; font-size: 0.9rem; color: #1a1a1a; }
    .result-item .item-meta { font-size: 0.78rem; color: #999; }
    .result-item .item-subtotal { font-weight: 700; font-size: 0.88rem; color: var(--cn-primary); white-space: nowrap; }

    .btn-confirm-pickup {
        background: linear-gradient(135deg, #059669, #047857);
        border: none; border-radius: 14px; color: #fff; font-weight: 700; font-size: 0.95rem; padding: 0.8rem; width: 100%; transition: all 0.3s;
    }
    .btn-confirm-pickup:hover { box-shadow: 0 6px 24px rgba(5,150,105,0.3); transform: translateY(-2px); color: #fff; }
    .btn-confirm-pickup:disabled { opacity: 0.5; cursor: not-allowed; transform: none; box-shadow: none; }
    .status-chip { display: inline-flex; align-items: center; gap: 4px; padding: 0.3em 0.7em; border-radius: 8px; font-weight: 600; font-size: 0.78rem; }
    .loading-spinner { display: none; text-align: center; padding: 1.5rem; }
    .loading-spinner.show { display: block; }
    .loading-spinner .spinner-border { color: var(--cn-primary); }

    /* Status & Payment Dropdown Buttons */
    .status-dropdown { position: relative; display: inline-block; }
    .status-dropdown .badge { cursor: pointer; transition: all 0.2s; }
    .status-dropdown .badge:hover { opacity: 0.85; transform: scale(1.05); }
    .status-dropdown-menu {
        display: none;
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        z-index: 1050;
        min-width: 150px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        padding: 0.4rem 0;
        margin-top: 4px;
    }
    .status-dropdown-menu.show { display: block; animation: slideUp 0.2s ease; }
    .status-dropdown-menu .dropdown-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0.45rem 1rem;
        font-size: 0.82rem;
        font-weight: 600;
        color: #374151;
        cursor: pointer;
        transition: background 0.15s;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
    }
    .status-dropdown-menu .dropdown-item:hover { background: #f1f5f9; }
    .status-dropdown-menu .dropdown-item.active { background: #EFF6FF; color: var(--cn-primary); }
    .status-dropdown-menu .dropdown-item .dot {
        width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;
    }
</style>
@endpush

@section('content')
{{-- Pickup Verification Section --}}
<div class="pickup-section">
    <div class="admin-card" style="padding:1.5rem;text-align:center;">
        <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
            <i class="bi bi-qr-code-scan" style="font-size:1.3rem;color:var(--cn-primary);"></i>
            <h6 style="font-weight:800;color:#1a1a1a;margin:0;">Verifikasi Pengambilan</h6>
        </div>
        <p style="color:#888;font-size:0.82rem;margin-bottom:0.5rem;">Masukkan kode 4 digit dari pembeli untuk konfirmasi pengambilan</p>
        <div class="code-input-group" id="codeInputGroup">
            <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" class="code-digit" data-index="0">
            <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" class="code-digit" data-index="1">
            <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" class="code-digit" data-index="2">
            <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" class="code-digit" data-index="3">
        </div>
        <div id="codeMessage" style="font-size:0.82rem;min-height:1.2em;"></div>
    </div>
    <div class="loading-spinner mt-3" id="loadingSpinner">
        <div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>
        <p class="mt-2" style="color:#888;font-size:0.85rem;">Mencari pesanan...</p>
    </div>
    <div id="resultArea" class="mt-3" style="display:none;"></div>
</div>

{{-- Orders Table --}}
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
                        @if(in_array($st, ['cancelled']))
                            <span class="badge bg-danger">Dibatalkan</span>
                        @else
                        <div class="status-dropdown">
                            <span class="badge bg-{{ $bc[$st] ?? 'secondary' }}" data-toggle-dropdown>
                                {{ $bl[$st] ?? $st }} <i class="bi bi-chevron-down" style="font-size:0.6rem;margin-left:2px;"></i>
                            </span>
                            <div class="status-dropdown-menu">
                                @foreach(['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','preparing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai'] as $sk => $sv)
                                    @if($sk !== 'pending')
                                    <button class="dropdown-item {{ $st === $sk ? 'active' : '' }}" data-order-id="{{ $order->id }}" data-status="{{ $sk }}" data-type="status">
                                        <span class="dot" style="background:{{ ['confirmed'=>'#0dcaf0','preparing'=>'#1A56DB','ready'=>'#059669','completed'=>'#059669'][$sk] ?? '#6b7280' }};"></span>
                                        {{ $sv }}
                                    </button>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </td>
                    <td>
                        <div class="status-dropdown">
                            <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}" data-toggle-dropdown>
                                {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum' }} <i class="bi bi-chevron-down" style="font-size:0.6rem;margin-left:2px;"></i>
                            </span>
                            <div class="status-dropdown-menu">
                                <button class="dropdown-item {{ $order->payment_status === 'paid' ? 'active' : '' }}" data-order-id="{{ $order->id }}" data-payment-status="paid" data-type="payment">
                                    <span class="dot" style="background:#059669;"></span> Lunas
                                </button>
                                <button class="dropdown-item {{ $order->payment_status !== 'paid' ? 'active' : '' }}" data-order-id="{{ $order->id }}" data-payment-status="unpaid" data-type="payment">
                                    <span class="dot" style="background:#f59e0b;"></span> Belum
                                </button>
                            </div>
                        </div>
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

@push('scripts')
<script>
(function() {
    const digits = document.querySelectorAll('.code-digit');
    const resultArea = document.getElementById('resultArea');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const codeMessage = document.getElementById('codeMessage');
    const lookupUrl = @json(route('seller.pickup.lookup'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function getCode() {
        return Array.from(digits).map(d => d.value).join('');
    }

    function setInputState(state) {
        digits.forEach(d => {
            d.classList.remove('error', 'success', 'filled');
            if (state) d.classList.add(state);
        });
    }

    function formatPrice(price) {
        return 'Rp ' + parseInt(price).toLocaleString('id-ID');
    }

    digits.forEach((input, idx) => {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length === 1) {
                this.classList.add('filled');
                if (idx < 3) digits[idx + 1].focus();
            }
            const code = getCode();
            if (code.length === 4) lookupOrder(code);
        });

        input.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && this.value === '' && idx > 0) {
                digits[idx - 1].focus();
                digits[idx - 1].value = '';
                digits[idx - 1].classList.remove('filled');
            }
        });

        input.addEventListener('focus', function() { this.select(); });

        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const pasteData = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
            if (pasteData.length >= 4) {
                for (let i = 0; i < 4; i++) {
                    digits[i].value = pasteData[i];
                    digits[i].classList.add('filled');
                }
                digits[3].focus();
                lookupOrder(pasteData.substring(0, 4));
            }
        });
    });

    function lookupOrder(code) {
        resultArea.style.display = 'none';
        resultArea.innerHTML = '';
        loadingSpinner.classList.add('show');
        codeMessage.innerHTML = '';

        fetch(lookupUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ pickup_token: code })
        })
        .then(r => r.json())
        .then(data => {
            loadingSpinner.classList.remove('show');
            if (!data.found) {
                setInputState('error');
                codeMessage.innerHTML = '<span style="color:#dc2626;"><i class="bi bi-x-circle me-1"></i>' + data.message + '</span>';
                return;
            }
            setInputState('success');
            renderResult(data, code);
        })
        .catch(() => {
            loadingSpinner.classList.remove('show');
            setInputState('error');
            codeMessage.innerHTML = '<span style="color:#dc2626;"><i class="bi bi-x-circle me-1"></i>Terjadi kesalahan. Coba lagi.</span>';
        });
    }

    function renderResult(data, code) {
        const order = data.order;
        const items = data.items;
        const alreadyDone = order.already_picked_up;

        const statusColors = {
            'pending': ['rgba(240,173,78,0.15)', '#b8860b'],
            'confirmed': ['rgba(23,162,184,0.12)', '#117a8b'],
            'preparing': ['rgba(26,86,219,0.12)', '#1A56DB'],
            'ready': ['rgba(5,150,105,0.12)', '#059669'],
            'completed': ['rgba(26,26,26,0.1)', '#1a1a1a'],
            'cancelled': ['rgba(220,47,2,0.1)', '#dc2f02'],
        };

        let html = '<div class="result-card">';
        html += '<div class="result-header">';
        html += '<div class="d-flex justify-content-between align-items-start">';
        html += '<div>';
        html += '<div style="font-weight:800;font-size:1rem;color:#1a1a1a;">' + order.order_number + '</div>';
        html += '<div style="font-size:0.82rem;color:#666;margin-top:2px;"><i class="bi bi-person me-1"></i>' + order.customer_name;
        if (order.class_name) html += ' &middot; <i class="bi bi-building me-1"></i>' + order.class_name;
        html += '</div>';
        if (order.pickup_time) html += '<div style="font-size:0.78rem;color:#888;margin-top:2px;"><i class="bi bi-clock me-1"></i>' + order.pickup_time + '</div>';
        html += '</div>';
        const sc = statusColors[order.store_status] || ['rgba(0,0,0,0.1)', '#333'];
        html += '<span class="status-chip" style="background:' + sc[0] + ';color:' + sc[1] + ';">';
        if (alreadyDone) html += '<i class="bi bi-check-circle-fill me-1"></i>';
        html += order.store_status_label + '</span>';
        html += '</div>';
        if (order.payment_status === 'paid') {
            html += '<div class="mt-2"><span class="status-chip" style="background:rgba(5,150,105,0.1);color:#059669;"><i class="bi bi-check-circle me-1"></i>Lunas</span></div>';
        } else {
            html += '<div class="mt-2"><span class="status-chip" style="background:rgba(240,173,78,0.15);color:#b8860b;"><i class="bi bi-exclamation-circle me-1"></i>Belum Bayar</span></div>';
        }
        html += '</div>';

        html += '<div class="result-items">';
        items.forEach(function(item) {
            html += '<div class="result-item">';
            if (item.image_url) {
                html += '<img src="' + item.image_url + '" alt="">';
            } else {
                html += '<div class="item-placeholder"><i class="bi bi-cup-hot"></i></div>';
            }
            html += '<div class="item-info">';
            html += '<div class="item-name">' + item.name + '</div>';
            html += '<div class="item-meta">' + item.quantity + 'x &middot; ' + formatPrice(item.price) + '</div>';
            html += '</div>';
            html += '<div class="item-subtotal">' + formatPrice(item.subtotal) + '</div>';
            html += '</div>';
        });
        html += '<div style="padding:0.8rem 1.5rem;background:#f8fafc;display:flex;justify-content:space-between;align-items:center;">';
        html += '<span style="font-weight:700;font-size:0.9rem;">Total Toko Anda</span>';
        html += '<span style="font-weight:800;font-size:1.05rem;color:var(--cn-primary);">' + formatPrice(data.store_subtotal) + '</span>';
        html += '</div>';
        html += '</div>';

        html += '<div style="padding:1rem 1.5rem 1.5rem;">';
        if (alreadyDone) {
            html += '<div class="text-center" style="padding:0.8rem;background:#ECFDF5;border-radius:14px;border:1px solid rgba(5,150,105,0.2);">';
            html += '<i class="bi bi-check-circle-fill" style="color:#059669;font-size:1.3rem;"></i>';
            html += '<div style="font-weight:700;color:#059669;margin-top:0.3rem;">Sudah Diambil</div>';
            html += '</div>';
        } else {
            html += '<button class="btn-confirm-pickup" id="btnConfirmPickup" data-order-id="' + order.id + '" data-code="' + code + '">';
            html += '<i class="bi bi-check-circle me-2"></i>Konfirmasi Pengambilan</button>';
        }
        html += '</div>';
        html += '</div>';

        resultArea.innerHTML = html;
        resultArea.style.display = 'block';

        const btnConfirm = document.getElementById('btnConfirmPickup');
        if (btnConfirm) {
            btnConfirm.addEventListener('click', function() {
                confirmPickup(this.dataset.orderId, this.dataset.code);
            });
        }
    }

    function confirmPickup(orderId, code) {
        const btn = document.getElementById('btnConfirmPickup');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

        fetch('/seller/pickup/confirm/' + orderId, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ pickup_token: code })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                btn.outerHTML = '<div class="text-center" style="padding:0.8rem;background:#ECFDF5;border-radius:14px;border:1px solid rgba(5,150,105,0.2);">' +
                    '<i class="bi bi-check-circle-fill" style="color:#059669;font-size:1.5rem;"></i>' +
                    '<div style="font-weight:700;color:#059669;font-size:1.05rem;margin-top:0.3rem;">Pengambilan Dikonfirmasi!</div>' +
                    '<div style="font-size:0.82rem;color:#888;margin-top:0.3rem;">Status pesanan otomatis diubah ke Selesai</div>' +
                    '</div>';
                setInputState('success');
                updateSidebarBadge(-1);
                // Reload page after 2 seconds to update table
                setTimeout(() => window.location.reload(), 2000);
            } else {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Konfirmasi Pengambilan';
                codeMessage.innerHTML = '<span style="color:#dc2626;"><i class="bi bi-x-circle me-1"></i>' + data.message + '</span>';
            }
        })
        .catch(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Konfirmasi Pengambilan';
            codeMessage.innerHTML = '<span style="color:#dc2626;"><i class="bi bi-x-circle me-1"></i>Terjadi kesalahan jaringan.</span>';
        });
    }

    // Reset when first digit is focused
    digits[0].addEventListener('focus', function() {
        if (resultArea.style.display !== 'none') {
            resultArea.style.display = 'none';
            resultArea.innerHTML = '';
            setInputState(null);
            codeMessage.innerHTML = '';
            digits.forEach(d => d.value = '');
        }
    });

    // ─── Inline Status & Payment Dropdowns ───
    function updateSidebarBadge(delta) {
        const badge = document.getElementById('sidebarPendingBadge');
        if (!badge) return;
        let count = parseInt(badge.textContent) || 0;
        count = Math.max(0, count + delta);
        badge.textContent = count;
        badge.style.display = count > 0 ? 'inline-flex' : 'none';
    }

    document.addEventListener('click', function(e) {
        // Close all open dropdowns first
        const allMenus = document.querySelectorAll('.status-dropdown-menu.show');
        allMenus.forEach(m => {
            if (!m.parentElement.contains(e.target)) m.classList.remove('show');
        });

        // Toggle dropdown on badge click
        const badge = e.target.closest('[data-toggle-dropdown]');
        if (badge) {
            e.stopPropagation();
            const menu = badge.nextElementSibling;
            const wasOpen = menu.classList.contains('show');
            allMenus.forEach(m => m.classList.remove('show'));
            if (!wasOpen) menu.classList.add('show');
            return;
        }

        // Handle status change
        const statusBtn = e.target.closest('.dropdown-item[data-type="status"]');
        if (statusBtn) {
            e.preventDefault();
            const orderId = statusBtn.dataset.orderId;
            const newStatus = statusBtn.dataset.status;
            const dropdown = statusBtn.closest('.status-dropdown');
            const badgeEl = dropdown.querySelector('[data-toggle-dropdown]');
            const prevActive = dropdown.querySelector('.dropdown-item[data-type="status"].active');
            const prevStatus = prevActive ? prevActive.dataset.status : null;

            badgeEl.innerHTML = '<span class="spinner-border spinner-border-sm" style="width:12px;height:12px;"></span>';
            statusBtn.closest('.status-dropdown-menu').classList.remove('show');

            fetch('/seller/orders/' + orderId + '/status', {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ status: newStatus })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    badgeEl.className = 'badge bg-' + data.color;
                    badgeEl.setAttribute('data-toggle-dropdown', '');
                    badgeEl.innerHTML = data.label + ' <i class="bi bi-chevron-down" style="font-size:0.6rem;margin-left:2px;"></i>';
                    // Update active states in dropdown
                    dropdown.querySelectorAll('.dropdown-item[data-type="status"]').forEach(btn => {
                        btn.classList.toggle('active', btn.dataset.status === data.status);
                    });
                    // Update sidebar badge
                    if (data.status === 'completed' && prevStatus && prevStatus !== 'completed') {
                        updateSidebarBadge(-1);
                    } else if (prevStatus === 'completed' && data.status !== 'completed') {
                        updateSidebarBadge(1);
                    }
                } else {
                    badgeEl.innerHTML = 'Error <i class="bi bi-chevron-down" style="font-size:0.6rem;margin-left:2px;"></i>';
                }
            })
            .catch(() => {
                badgeEl.innerHTML = 'Error <i class="bi bi-chevron-down" style="font-size:0.6rem;margin-left:2px;"></i>';
            });
            return;
        }

        // Handle payment change
        const payBtn = e.target.closest('.dropdown-item[data-type="payment"]');
        if (payBtn) {
            e.preventDefault();
            const orderId = payBtn.dataset.orderId;
            const newPayment = payBtn.dataset.paymentStatus;
            const dropdown = payBtn.closest('.status-dropdown');
            const badgeEl = dropdown.querySelector('[data-toggle-dropdown]');

            badgeEl.innerHTML = '<span class="spinner-border spinner-border-sm" style="width:12px;height:12px;"></span>';
            payBtn.closest('.status-dropdown-menu').classList.remove('show');

            fetch('/seller/orders/' + orderId + '/payment', {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ payment_status: newPayment })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    badgeEl.className = 'badge bg-' + data.color;
                    badgeEl.setAttribute('data-toggle-dropdown', '');
                    badgeEl.innerHTML = data.label + ' <i class="bi bi-chevron-down" style="font-size:0.6rem;margin-left:2px;"></i>';
                    dropdown.querySelectorAll('.dropdown-item[data-type="payment"]').forEach(btn => {
                        btn.classList.toggle('active', btn.dataset.paymentStatus === data.payment_status);
                    });
                } else {
                    badgeEl.innerHTML = 'Error <i class="bi bi-chevron-down" style="font-size:0.6rem;margin-left:2px;"></i>';
                }
            })
            .catch(() => {
                badgeEl.innerHTML = 'Error <i class="bi bi-chevron-down" style="font-size:0.6rem;margin-left:2px;"></i>';
            });
            return;
        }
    });
})();
</script>
@endpush
@endsection
