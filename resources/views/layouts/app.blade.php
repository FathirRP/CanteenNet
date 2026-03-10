<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CanteenNet') - CanteenNet</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* ═══════════════════════════════════════════
           60/30/10 — Pangeran Biru Color Palette
           60% White  : #FFFFFF, #F8FAFC, #F0F5FF
           30% Blue   : #1A56DB, #2563EB, #3B82F6
           10% Gold   : #FBBF24, #F59E0B, #60A5FA
        ═══════════════════════════════════════════ */
        :root {
            --cn-primary: #1A56DB;
            --cn-primary-dark: #1E3A8A;
            --cn-primary-light: #3B82F6;
            --cn-secondary: #0F172A;
            --cn-accent: #FBBF24;
            --cn-accent-dark: #F59E0B;
            --cn-light: #F0F5FF;
            --cn-blue-bg: #EFF6FF;
            --cn-blue-border: #DBEAFE;
            --cn-success: #059669;
            --cn-white: #FFFFFF;
        }
        body {
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--cn-light);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.4rem;
            color: var(--cn-primary) !important;
            letter-spacing: -0.5px;
        }
        .navbar {
            background-color: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            box-shadow: 0 2px 16px rgba(26,86,219,0.06);
            border-bottom: 1px solid var(--cn-blue-border);
        }
        .navbar .nav-link {
            font-weight: 500;
            font-size: 0.92rem;
            transition: color 0.2s;
            color: #475569;
        }
        .navbar .nav-link:hover {
            color: var(--cn-primary) !important;
        }
        .navbar .nav-link.active {
            color: var(--cn-primary) !important;
            font-weight: 600;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--cn-primary-light), var(--cn-primary));
            border: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--cn-primary), var(--cn-primary-dark));
            transform: translateY(-1px);
            box-shadow: 0 4px 18px rgba(26,86,219,0.3);
        }
        .btn-outline-primary {
            color: var(--cn-primary);
            border-color: var(--cn-primary);
            border-radius: 12px;
            font-weight: 600;
        }
        .btn-outline-primary:hover {
            background-color: var(--cn-primary);
            border-color: var(--cn-primary);
            box-shadow: 0 4px 12px rgba(26,86,219,0.2);
        }
        .badge-status {
            font-size: 0.75rem;
            padding: 0.35em 0.65em;
        }
        /* --- Glass Card --- */
        .card, .glass-card {
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--cn-blue-border);
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(26,86,219,0.05);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            overflow: hidden;
        }
        .card:hover, .glass-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 32px rgba(26,86,219,0.10);
        }
        .card-menu .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        /* --- Glass Table --- */
        .glass-table {
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--cn-blue-border);
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(26,86,219,0.05);
            overflow: hidden;
        }
        .glass-table .table {
            margin-bottom: 0;
        }
        .glass-table .table thead th {
            background: var(--cn-blue-bg);
            border-bottom: 1px solid var(--cn-blue-border);
            font-weight: 700;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            color: #475569;
            padding: 0.85rem 1rem;
        }
        .glass-table .table tbody td {
            padding: 0.8rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid rgba(26,86,219,0.04);
            font-size: 0.88rem;
            color: #444;
        }
        .glass-table .table tbody tr:hover {
            background: rgba(26,86,219,0.02);
        }
        .glass-table .table tfoot td {
            padding: 0.85rem 1rem;
        }

        /* --- Glass Header --- */
        .card-header-glass {
            background: var(--cn-blue-bg);
            border-bottom: 1px solid var(--cn-blue-border);
            padding: 1rem 1.2rem;
        }
        .card-header-glass h5 {
            margin: 0;
            font-weight: 700;
            font-size: 1rem;
            color: #1a1a1a;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--cn-primary-dark) 0%, var(--cn-primary) 100%);
            color: white;
            padding: 5rem 0;
        }
        .footer {
            background: #0F172A;
            color: #94a3b8;
            padding: 2.5rem 0;
            margin-top: auto;
        }
        .footer strong {
            color: #fff;
        }
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -10px;
            background: linear-gradient(135deg, var(--cn-accent), var(--cn-accent-dark));
            color: #1a1a1a;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }
        .stat-card {
            border-left: 4px solid var(--cn-primary);
            border-radius: 0.5rem;
        }
        .stat-card .stat-icon {
            font-size: 2rem;
            color: var(--cn-primary);
        }
        .price-tag {
            color: var(--cn-primary);
            font-weight: 700;
            font-size: 1.1rem;
        }
        .category-pill {
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(8px);
            border: 1px solid var(--cn-blue-border);
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            text-decoration: none;
            color: #475569;
            font-weight: 600;
            font-size: 0.88rem;
            transition: all 0.25s ease;
            box-shadow: 0 2px 8px rgba(26,86,219,0.04);
        }
        .category-pill:hover {
            background: var(--cn-blue-bg);
            border-color: rgba(26,86,219,0.2);
            color: var(--cn-primary);
            box-shadow: 0 4px 12px rgba(26,86,219,0.08);
        }
        .category-pill.active {
            background: linear-gradient(135deg, var(--cn-primary-light), var(--cn-primary));
            border-color: transparent;
            color: white;
            box-shadow: 0 4px 16px rgba(26,86,219,0.25);
        }
        .menu-placeholder {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, var(--cn-primary-light) 0%, var(--cn-primary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }
        /* --- Glass Breadcrumb --- */
        .breadcrumb {
            background: rgba(255,255,255,0.55);
            backdrop-filter: blur(8px);
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            border: 1px solid var(--cn-blue-border);
            font-size: 0.85rem;
        }
        .breadcrumb-item a {
            color: var(--cn-primary);
            text-decoration: none;
            font-weight: 500;
        }
        .breadcrumb-item.active {
            color: #888;
        }
        /* --- Glass Badge --- */
        .badge-glass {
            background: rgba(26,86,219,0.1);
            color: var(--cn-primary);
            font-weight: 600;
            font-size: 0.78rem;
            padding: 0.35em 0.7em;
            border-radius: 8px;
        }
        /* --- Form Inputs Glass --- */
        .form-control, .form-select {
            border-radius: 12px;
            border: 1px solid var(--cn-blue-border);
            background: rgba(255,255,255,0.7);
            font-size: 0.9rem;
            padding: 0.6rem 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: rgba(26,86,219,0.4);
            box-shadow: 0 0 0 3px rgba(26,86,219,0.08);
            background: rgba(255,255,255,0.92);
        }
        /* --- Glass Alert --- */
        .alert {
            border-radius: 14px;
            border: none;
            backdrop-filter: blur(8px);
        }
        .alert-success {
            background: rgba(5,150,105,0.1);
            color: #059669;
        }
        .alert-danger {
            background: rgba(220,38,38,0.1);
            color: #dc2626;
        }
        /* --- Page Title --- */
        .page-title {
            font-weight: 800;
            color: #1a1a1a;
            letter-spacing: -0.5px;
        }
        .page-title i {
            color: var(--cn-primary);
        }
        /* --- Dropdown Glass --- */
        .dropdown-menu {
            border-radius: 14px;
            border: 1px solid var(--cn-blue-border);
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(16px);
            box-shadow: 0 8px 32px rgba(26,86,219,0.1);
        }
        /* --- Mobile Responsive Enhancements --- */
        @media (max-width: 991.98px) {
            .navbar-brand { font-size: 1.2rem; }
        }
        @media (max-width: 767.98px) {
            .container { padding-left: 1rem; padding-right: 1rem; }
            .card, .glass-card { border-radius: 14px; }
            .glass-table { border-radius: 14px; }
            .page-title { font-size: 1.3rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-shop"></i> CanteenNet
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('menu.*') ? 'active fw-semibold' : '' }}" href="{{ route('menu.index') }}">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('canteen.*') ? 'active fw-semibold' : '' }}" href="{{ route('canteen.index') }}">Kantin</a>
                    </li>
                    @auth
                        @if(auth()->user()->role === 'customer')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('orders.*') ? 'active fw-semibold' : '' }}" href="{{ route('orders.index') }}">Pesanan Saya</a>
                            </li>
                        @endif
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.dashboard') }}">Admin Panel</a>
                            </li>
                        @endif
                        @if(auth()->user()->isSeller())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('seller.*') ? 'active fw-semibold' : '' }}" href="{{ route('seller.dashboard') }}">Panel Penjual</a>
                            </li>
                        @endif
                    @endauth
                </ul>
                <ul class="navbar-nav">
                    @auth
                        @if(auth()->user()->role === 'customer')
                            <li class="nav-item me-2">
                                <a class="nav-link d-flex align-items-center gap-1" href="{{ route('balance.index') }}" style="font-size:0.85rem;background:var(--cn-blue-bg);padding:0.35rem 0.8rem;border-radius:50px;border:1px solid var(--cn-blue-border);">
                                    <i class="bi bi-wallet2" style="color:var(--cn-primary);"></i>
                                    <span style="font-weight:700;color:var(--cn-primary);">Rp {{ number_format(auth()->user()->balance, 0, ',', '.') }}</span>
                                </a>
                            </li>
                            <li class="nav-item me-3">
                                <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                                    <i class="bi bi-cart3 fs-5"></i>
                                    @php $cartCount = count(session('cart', [])); @endphp
                                    @if($cartCount > 0)
                                        <span class="cart-badge">{{ $cartCount }}</span>
                                    @endif
                                </a>
                            </li>
                        @endif
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><span class="dropdown-item-text text-muted small">{{ auth()->user()->email }}</span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm ms-2 mt-1" href="{{ route('register') }}">Daftar</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    {{-- Flash Messages --}}
    <div class="container mt-3">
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
    </div>

    {{-- Main Content --}}
    <main class="flex-grow-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer">
        <div class="container text-center">
            <p class="mb-1"><i class="bi bi-shop"></i> <strong>CanteenNet</strong></p>
            <p class="mb-0 small">&copy; {{ date('Y') }} CanteenNet - Sistem Pemesanan Kantin Online</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
