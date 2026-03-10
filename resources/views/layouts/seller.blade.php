<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Seller') - CanteenNet Seller</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* ═══════════════════════════════════════════
           60/30/10 — Pangeran Biru Seller Panel
           60% White  : #FFFFFF, #F8FAFC, #F0F5FF
           30% Blue   : #1A56DB, #2563EB, #3B82F6
           10% Gold   : #FBBF24, #F59E0B
        ═══════════════════════════════════════════ */
        :root {
            --cn-primary: #1A56DB;
            --cn-primary-dark: #1E3A8A;
            --cn-primary-light: #3B82F6;
            --cn-accent: #FBBF24;
            --cn-accent-dark: #F59E0B;
            --cn-blue-bg: #EFF6FF;
            --cn-blue-border: #DBEAFE;
            --cn-blue-light: #BFDBFE;
            --cn-light: #F0F5FF;
            --cn-white: #ffffff;
            --sidebar-bg: #0F172A;
            --sidebar-active: rgba(26,86,219,0.15);
        }
        body {
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background: var(--cn-light);
            min-height: 100vh;
        }
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: transform 0.3s cubic-bezier(.4,0,.2,1);
            box-shadow: 4px 0 30px rgba(15,23,42,0.15);
            display: flex;
            flex-direction: column;
        }
        .sidebar .brand {
            padding: 1.5rem 1.3rem 1.2rem;
            color: #fff;
            font-size: 1.3rem;
            font-weight: 800;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .sidebar .brand i { color: var(--cn-primary-light); font-size: 1.4rem; }
        .sidebar .brand small { font-weight: 400; color: rgba(255,255,255,0.35); }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.5);
            padding: 0.7rem 1.3rem;
            border-radius: 0;
            transition: all 0.25s;
            font-weight: 500;
            font-size: 0.88rem;
            border-left: 3px solid transparent;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.04);
            color: rgba(255,255,255,0.9);
            border-left-color: rgba(59,130,246,0.5);
        }
        .sidebar .nav-link.active {
            background: var(--sidebar-active);
            color: #fff;
            border-left-color: var(--cn-primary-light);
            font-weight: 600;
        }
        .sidebar .nav-link.active i { color: var(--cn-primary-light); }
        .sidebar .nav-link i { width: 22px; font-size: 1rem; text-align: center; }
        .main-content {
            margin-left: 260px;
            padding: 1.5rem 2rem 2rem;
        }
        .seller-topbar {
            background: var(--cn-white);
            border: 1px solid var(--cn-blue-border);
            border-radius: 16px;
            padding: 0.9rem 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px rgba(26,86,219,0.04);
        }
        .seller-topbar h4 { font-weight: 800; font-size: 1.15rem; color: #1a1a1a; margin: 0; }
        .seller-topbar .user-badge {
            display: flex; align-items: center; gap: 8px;
            background: var(--cn-blue-bg); border: 1px solid var(--cn-blue-border);
            padding: 6px 16px; border-radius: 50px; font-size: 0.82rem; font-weight: 600; color: #475569;
        }
        .seller-topbar .user-badge i { color: var(--cn-primary); font-size: 1.1rem; }
        .admin-card {
            background: var(--cn-white); border: 1px solid var(--cn-blue-border); border-radius: 20px;
            box-shadow: 0 2px 16px rgba(26,86,219,0.04); transition: transform 0.2s, box-shadow 0.2s;
        }
        .admin-card:hover { box-shadow: 0 6px 28px rgba(26,86,219,0.07); }
        .stat-card-new {
            background: #fff; border: 1px solid var(--cn-blue-border); border-radius: 18px;
            padding: 1.3rem 1.4rem; position: relative; overflow: hidden;
            box-shadow: 0 2px 16px rgba(26,86,219,0.04); transition: all 0.3s;
        }
        .stat-card-new:hover { transform: translateY(-3px); box-shadow: 0 8px 32px rgba(26,86,219,0.08); }
        .stat-card-new .stat-icon-box {
            width: 50px; height: 50px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;
        }
        .stat-card-new .stat-label { font-size: 0.78rem; color: #94a3b8; font-weight: 500; margin-bottom: 2px; }
        .stat-card-new .stat-value { font-size: 1.5rem; font-weight: 800; color: #1a1a1a; line-height: 1.2; }
        .stat-card-new .stat-stripe { position: absolute; bottom: 0; left: 0; width: 100%; height: 3px; }
        .icon-orange { background: var(--cn-blue-bg); color: var(--cn-primary); }
        .icon-yellow { background: #FFFBEB; color: #F59E0B; }
        .icon-green  { background: #ECFDF5; color: #059669; }
        .icon-blue   { background: #EFF6FF; color: #2563EB; }
        .icon-purple { background: #F5F3FF; color: #7C3AED; }
        .icon-red    { background: #FEF2F2; color: #DC2626; }
        .table-glass {
            background: var(--cn-white); border: 1px solid var(--cn-blue-border); border-radius: 20px;
            overflow: hidden; box-shadow: 0 2px 16px rgba(26,86,219,0.04);
        }
        .table-glass .table { margin-bottom: 0; }
        .table-glass .table thead { background: var(--cn-blue-bg); }
        .table-glass .table thead th {
            font-weight: 700; font-size: 0.78rem; text-transform: uppercase;
            letter-spacing: 0.5px; color: #64748b; border-bottom: 1px solid var(--cn-blue-border); padding: 0.85rem 1rem;
        }
        .table-glass .table tbody td {
            padding: 0.8rem 1rem; font-size: 0.88rem; color: #444;
            border-bottom: 1px solid #f1f5f9; vertical-align: middle;
        }
        .table-glass .table tbody tr:hover { background: var(--cn-blue-bg); }
        .btn-primary {
            background: linear-gradient(135deg, var(--cn-primary-light), var(--cn-primary));
            border: none; border-radius: 12px; font-weight: 600; font-size: 0.88rem;
            padding: 0.55rem 1.2rem; transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-1px); box-shadow: 0 4px 18px rgba(26,86,219,0.3);
            background: linear-gradient(135deg, var(--cn-primary), var(--cn-primary-dark));
        }
        .btn-outline-primary { color: var(--cn-primary); border-color: var(--cn-primary); border-radius: 10px; font-weight: 600; font-size: 0.82rem; }
        .btn-outline-primary:hover { background: var(--cn-primary); border-color: var(--cn-primary); box-shadow: 0 4px 12px rgba(26,86,219,0.2); }
        .badge { font-weight: 600; font-size: 0.72rem; padding: 0.35em 0.75em; border-radius: 8px; }
        .alert { border-radius: 14px; border: none; font-size: 0.88rem; font-weight: 500; }
        .alert-success { background: rgba(5,150,105,0.1); color: #059669; }
        .alert-danger { background: rgba(220,38,38,0.1); color: #dc2626; }
        .admin-card .form-label { font-weight: 600; font-size: 0.85rem; color: #444; }
        .admin-card .form-control, .admin-card .form-select {
            background: #f8fafc; border: 1.5px solid var(--cn-blue-border); border-radius: 12px;
            padding: 0.7rem 1rem; font-size: 0.9rem; transition: all 0.3s;
        }
        .admin-card .form-control:focus, .admin-card .form-select:focus {
            background: #fff; border-color: var(--cn-primary-light); box-shadow: 0 0 0 3px rgba(26,86,219,0.08);
        }
        .admin-card .form-check-input:checked { background-color: var(--cn-primary); border-color: var(--cn-primary); }
        .card-header-glass {
            background: var(--cn-blue-bg); border-bottom: 1px solid var(--cn-blue-border); padding: 1rem 1.5rem;
        }
        .card-header-glass h5 { font-weight: 700; font-size: 1rem; color: #1a1a1a; margin: 0; }

        /* ── Sidebar Overlay (Mobile) ── */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,23,42,0.5);
            z-index: 999;
            backdrop-filter: blur(4px);
        }
        .sidebar-overlay.show { display: block; }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 1rem; }
            .seller-topbar { border-radius: 12px; padding: 0.75rem 1rem; }
            .seller-topbar .user-badge { padding: 4px 10px; font-size: 0.75rem; }
        }
        @media (max-width: 575.98px) {
            .main-content { padding: 0.75rem; }
            .seller-topbar h4 { font-size: 1rem; }
            .table-glass { border-radius: 14px; }
            .admin-card { border-radius: 16px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Sidebar Overlay (Mobile) --}}
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="document.getElementById('sidebar').classList.remove('show');this.classList.remove('show');"></div>

    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <i class="bi bi-shop"></i> CanteenNet
            <small class="d-block" style="font-size:0.7rem;color:rgba(255,255,255,0.4);">Panel Penjual</small>
        </div>
        <nav class="nav flex-column mt-2">
            <a class="nav-link {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}" href="{{ route('seller.dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('seller.products*') ? 'active' : '' }}" href="{{ route('seller.products') }}">
                <i class="bi bi-box-seam"></i> Produk
            </a>
            <a class="nav-link {{ request()->routeIs('seller.orders*') ? 'active' : '' }}" href="{{ route('seller.orders') }}">
                <i class="bi bi-receipt"></i> Pesanan
                @php
                    $storeMenuIds = \App\Models\Menu::where('store_id', auth()->user()->store_id)->pluck('id');
                    $pendingOrders = \App\Models\Order::whereNotIn('status', ['completed', 'cancelled'])
                        ->whereHas('items', fn($q) => $q->whereIn('menu_id', $storeMenuIds)->whereNotIn('status', ['completed', 'cancelled']))
                        ->count();
                @endphp
                <span class="badge ms-auto" id="sidebarPendingBadge" style="background:var(--cn-accent);color:#1a1a1a;font-size:0.65rem;border-radius:50%;width:20px;height:20px;align-items:center;justify-content:center;{{ $pendingOrders > 0 ? 'display:inline-flex;' : 'display:none;' }}">{{ $pendingOrders }}</span>
            </a>
            <a class="nav-link {{ request()->routeIs('seller.reports') ? 'active' : '' }}" href="{{ route('seller.reports') }}">
                <i class="bi bi-bar-chart"></i> Laporan Penjualan
            </a>
            <a class="nav-link {{ request()->routeIs('seller.finance') ? 'active' : '' }}" href="{{ route('seller.finance') }}">
                <i class="bi bi-cash-stack"></i> Keuangan
            </a>
            <a class="nav-link {{ request()->routeIs('seller.profile') ? 'active' : '' }}" href="{{ route('seller.profile') }}">
                <i class="bi bi-shop-window"></i> Profil Toko
            </a>
            <hr style="border-color: rgba(255,255,255,0.06); margin: 0.5rem 1.2rem;">
            <a class="nav-link" href="#" onclick="event.preventDefault();document.getElementById('seller-logout').submit();">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
            <form id="seller-logout" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </nav>
    </aside>

    <div class="main-content">
        <div class="seller-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('show');document.getElementById('sidebarOverlay').classList.toggle('show');">
                    <i class="bi bi-list"></i>
                </button>
                <h4>@yield('title', 'Dashboard')</h4>
            </div>
            <div class="user-badge">
                <i class="bi bi-person-circle"></i>
                {{ auth()->user()->name }}
                @if(auth()->user()->store)
                    <span style="color:#94a3b8;">|</span>
                    <i class="bi bi-shop" style="font-size:0.85rem;"></i>
                    {{ auth()->user()->store->name }}
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
