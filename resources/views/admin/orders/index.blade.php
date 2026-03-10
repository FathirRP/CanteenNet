@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@push('styles')
<style>
    .status-dropdown { position: relative; display: inline-block; }
    .status-dropdown .badge { cursor: pointer; transition: all 0.2s; }
    .status-dropdown .badge:hover { opacity: 0.85; transform: scale(1.05); }
    .status-dropdown-menu {
        display: none; position: absolute; top: 100%; left: 50%; transform: translateX(-50%);
        z-index: 1050; min-width: 155px; background: #fff; border: 1px solid #e2e8f0;
        border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.12); padding: 0.4rem 0; margin-top: 4px;
    }
    .status-dropdown-menu.show { display: block; animation: ddSlide 0.2s ease; }
    @keyframes ddSlide { from { opacity:0; transform: translateX(-50%) translateY(8px); } to { opacity:1; transform: translateX(-50%) translateY(0); } }
    .status-dropdown-menu .dropdown-item {
        display: flex; align-items: center; gap: 8px; padding: 0.45rem 1rem;
        font-size: 0.82rem; font-weight: 600; color: #374151; cursor: pointer;
        transition: background 0.15s; border: none; background: none; width: 100%; text-align: left;
    }
    .status-dropdown-menu .dropdown-item:hover { background: #f1f5f9; }
    .status-dropdown-menu .dropdown-item.active { background: #EFF6FF; color: var(--cn-primary); }
    .status-dropdown-menu .dropdown-item .dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }

    /* Pickup Verification */
    .pickup-section { max-width: 600px; margin: 0 auto 2rem; }
    .code-input-group { display: flex; gap: 12px; justify-content: center; margin: 1rem 0; }
    .code-input-group input {
        width: 56px; height: 64px; text-align: center; font-size: 1.6rem; font-weight: 800;
        font-family: 'Courier New', monospace; border: 2px solid #DBEAFE; border-radius: 14px;
        background: #f8fafc; color: #1a1a1a; transition: all 0.25s; outline: none;
    }
    .code-input-group input:focus { border-color: var(--cn-primary-light); background: #fff; box-shadow: 0 0 0 4px rgba(26,86,219,0.1); transform: translateY(-2px); }
    .code-input-group input.filled { border-color: var(--cn-primary); background: #EFF6FF; }
    .code-input-group input.error { border-color: #dc2626; background: #FEF2F2; animation: shake 0.4s ease; }
    .code-input-group input.success { border-color: #059669; background: #ECFDF5; }
    @keyframes shake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-6px); } 75% { transform: translateX(6px); } }
    .result-card { background: #fff; border: 1px solid #DBEAFE; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 20px rgba(26,86,219,0.06); animation: rcSlide 0.3s ease; }
    @keyframes rcSlide { from { opacity:0; transform: translateY(16px); } to { opacity:1; transform: translateY(0); } }
    .result-header { background: linear-gradient(135deg, #EFF6FF, #DBEAFE); padding: 1.2rem 1.5rem; border-bottom: 1px solid #DBEAFE; }
    .result-item { display: flex; align-items: center; gap: 12px; padding: 0.8rem 1.5rem; border-bottom: 1px solid #f1f5f9; }
    .result-item:last-child { border-bottom: none; }
    .result-item img { width: 48px; height: 48px; border-radius: 10px; object-fit: cover; }
    .result-item .item-placeholder { width: 48px; height: 48px; border-radius: 10px; background: linear-gradient(135deg, #93C5FD, #2563EB); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.1rem; }
    .result-item .item-info { flex: 1; }
    .result-item .item-name { font-weight: 600; font-size: 0.9rem; color: #1a1a1a; }
    .result-item .item-meta { font-size: 0.78rem; color: #999; }
    .result-item .item-subtotal { font-weight: 700; font-size: 0.88rem; color: var(--cn-primary); white-space: nowrap; }
    .btn-confirm-pickup { background: linear-gradient(135deg, #059669, #047857); border: none; border-radius: 14px; color: #fff; font-weight: 700; font-size: 0.95rem; padding: 0.8rem; width: 100%; transition: all 0.3s; }
    .btn-confirm-pickup:hover { box-shadow: 0 6px 24px rgba(5,150,105,0.3); transform: translateY(-2px); color: #fff; }
    .btn-confirm-pickup:disabled { opacity: 0.5; cursor: not-allowed; transform: none; box-shadow: none; }
    .pickup-status-chip { display: inline-flex; align-items: center; gap: 4px; padding: 0.3em 0.7em; border-radius: 8px; font-weight: 600; font-size: 0.78rem; }
    .pickup-loading { display: none; text-align: center; padding: 1.5rem; }
    .pickup-loading.show { display: block; }
    .pickup-loading .spinner-border { color: var(--cn-primary); }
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
    <div class="pickup-loading mt-3" id="loadingSpinner">
        <div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>
        <p class="mt-2" style="color:#888;font-size:0.85rem;">Mencari pesanan...</p>
    </div>
    <div id="resultArea" class="mt-3" style="display:none;"></div>
</div>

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
        $statusStyles = [
            'pending' => ['bg' => 'rgba(240,173,78,0.15)', 'color' => '#b8860b', 'dot' => '#b8860b'],
            'confirmed' => ['bg' => 'rgba(23,162,184,0.12)', 'color' => '#117a8b', 'dot' => '#0dcaf0'],
            'preparing' => ['bg' => 'rgba(232,93,4,0.12)', 'color' => 'var(--cn-primary)', 'dot' => '#1A56DB'],
            'ready' => ['bg' => 'rgba(45,106,79,0.12)', 'color' => '#2d6a4f', 'dot' => '#059669'],
            'completed' => ['bg' => 'rgba(26,26,26,0.1)', 'color' => '#1a1a1a', 'dot' => '#1a1a1a'],
            'cancelled' => ['bg' => 'rgba(220,47,2,0.1)', 'color' => '#dc2f02', 'dot' => '#dc2f02'],
        ];
        $statusLabels = ['pending'=>'Pending','confirmed'=>'Dikonfirmasi','preparing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','cancelled'=>'Batal'];
        $payStyles = [
            'paid' => ['bg' => 'rgba(45,106,79,0.12)', 'color' => '#2d6a4f'],
            'unpaid' => ['bg' => 'rgba(240,173,78,0.15)', 'color' => '#b8860b'],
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
                            @php $st = $order->status; $ss = $statusStyles[$st] ?? ['bg'=>'rgba(0,0,0,0.1)','color'=>'#333']; @endphp
                            <div class="status-dropdown">
                                <span class="badge" style="background:{{ $ss['bg'] }};color:{{ $ss['color'] }};" data-toggle-dropdown>
                                    {{ $statusLabels[$st] ?? $st }} <i class="bi bi-chevron-down" style="font-size:0.55rem;margin-left:2px;"></i>
                                </span>
                                <div class="status-dropdown-menu">
                                    @foreach(['pending'=>'Pending','confirmed'=>'Dikonfirmasi','preparing'=>'Diproses','ready'=>'Siap','completed'=>'Selesai','cancelled'=>'Batal'] as $sk => $sv)
                                        <button class="dropdown-item {{ $st === $sk ? 'active' : '' }}" data-order-id="{{ $order->id }}" data-status="{{ $sk }}" data-type="status">
                                            <span class="dot" style="background:{{ $statusStyles[$sk]['dot'] ?? '#6b7280' }};"></span>
                                            {{ $sv }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            @php $ps = $order->payment_status === 'paid' ? 'paid' : 'unpaid'; $pp = $payStyles[$ps]; @endphp
                            <div class="status-dropdown">
                                <span class="badge" style="background:{{ $pp['bg'] }};color:{{ $pp['color'] }};" data-toggle-dropdown>
                                    {{ $ps === 'paid' ? 'Lunas' : 'Belum' }} <i class="bi bi-chevron-down" style="font-size:0.55rem;margin-left:2px;"></i>
                                </span>
                                <div class="status-dropdown-menu">
                                    <button class="dropdown-item {{ $ps === 'paid' ? 'active' : '' }}" data-order-id="{{ $order->id }}" data-payment-status="paid" data-type="payment">
                                        <span class="dot" style="background:#2d6a4f;"></span> Lunas
                                    </button>
                                    <button class="dropdown-item {{ $ps === 'unpaid' ? 'active' : '' }}" data-order-id="{{ $order->id }}" data-payment-status="unpaid" data-type="payment">
                                        <span class="dot" style="background:#b8860b;"></span> Belum
                                    </button>
                                </div>
                            </div>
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

@push('scripts')
<script>
(function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const lookupUrl = @json(route('admin.pickup.lookup'));

    // ─── Pickup Verification ───
    const digits = document.querySelectorAll('.code-digit');
    const resultArea = document.getElementById('resultArea');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const codeMessage = document.getElementById('codeMessage');

    function getCode() { return Array.from(digits).map(d => d.value).join(''); }
    function setInputState(state) {
        digits.forEach(d => { d.classList.remove('error','success','filled'); if (state) d.classList.add(state); });
    }
    function formatPrice(p) { return 'Rp ' + parseInt(p).toLocaleString('id-ID'); }

    digits.forEach((input, idx) => {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length === 1) { this.classList.add('filled'); if (idx < 3) digits[idx+1].focus(); }
            if (getCode().length === 4) lookupOrder(getCode());
        });
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && this.value === '' && idx > 0) { digits[idx-1].focus(); digits[idx-1].value = ''; digits[idx-1].classList.remove('filled'); }
        });
        input.addEventListener('focus', function() { this.select(); });
        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const pd = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
            if (pd.length >= 4) { for (let i=0;i<4;i++) { digits[i].value = pd[i]; digits[i].classList.add('filled'); } digits[3].focus(); lookupOrder(pd.substring(0,4)); }
        });
    });

    function lookupOrder(code) {
        resultArea.style.display = 'none'; resultArea.innerHTML = '';
        loadingSpinner.classList.add('show'); codeMessage.innerHTML = '';
        fetch(lookupUrl, { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrfToken,'Accept':'application/json'}, body: JSON.stringify({pickup_token:code}) })
        .then(r => r.json()).then(data => {
            loadingSpinner.classList.remove('show');
            if (!data.found) { setInputState('error'); codeMessage.innerHTML = '<span style="color:#dc2626;"><i class="bi bi-x-circle me-1"></i>'+data.message+'</span>'; return; }
            setInputState('success'); renderResult(data, code);
        }).catch(() => { loadingSpinner.classList.remove('show'); setInputState('error'); codeMessage.innerHTML = '<span style="color:#dc2626;"><i class="bi bi-x-circle me-1"></i>Terjadi kesalahan.</span>'; });
    }

    function renderResult(data, code) {
        const o = data.order, items = data.items, done = o.already_picked_up;
        const sc = { pending:['rgba(240,173,78,0.15)','#b8860b'], confirmed:['rgba(23,162,184,0.12)','#117a8b'], preparing:['rgba(26,86,219,0.12)','#1A56DB'], ready:['rgba(5,150,105,0.12)','#059669'], completed:['rgba(26,26,26,0.1)','#1a1a1a'], cancelled:['rgba(220,47,2,0.1)','#dc2f02'] };
        let h = '<div class="result-card"><div class="result-header"><div class="d-flex justify-content-between align-items-start"><div>';
        h += '<div style="font-weight:800;font-size:1rem;color:#1a1a1a;">'+o.order_number+'</div>';
        h += '<div style="font-size:0.82rem;color:#666;margin-top:2px;"><i class="bi bi-person me-1"></i>'+o.customer_name;
        if (o.class_name) h += ' &middot; <i class="bi bi-building me-1"></i>'+o.class_name;
        h += '</div>';
        if (o.pickup_time) h += '<div style="font-size:0.78rem;color:#888;margin-top:2px;"><i class="bi bi-clock me-1"></i>'+o.pickup_time+'</div>';
        h += '</div>';
        const c = sc[o.status] || ['rgba(0,0,0,0.1)','#333'];
        h += '<span class="pickup-status-chip" style="background:'+c[0]+';color:'+c[1]+';">';
        if (done) h += '<i class="bi bi-check-circle-fill me-1"></i>';
        h += o.status_label+'</span></div>';
        h += o.payment_status==='paid' ? '<div class="mt-2"><span class="pickup-status-chip" style="background:rgba(5,150,105,0.1);color:#059669;"><i class="bi bi-check-circle me-1"></i>Lunas</span></div>' : '<div class="mt-2"><span class="pickup-status-chip" style="background:rgba(240,173,78,0.15);color:#b8860b;"><i class="bi bi-exclamation-circle me-1"></i>Belum Bayar</span></div>';
        h += '</div><div style="padding:0;">';
        items.forEach(function(it) {
            h += '<div class="result-item">';
            h += it.image_url ? '<img src="'+it.image_url+'" alt="">' : '<div class="item-placeholder"><i class="bi bi-cup-hot"></i></div>';
            h += '<div class="item-info"><div class="item-name">'+it.name+'</div><div class="item-meta">'+it.quantity+'x &middot; '+formatPrice(it.price)+' &middot; <i class="bi bi-shop"></i> '+it.store_name+'</div></div>';
            h += '<div class="item-subtotal">'+formatPrice(it.subtotal)+'</div></div>';
        });
        h += '<div style="padding:0.8rem 1.5rem;background:#f8fafc;display:flex;justify-content:space-between;align-items:center;"><span style="font-weight:700;font-size:0.9rem;">Total Pesanan</span><span style="font-weight:800;font-size:1.05rem;color:var(--cn-primary);">'+formatPrice(data.total)+'</span></div>';
        h += '</div><div style="padding:1rem 1.5rem 1.5rem;">';
        if (done) {
            h += '<div class="text-center" style="padding:0.8rem;background:#ECFDF5;border-radius:14px;border:1px solid rgba(5,150,105,0.2);"><i class="bi bi-check-circle-fill" style="color:#059669;font-size:1.3rem;"></i><div style="font-weight:700;color:#059669;margin-top:0.3rem;">Sudah Diambil</div></div>';
        } else {
            h += '<button class="btn-confirm-pickup" id="btnConfirmPickup" data-order-id="'+o.id+'" data-code="'+code+'"><i class="bi bi-check-circle me-2"></i>Konfirmasi Pengambilan</button>';
        }
        h += '</div></div>';
        resultArea.innerHTML = h; resultArea.style.display = 'block';
        const btn = document.getElementById('btnConfirmPickup');
        if (btn) btn.addEventListener('click', function() { confirmPickup(this.dataset.orderId, this.dataset.code); });
    }

    function confirmPickup(orderId, code) {
        const btn = document.getElementById('btnConfirmPickup');
        btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
        fetch('/admin/orders/pickup/confirm/'+orderId, { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrfToken,'Accept':'application/json'}, body: JSON.stringify({pickup_token:code}) })
        .then(r => r.json()).then(data => {
            if (data.success) {
                btn.outerHTML = '<div class="text-center" style="padding:0.8rem;background:#ECFDF5;border-radius:14px;border:1px solid rgba(5,150,105,0.2);"><i class="bi bi-check-circle-fill" style="color:#059669;font-size:1.5rem;"></i><div style="font-weight:700;color:#059669;font-size:1.05rem;margin-top:0.3rem;">Pengambilan Dikonfirmasi!</div><div style="font-size:0.82rem;color:#888;margin-top:0.3rem;">Status pesanan otomatis diubah ke Selesai</div></div>';
                setInputState('success'); updateSidebarBadge(-1);
                setTimeout(() => window.location.reload(), 2000);
            } else { btn.disabled = false; btn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Konfirmasi Pengambilan'; codeMessage.innerHTML = '<span style="color:#dc2626;"><i class="bi bi-x-circle me-1"></i>'+data.message+'</span>'; }
        }).catch(() => { btn.disabled = false; btn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Konfirmasi Pengambilan'; codeMessage.innerHTML = '<span style="color:#dc2626;"><i class="bi bi-x-circle me-1"></i>Terjadi kesalahan jaringan.</span>'; });
    }

    digits[0].addEventListener('focus', function() {
        if (resultArea.style.display !== 'none') { resultArea.style.display = 'none'; resultArea.innerHTML = ''; setInputState(null); codeMessage.innerHTML = ''; digits.forEach(d => d.value = ''); }
    });

    const statusMap = {
        'pending':    { label: 'Pending',       bg: 'rgba(240,173,78,0.15)', color: '#b8860b' },
        'confirmed':  { label: 'Dikonfirmasi',  bg: 'rgba(23,162,184,0.12)', color: '#117a8b' },
        'preparing':  { label: 'Diproses',      bg: 'rgba(232,93,4,0.12)',   color: 'var(--cn-primary)' },
        'ready':      { label: 'Siap',          bg: 'rgba(45,106,79,0.12)',  color: '#2d6a4f' },
        'completed':  { label: 'Selesai',       bg: 'rgba(26,26,26,0.1)',    color: '#1a1a1a' },
        'cancelled':  { label: 'Batal',         bg: 'rgba(220,47,2,0.1)',    color: '#dc2f02' },
    };
    const payMap = {
        'paid':   { label: 'Lunas', bg: 'rgba(45,106,79,0.12)', color: '#2d6a4f' },
        'unpaid': { label: 'Belum', bg: 'rgba(240,173,78,0.15)', color: '#b8860b' },
    };

    function updateSidebarBadge(delta) {
        const badge = document.getElementById('adminPendingOrdersBadge');
        if (!badge) return;
        let count = Math.max(0, (parseInt(badge.textContent) || 0) + delta);
        badge.textContent = count;
        badge.style.display = count > 0 ? 'inline-flex' : 'none';
    }

    document.addEventListener('click', function(e) {
        const allMenus = document.querySelectorAll('.status-dropdown-menu.show');
        allMenus.forEach(m => { if (!m.parentElement.contains(e.target)) m.classList.remove('show'); });

        const badge = e.target.closest('[data-toggle-dropdown]');
        if (badge) {
            e.stopPropagation();
            const menu = badge.nextElementSibling;
            const wasOpen = menu.classList.contains('show');
            allMenus.forEach(m => m.classList.remove('show'));
            if (!wasOpen) menu.classList.add('show');
            return;
        }

        // Status change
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

            fetch('/admin/orders/' + orderId + '/status', {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ status: newStatus })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const s = statusMap[data.status] || statusMap['pending'];
                    badgeEl.style.background = s.bg;
                    badgeEl.style.color = s.color;
                    badgeEl.innerHTML = s.label + ' <i class="bi bi-chevron-down" style="font-size:0.55rem;margin-left:2px;"></i>';
                    dropdown.querySelectorAll('.dropdown-item[data-type="status"]').forEach(btn => {
                        btn.classList.toggle('active', btn.dataset.status === data.status);
                    });
                    // Update sidebar badge
                    const wasActive = prevStatus && !['completed','cancelled'].includes(prevStatus);
                    const isNowDone = ['completed','cancelled'].includes(data.status);
                    if (wasActive && isNowDone) updateSidebarBadge(-1);
                    else if (!wasActive && !isNowDone) updateSidebarBadge(1);
                } else {
                    badgeEl.innerHTML = 'Error';
                }
            })
            .catch(() => { badgeEl.innerHTML = 'Error'; });
            return;
        }

        // Payment change
        const payBtn = e.target.closest('.dropdown-item[data-type="payment"]');
        if (payBtn) {
            e.preventDefault();
            const orderId = payBtn.dataset.orderId;
            const newPay = payBtn.dataset.paymentStatus;
            const dropdown = payBtn.closest('.status-dropdown');
            const badgeEl = dropdown.querySelector('[data-toggle-dropdown]');

            badgeEl.innerHTML = '<span class="spinner-border spinner-border-sm" style="width:12px;height:12px;"></span>';
            payBtn.closest('.status-dropdown-menu').classList.remove('show');

            fetch('/admin/orders/' + orderId + '/payment', {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ payment_status: newPay })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const p = payMap[data.payment_status] || payMap['unpaid'];
                    badgeEl.style.background = p.bg;
                    badgeEl.style.color = p.color;
                    badgeEl.innerHTML = p.label + ' <i class="bi bi-chevron-down" style="font-size:0.55rem;margin-left:2px;"></i>';
                    dropdown.querySelectorAll('.dropdown-item[data-type="payment"]').forEach(btn => {
                        btn.classList.toggle('active', btn.dataset.paymentStatus === data.payment_status);
                    });
                } else {
                    badgeEl.innerHTML = 'Error';
                }
            })
            .catch(() => { badgeEl.innerHTML = 'Error'; });
            return;
        }
    });
})();
</script>
@endpush
@endsection
