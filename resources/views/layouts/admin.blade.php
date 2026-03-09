<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - CanteenNet Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* ── 60/30/10 — White / Yellow / Orange ── */
        :root {
            --cn-primary: #FF6F00;
            --cn-primary-dark: #E65100;
            --cn-primary-light: #FF8F00;
            --cn-accent: #FFC107;
            --cn-yellow: #FFD54F;
            --cn-yellow-light: #FFECB3;
            --cn-yellow-bg: #FFF8E1;
            --cn-light: #fafafa;
            --cn-white: #ffffff;
            --sidebar-bg: #111111;
            --sidebar-active: rgba(255,111,0,0.12);
        }
        body {
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background: var(--cn-light);
            min-height: 100vh;
            position: relative;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: transform 0.3s;
            box-shadow: 4px 0 30px rgba(0,0,0,0.12);
            display: flex;
            flex-direction: column;
        }
        .sidebar .brand {
            padding: 1.5rem 1.3rem 1.2rem;
            color: #fff;
            font-size: 1.3rem;
            font-weight: 800;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            letter-spacing: -0.5px;
        }
        .sidebar .brand i {
            color: var(--cn-primary);
            font-size: 1.4rem;
        }
        .sidebar .brand small {
            font-weight: 400;
            color: rgba(255,255,255,0.35);
        }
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
            border-left-color: rgba(255,111,0,0.35);
        }
        .sidebar .nav-link.active {
            background: var(--sidebar-active);
            color: #fff;
            border-left-color: var(--cn-primary);
            font-weight: 600;
        }
        .sidebar .nav-link.active i { color: var(--cn-primary); }
        .sidebar .nav-link i { width: 22px; font-size: 1rem; text-align: center; }

        /* ── Main Content ── */
        .main-content {
            margin-left: 260px;
            padding: 1.5rem 2rem 2rem;
            position: relative;
            z-index: 1;
        }

        /* ── Top Bar ── */
        .admin-topbar {
            background: var(--cn-white);
            border: 1px solid #eee;
            border-radius: 16px;
            padding: 0.9rem 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        }
        .admin-topbar h4 {
            font-weight: 800;
            font-size: 1.15rem;
            color: #1a1a1a;
            margin: 0;
        }
        .admin-topbar .user-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--cn-yellow-bg);
            border: 1px solid var(--cn-yellow-light);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #555;
        }
        .admin-topbar .user-badge i {
            color: var(--cn-primary);
            font-size: 1.1rem;
        }

        /* ── Glass / White Cards ── */
        .admin-card {
            background: var(--cn-white);
            border: 1px solid #eee;
            border-radius: 20px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.04);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .admin-card:hover {
            box-shadow: 0 6px 28px rgba(0,0,0,0.07);
        }

        /* ── Stat Cards ── */
        .stat-card {
            background: var(--cn-white);
            border: 1px solid #eee;
            border-radius: 18px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 16px rgba(0,0,0,0.04);
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px;
            height: 100%;
            background: var(--cn-primary);
            border-radius: 4px 0 0 4px;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
        }
        .stat-card .stat-icon {
            width: 48px; height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        /* ── Table Glass ── */
        .table-glass {
            background: var(--cn-white);
            border: 1px solid #eee;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 2px 16px rgba(0,0,0,0.04);
        }
        .table-glass .table { margin-bottom: 0; }
        .table-glass .table thead {
            background: var(--cn-yellow-bg);
        }
        .table-glass .table thead th {
            font-weight: 700;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #888;
            border-bottom: 1px solid var(--cn-yellow-light);
            padding: 0.85rem 1rem;
        }
        .table-glass .table tbody td {
            padding: 0.8rem 1rem;
            font-size: 0.88rem;
            color: #444;
            border-bottom: 1px solid #f5f5f5;
            vertical-align: middle;
        }
        .table-glass .table tbody tr:hover {
            background: var(--cn-yellow-bg);
        }
        .table-glass .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* ── Buttons ── */
        .btn-primary {
            background: linear-gradient(135deg, var(--cn-primary-light), var(--cn-primary));
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.88rem;
            padding: 0.55rem 1.2rem;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 18px rgba(255,111,0,0.3);
            background: linear-gradient(135deg, var(--cn-primary), var(--cn-primary-dark));
        }
        .btn-outline-primary {
            color: var(--cn-primary);
            border-color: var(--cn-primary);
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.82rem;
        }
        .btn-outline-primary:hover {
            background: var(--cn-primary);
            border-color: var(--cn-primary);
            box-shadow: 0 4px 12px rgba(255,111,0,0.2);
        }
        .btn-outline-danger {
            border-radius: 10px;
            font-size: 0.82rem;
        }
        .btn-outline-secondary {
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 500;
        }

        /* ── Badges ── */
        .badge {
            font-weight: 600;
            font-size: 0.72rem;
            padding: 0.35em 0.75em;
            border-radius: 8px;
        }

        /* ── Alerts ── */
        .alert {
            border-radius: 14px;
            border: none;
            font-size: 0.88rem;
            font-weight: 500;
        }
        .alert-success {
            background: rgba(45,106,79,0.1);
            color: #2d6a4f;
        }
        .alert-danger {
            background: rgba(220,47,2,0.1);
            color: #dc2f02;
        }

        /* ── Forms ── */
        .admin-card .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #444;
        }
        .admin-card .form-control,
        .admin-card .form-select {
            background: #f8f8f8;
            border: 1.5px solid #eee;
            border-radius: 12px;
            padding: 0.7rem 1rem;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        .admin-card .form-control:focus,
        .admin-card .form-select:focus {
            background: #fff;
            border-color: var(--cn-yellow);
            box-shadow: 0 0 0 3px rgba(255,193,7,0.12);
        }
        .admin-card .form-check-input:checked {
            background-color: var(--cn-primary);
            border-color: var(--cn-primary);
        }

        /* ── Card Header ── */
        .card-header-glass {
            background: var(--cn-yellow-bg);
            border-bottom: 1px solid var(--cn-yellow-light);
            padding: 1rem 1.5rem;
        }
        .card-header-glass h5 {
            font-weight: 700;
            font-size: 1rem;
            color: #1a1a1a;
            margin: 0;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 1rem; }
            .admin-topbar { border-radius: 12px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <i class="bi bi-shop"></i> CanteenNet
            <small class="d-block" style="font-size:0.7rem;color:rgba(255,255,255,0.4);">Admin Panel</small>
        </div>
        <nav class="nav flex-column mt-2">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}" href="{{ route('admin.categories') }}">
                <i class="bi bi-tags"></i> Kategori
            </a>
            <a class="nav-link {{ request()->routeIs('admin.menus*') ? 'active' : '' }}" href="{{ route('admin.menus') }}">
                <i class="bi bi-book"></i> Menu
            </a>
            <a class="nav-link {{ request()->routeIs('admin.stores*') ? 'active' : '' }}" href="{{ route('admin.stores') }}">
                <i class="bi bi-shop-window"></i> Toko/Kantin
            </a>
            <a class="nav-link {{ request()->routeIs('admin.sellers*') ? 'active' : '' }}" href="{{ route('admin.sellers') }}">
                <i class="bi bi-people"></i> Penjual
            </a>
            <a class="nav-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}" href="{{ route('admin.orders') }}">
                <i class="bi bi-receipt"></i> Pesanan
            </a>
            <a class="nav-link {{ request()->routeIs('admin.topups*') ? 'active' : '' }}" href="{{ route('admin.topups') }}">
                <i class="bi bi-wallet2"></i> Top-Up
                @php $pendingTopups = \App\Models\TopupRequest::where('status','pending')->count(); @endphp
                @if($pendingTopups > 0)
                    <span class="badge ms-auto" style="background:var(--cn-primary);color:#fff;font-size:0.65rem;border-radius:50%;width:20px;height:20px;display:inline-flex;align-items:center;justify-content:center;">{{ $pendingTopups }}</span>
                @endif
            </a>
            <a class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}">
                <i class="bi bi-bar-chart"></i> Laporan
            </a>
            <hr style="border-color: rgba(255,255,255,0.06); margin: 0.5rem 1.2rem;">
            <a class="nav-link" href="#" onclick="event.preventDefault();document.getElementById('admin-logout').submit();">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
            <form id="admin-logout" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </nav>
    </aside>

    {{-- Main Content --}}
    <div class="main-content">
        {{-- Top Bar --}}
        <div class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <h4>@yield('title', 'Dashboard')</h4>
            </div>
            <div class="user-badge">
                <i class="bi bi-person-circle"></i>
                {{ auth()->user()->name }}
            </div>
        </div>

        {{-- Flash --}}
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
