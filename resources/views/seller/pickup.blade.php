@extends('layouts.seller')

@section('title', 'Verifikasi Pengambilan')

@push('styles')
<style>
    .pickup-wrap {
        max-width: 600px;
        margin: 0 auto;
    }
    .code-input-group {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin: 1.5rem 0;
    }
    .code-input-group input {
        width: 64px;
        height: 72px;
        text-align: center;
        font-size: 1.8rem;
        font-weight: 800;
        font-family: 'Courier New', monospace;
        border: 2px solid #DBEAFE;
        border-radius: 16px;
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
    .code-input-group input.filled {
        border-color: var(--cn-primary);
        background: #EFF6FF;
    }
    .code-input-group input.error {
        border-color: #dc2626;
        background: #FEF2F2;
        animation: shake 0.4s ease;
    }
    .code-input-group input.success {
        border-color: #059669;
        background: #ECFDF5;
    }
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-6px); }
        75% { transform: translateX(6px); }
    }

    .result-card {
        background: #fff;
        border: 1px solid #DBEAFE;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(26,86,219,0.06);
        animation: slideUp 0.3s ease;
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .result-header {
        background: linear-gradient(135deg, #EFF6FF, #DBEAFE);
        padding: 1.2rem 1.5rem;
        border-bottom: 1px solid #DBEAFE;
    }
    .result-items {
        padding: 0;
    }
    .result-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0.8rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .result-item:last-child { border-bottom: none; }
    .result-item img {
        width: 48px; height: 48px;
        border-radius: 10px;
        object-fit: cover;
    }
    .result-item .item-placeholder {
        width: 48px; height: 48px;
        border-radius: 10px;
        background: linear-gradient(135deg, #93C5FD, #2563EB);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 1.1rem;
    }
    .result-item .item-info { flex: 1; }
    .result-item .item-name { font-weight: 600; font-size: 0.9rem; color: #1a1a1a; }
    .result-item .item-meta { font-size: 0.78rem; color: #999; }
    .result-item .item-subtotal { font-weight: 700; font-size: 0.88rem; color: var(--cn-primary); white-space: nowrap; }

    .btn-confirm-pickup {
        background: linear-gradient(135deg, #059669, #047857);
        border: none;
        border-radius: 14px;
        color: #fff;
        font-weight: 700;
        font-size: 0.95rem;
        padding: 0.8rem;
        width: 100%;
        transition: all 0.3s;
    }
    .btn-confirm-pickup:hover {
        box-shadow: 0 6px 24px rgba(5,150,105,0.3);
        transform: translateY(-2px);
        color: #fff;
    }
    .btn-confirm-pickup:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    .status-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 0.3em 0.7em;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.78rem;
    }
    .loading-spinner {
        display: none;
        text-align: center;
        padding: 2rem;
    }
    .loading-spinner.show { display: block; }
    .loading-spinner .spinner-border {
        color: var(--cn-primary);
    }
</style>
@endpush

@section('content')
<div class="pickup-wrap">
    {{-- Header --}}
    <div class="text-center mb-4">
        <div style="width:70px;height:70px;border-radius:50%;background:linear-gradient(135deg,#EFF6FF,#DBEAFE);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;border:1px solid #DBEAFE;">
            <i class="bi bi-qr-code-scan" style="font-size:1.8rem;color:var(--cn-primary);"></i>
        </div>
        <h4 style="font-weight:800;color:#1a1a1a;">Verifikasi Pengambilan</h4>
        <p style="color:#888;font-size:0.88rem;">Masukkan kode 4 digit dari pembeli untuk konfirmasi pengambilan pesanan</p>
    </div>

    {{-- Code Input --}}
    <div class="admin-card" style="padding:1.5rem;text-align:center;">
        <label style="font-weight:600;font-size:0.85rem;color:#555;display:block;margin-bottom:0.5rem;">Kode Pengambilan</label>
        <div class="code-input-group" id="codeInputGroup">
            <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" class="code-digit" data-index="0" autofocus>
            <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" class="code-digit" data-index="1">
            <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" class="code-digit" data-index="2">
            <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" class="code-digit" data-index="3">
        </div>
        <div id="codeMessage" style="font-size:0.82rem;min-height:1.2em;"></div>
    </div>

    {{-- Loading Spinner --}}
    <div class="loading-spinner mt-3" id="loadingSpinner">
        <div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>
        <p class="mt-2" style="color:#888;font-size:0.85rem;">Mencari pesanan...</p>
    </div>

    {{-- Result --}}
    <div id="resultArea" class="mt-3" style="display:none;"></div>
</div>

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

    // Handle input on each digit box
    digits.forEach((input, idx) => {
        input.addEventListener('input', function(e) {
            // Only allow digits
            this.value = this.value.replace(/[^0-9]/g, '');

            if (this.value.length === 1) {
                this.classList.add('filled');
                // Move to next input
                if (idx < 3) digits[idx + 1].focus();
            }

            // Check if all digits are filled
            const code = getCode();
            if (code.length === 4) {
                lookupOrder(code);
            }
        });

        input.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && this.value === '' && idx > 0) {
                digits[idx - 1].focus();
                digits[idx - 1].value = '';
                digits[idx - 1].classList.remove('filled');
            }
        });

        input.addEventListener('focus', function() {
            this.select();
        });

        // Handle paste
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
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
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
        const canConfirm = order.store_status === 'ready';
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

        // Header
        html += '<div class="result-header">';
        html += '<div class="d-flex justify-content-between align-items-start">';
        html += '<div>';
        html += '<div style="font-weight:800;font-size:1rem;color:#1a1a1a;">' + order.order_number + '</div>';
        html += '<div style="font-size:0.82rem;color:#666;margin-top:2px;"><i class="bi bi-person me-1"></i>' + order.customer_name;
        if (order.class_name) html += ' &middot; <i class="bi bi-building me-1"></i>' + order.class_name;
        html += '</div>';
        if (order.pickup_time) {
            html += '<div style="font-size:0.78rem;color:#888;margin-top:2px;"><i class="bi bi-clock me-1"></i>' + order.pickup_time + '</div>';
        }
        html += '</div>';

        const sc = statusColors[order.store_status] || ['rgba(0,0,0,0.1)', '#333'];
        html += '<span class="status-chip" style="background:' + sc[0] + ';color:' + sc[1] + ';">';
        if (alreadyDone) html += '<i class="bi bi-check-circle-fill me-1"></i>';
        html += order.store_status_label + '</span>';
        html += '</div>';

        // Payment status
        if (order.payment_status === 'paid') {
            html += '<div class="mt-2"><span class="status-chip" style="background:rgba(5,150,105,0.1);color:#059669;"><i class="bi bi-check-circle me-1"></i>Lunas</span></div>';
        } else {
            html += '<div class="mt-2"><span class="status-chip" style="background:rgba(240,173,78,0.15);color:#b8860b;"><i class="bi bi-exclamation-circle me-1"></i>Belum Bayar</span></div>';
        }

        html += '</div>';

        // Items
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

        // Total
        html += '<div style="padding:0.8rem 1.5rem;background:#f8fafc;display:flex;justify-content:space-between;align-items:center;">';
        html += '<span style="font-weight:700;font-size:0.9rem;">Total Toko Anda</span>';
        html += '<span style="font-weight:800;font-size:1.05rem;color:var(--cn-primary);">' + formatPrice(data.store_subtotal) + '</span>';
        html += '</div>';
        html += '</div>';

        // Confirm button
        html += '<div style="padding:1rem 1.5rem 1.5rem;">';
        if (alreadyDone) {
            html += '<div class="text-center" style="padding:0.8rem;background:#ECFDF5;border-radius:14px;border:1px solid rgba(5,150,105,0.2);">';
            html += '<i class="bi bi-check-circle-fill" style="color:#059669;font-size:1.3rem;"></i>';
            html += '<div style="font-weight:700;color:#059669;margin-top:0.3rem;">Sudah Diambil</div>';
            html += '<div style="font-size:0.78rem;color:#888;">Produk toko Anda sudah dikonfirmasi pengambilannya</div>';
            html += '</div>';
        } else if (canConfirm) {
            html += '<button class="btn-confirm-pickup" id="btnConfirmPickup" data-order-id="' + order.id + '" data-code="' + code + '">';
            html += '<i class="bi bi-check-circle me-2"></i>Konfirmasi Pengambilan</button>';
        } else {
            html += '<div class="text-center" style="padding:0.8rem;background:#FFFBEB;border-radius:14px;border:1px solid rgba(245,158,11,0.2);">';
            html += '<i class="bi bi-clock" style="color:#F59E0B;font-size:1.1rem;"></i>';
            html += '<div style="font-weight:600;color:#92400E;margin-top:0.3rem;font-size:0.85rem;">Pesanan belum siap diambil</div>';
            html += '<div style="font-size:0.78rem;color:#888;">Status harus "Siap Diambil" untuk konfirmasi pengambilan</div>';
            html += '</div>';
        }
        html += '</div>';
        html += '</div>';

        resultArea.innerHTML = html;
        resultArea.style.display = 'block';

        // Attach confirm handler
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
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ pickup_token: code })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                btn.outerHTML = '<div class="text-center" style="padding:0.8rem;background:#ECFDF5;border-radius:14px;border:1px solid rgba(5,150,105,0.2);">' +
                    '<i class="bi bi-check-circle-fill" style="color:#059669;font-size:1.5rem;"></i>' +
                    '<div style="font-weight:700;color:#059669;font-size:1.05rem;margin-top:0.3rem;">Pengambilan Dikonfirmasi!</div>' +
                    '<div style="font-size:0.82rem;color:#888;margin-top:0.3rem;">Produk toko Anda telah diserahkan ke pembeli</div>' +
                    '</div>';
                setInputState('success');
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

    // Reset when user starts typing new code
    digits[0].addEventListener('focus', function() {
        if (resultArea.style.display !== 'none') {
            resultArea.style.display = 'none';
            resultArea.innerHTML = '';
            setInputState(null);
            codeMessage.innerHTML = '';
            digits.forEach(d => d.value = '');
        }
    });
})();
</script>
@endpush
@endsection
