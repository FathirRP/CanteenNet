@extends('layouts.app')

@section('title', 'Menu')

@push('styles')
<style>
    body { background: #fafafa !important; }

    /* ── Page Wrapper ── */
    .menu-page-wrap {
        position: relative;
        overflow: hidden;
        min-height: 100vh;
    }

    /* ── Ambient Glows ── */
    .ambient-glow {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        pointer-events: none;
        z-index: 0;
    }
    .glow-1 {
        width: 550px; height: 550px;
        top: -12%; left: -8%;
        background: radial-gradient(circle, rgba(26,86,219,0.16) 0%, transparent 70%);
    }
    .glow-2 {
        width: 450px; height: 450px;
        top: 30%; right: -6%;
        background: radial-gradient(circle, rgba(255,213,79,0.18) 0%, transparent 70%);
    }
    .glow-3 {
        width: 350px; height: 350px;
        bottom: 8%; left: 25%;
        background: radial-gradient(circle, rgba(255,143,0,0.07) 0%, transparent 70%);
    }

    /* ── Floating Leaves ── */
    .leaf {
        position: absolute;
        z-index: 1;
        opacity: 0.2;
        pointer-events: none;
        font-size: 2rem;
        color: #60A5FA;
        animation: leafDrift 6s ease-in-out infinite;
    }
    .leaf-1 { top: 6%; right: 5%; animation-delay: 0s; font-size: 2.2rem; }
    .leaf-2 { top: 40%; left: 3%; animation-delay: 1.5s; font-size: 1.6rem; opacity: 0.12; }
    .leaf-3 { bottom: 15%; right: 8%; animation-delay: 3s; font-size: 1.3rem; opacity: 0.15; }
    @keyframes leafDrift {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-12px) rotate(6deg); }
    }

    /* ── Hero Section (Light & Warm) ── */
    .menu-hero {
        position: relative;
        z-index: 2;
        padding: 2.5rem 0 3.5rem;
    }
    .hero-glass {
        background: #ffffff;
        border: 1px solid #DBEAFE;
        border-radius: 28px;
        padding: 2.5rem 2rem;
        position: relative;
        overflow: visible;
        box-shadow: 0 8px 40px rgba(26,86,219,0.10), 0 2px 12px rgba(0,0,0,0.04);
        text-align: center;
    }

    /* ── Live Search Results ── */
    #liveSearchResults .ls-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0.65rem 1rem;
        text-decoration: none;
        color: #1a1a1a;
        transition: background 0.15s;
        border-bottom: 1px solid #f1f5f9;
    }
    #liveSearchResults .ls-item:last-child { border-bottom: none; }
    #liveSearchResults .ls-item:hover { background: #EFF6FF; }
    #liveSearchResults .ls-item img {
        width: 42px; height: 42px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
    }
    #liveSearchResults .ls-item .ls-placeholder {
        width: 42px; height: 42px;
        border-radius: 10px;
        background: linear-gradient(135deg,#93C5FD,#2563EB);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1rem;
        flex-shrink: 0;
    }
    #liveSearchResults .ls-info { flex: 1; text-align: left; }
    #liveSearchResults .ls-info .ls-name { font-weight: 600; font-size: 0.88rem; }
    #liveSearchResults .ls-info .ls-meta { font-size: 0.75rem; color: #999; }
    #liveSearchResults .ls-price { font-weight: 700; font-size: 0.85rem; color: #1A56DB; white-space: nowrap; }
    .hero-glass::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, #93C5FD, #2563EB, #93C5FD, transparent);
    }
    .hero-glass::after {
        content: '';
        position: absolute;
        top: -80px; right: -80px;
        width: 250px; height: 250px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255,236,179,0.35) 0%, transparent 70%);
        pointer-events: none;
    }
    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #EFF6FF;
        color: #1A56DB;
        font-weight: 700;
        font-size: 0.78rem;
        padding: 6px 14px;
        border-radius: 50px;
        border: 1px solid #DBEAFE;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        margin-bottom: 1rem;
    }
    .hero-badge i { font-size: 0.9rem; }
    .hero-title {
        font-size: 2.6rem;
        font-weight: 800;
        color: #1a1a1a;
        line-height: 1.15;
        letter-spacing: -0.8px;
        margin-bottom: 0.6rem;
    }
    .hero-title span {
        background: linear-gradient(135deg, #1A56DB, #1E3A8A);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .hero-desc {
        color: #777;
        font-size: 0.92rem;
        line-height: 1.6;
        max-width: 480px;
        margin: 0 auto 1.5rem;
    }

    /* ── Search Box (Warm) ── */
    .search-warm {
        background: #EFF6FF;
        border: 1.5px solid #DBEAFE;
        border-radius: 50px;
        padding: 0.35rem 0.4rem 0.35rem 1.2rem;
        width: 100%;
        max-width: 520px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        transition: all 0.3s;
    }
    .search-warm:focus-within {
        border-color: #93C5FD;
        box-shadow: 0 4px 20px rgba(26,86,219,0.18);
    }
    .search-warm i.search-icon {
        color: #FFB300;
        font-size: 1.05rem;
        flex-shrink: 0;
    }
    .search-warm input {
        background: transparent !important;
        border: none !important;
        color: #1a1a1a !important;
        font-size: 0.88rem;
        font-weight: 500;
        box-shadow: none !important;
        flex: 1;
        padding: 0.4rem 0.6rem;
    }
    .search-warm input::placeholder { color: #bbb; }
    .search-warm .btn-search {
        background: linear-gradient(135deg, #2563EB, #1A56DB);
        border: none;
        border-radius: 50px;
        color: #fff;
        padding: 0.5rem 1.4rem;
        font-weight: 700;
        font-size: 0.82rem;
        transition: all 0.25s;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .search-warm .btn-search:hover {
        box-shadow: 0 6px 20px rgba(26,86,219,0.35);
        transform: translateY(-1px);
    }

    /* ── Stats Strip ── */
    .stats-strip {
        display: flex;
        justify-content: center;
        gap: 2rem;
        margin-top: 1.5rem;
        flex-wrap: wrap;
    }
    .stat-item {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.8rem;
        color: #888;
        font-weight: 500;
    }
    .stat-item i { color: #FFB300; font-size: 0.9rem; }
    .stat-item strong { color: #1a1a1a; }

    /* ── Categories Section ── */
    .categories-section {
        position: relative;
        z-index: 2;
        margin-top: -1.5rem;
    }
    .categories-scroll {
        background: #ffffff;
        border: 1px solid #DBEAFE;
        border-radius: 50px;
        padding: 0.5rem 0.7rem;
        box-shadow: 0 4px 20px rgba(26,86,219,0.08), 0 2px 8px rgba(0,0,0,0.03);
        display: flex;
        gap: 0.4rem;
        overflow-x: auto;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .categories-scroll::-webkit-scrollbar { display: none; }
    .cat-chip {
        white-space: nowrap;
        padding: 0.42rem 1rem;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.8rem;
        background: transparent;
        color: #888;
        border: 1.5px solid transparent;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }
    .cat-chip:hover {
        background: #EFF6FF;
        color: #1A56DB;
        border-color: #DBEAFE;
    }
    .cat-chip.active {
        background: linear-gradient(135deg, #2563EB, #1A56DB);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 4px 14px rgba(26,86,219,0.25);
    }
    .cat-chip .cat-count {
        background: rgba(0,0,0,0.06);
        padding: 0.1rem 0.45rem;
        border-radius: 50px;
        font-size: 0.68rem;
        font-weight: 700;
    }
    .cat-chip.active .cat-count {
        background: rgba(255,255,255,0.25);
    }

    /* ── Results Bar ── */
    .results-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.2rem;
    }
    .results-bar .count {
        font-size: 0.84rem;
        color: #888;
        font-weight: 500;
    }
    .results-bar .count strong {
        color: #1a1a1a;
    }
    .results-bar .view-toggle {
        display: flex;
        gap: 0.3rem;
    }
    .results-bar .view-toggle button {
        background: #fff;
        border: 1px solid #DBEAFE;
        border-radius: 10px;
        padding: 0.35rem 0.6rem;
        color: #bbb;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s;
    }
    .results-bar .view-toggle button.active,
    .results-bar .view-toggle button:hover {
        background: #EFF6FF;
        color: #1A56DB;
        border-color: #93C5FD;
    }

    /* ── Menu Card (Warm Style) ── */
    .menu-card {
        background: #ffffff;
        border: 1px solid #DBEAFE;
        border-radius: 22px;
        overflow: hidden;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 8px rgba(26,86,219,0.06);
    }
    .menu-card:hover {
        border-color: #93C5FD;
        transform: translateY(-6px);
        box-shadow: 0 16px 48px rgba(26,86,219,0.15);
    }
    .menu-card .img-wrapper {
        position: relative;
        overflow: hidden;
        height: 200px;
    }
    .menu-card .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .menu-card:hover .img-wrapper img {
        transform: scale(1.08);
    }
    .menu-card .img-overlay {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 50%;
        background: linear-gradient(to top, rgba(0,0,0,0.25) 0%, transparent 100%);
        pointer-events: none;
    }
    .menu-card .price-float {
        position: absolute;
        bottom: 12px; right: 12px;
        background: #fff;
        padding: 0.3rem 0.75rem;
        border-radius: 50px;
        font-weight: 800;
        font-size: 0.85rem;
        color: #1A56DB;
        box-shadow: 0 2px 12px rgba(0,0,0,0.1);
        z-index: 2;
    }
    .menu-card .cat-float {
        position: absolute;
        top: 12px; left: 12px;
        background: #EFF6FF;
        border: 1px solid #DBEAFE;
        padding: 0.22rem 0.6rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.7rem;
        color: #1A56DB;
        z-index: 2;
    }
    .menu-card .store-float {
        position: absolute;
        top: 12px; right: 12px;
        background: rgba(255,255,255,0.92);
        padding: 0.22rem 0.6rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.66rem;
        color: #555;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 3px;
    }
    .menu-card .store-float i { color: #FFB300; font-size: 0.6rem; }
    .menu-card .unavailable-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.45);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 3;
    }
    .menu-card .unavailable-overlay span {
        background: rgba(220,47,2,0.9);
        color: #fff;
        padding: 0.4rem 1.2rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.82rem;
    }
    .menu-card .card-info {
        padding: 1rem 1.1rem 0.5rem;
        flex: 1;
    }
    .menu-card .card-info h6 {
        font-weight: 700;
        font-size: 0.92rem;
        color: #1a1a1a;
        margin-bottom: 4px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .menu-card .card-info .desc {
        color: #aaa;
        font-size: 0.76rem;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 0;
    }
    .menu-card .card-action {
        padding: 0 1.1rem 1.1rem;
        margin-top: auto;
    }
    .menu-card .btn-add-cart {
        width: 100%;
        border: none;
        border-radius: 50px;
        padding: 0.55rem;
        font-weight: 700;
        font-size: 0.8rem;
        background: linear-gradient(135deg, #2563EB, #1A56DB);
        color: #fff;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        cursor: pointer;
    }
    .menu-card .btn-add-cart:hover {
        box-shadow: 0 6px 20px rgba(26,86,219,0.3);
        transform: translateY(-2px);
    }

    /* ── Placeholder ── */
    .menu-card .img-placeholder {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, #93C5FD 0%, #60A5FA 40%, #2563EB 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,0.65);
        font-size: 3rem;
    }

    /* ── Empty State ── */
    .empty-state {
        text-align: center;
        padding: 4rem 1rem;
    }
    .empty-state .empty-icon {
        width: 100px; height: 100px;
        border-radius: 50%;
        background: #EFF6FF;
        border: 1px solid #DBEAFE;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }
    .empty-state .empty-icon i {
        font-size: 2.5rem;
        color: #FFB300;
    }
    .empty-state h5 {
        font-weight: 700;
        color: #555;
        margin-bottom: 0.5rem;
    }
    .empty-state p {
        color: #aaa;
        font-size: 0.88rem;
    }

    /* ── Pagination ── */
    .pagination { gap: 0.3rem; }
    .page-link {
        border-radius: 50px !important;
        border: 1px solid #DBEAFE !important;
        background: #fff !important;
        color: #888 !important;
        font-weight: 600;
        font-size: 0.84rem;
        padding: 0.42rem 0.85rem;
        transition: all 0.2s;
    }
    .page-link:hover {
        background: #EFF6FF !important;
        color: #1A56DB !important;
        border-color: #93C5FD !important;
    }
    .page-item.active .page-link {
        background: linear-gradient(135deg, #2563EB, #1A56DB) !important;
        border-color: transparent !important;
        color: #fff !important;
        box-shadow: 0 3px 12px rgba(26,86,219,0.25);
    }
    .page-item.disabled .page-link { opacity: 0.35; }

    /* ── Card Entrance Animation ── */
    .menu-card {
        animation: cardFadeUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    @keyframes cardFadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ── Responsive ── */
    @media (max-width: 991.98px) {
        .hero-title { font-size: 2rem; }
        .hero-glass { padding: 2rem 1.5rem; }
    }
    @media (max-width: 767.98px) {
        .hero-title { font-size: 1.6rem; }
        .hero-glass { padding: 1.5rem 1rem; border-radius: 20px; }
        .search-warm { max-width: 100%; }
        .stats-strip { gap: 1rem; }
        .stat-item { font-size: 0.72rem; }
    }
</style>
@endpush

@section('content')
<div class="menu-page-wrap">
    {{-- Ambient Glows --}}
    <div class="ambient-glow glow-1"></div>
    <div class="ambient-glow glow-2"></div>
    <div class="ambient-glow glow-3"></div>

    {{-- Floating Leaves --}}
    <div class="leaf leaf-1"><i class="bi bi-feather"></i></div>
    <div class="leaf leaf-2"><i class="bi bi-feather2"></i></div>
    <div class="leaf leaf-3"><i class="bi bi-feather"></i></div>

    {{-- ═══ Hero Section ═══ --}}
    <section class="menu-hero">
        <div class="container">
            <div class="hero-glass">
                <div class="hero-badge">
                    <i class="bi bi-book"></i> Daftar Menu Lengkap
                </div>
                <h1 class="hero-title">
                    Temukan <span>Menu Favorit</span> Kamu
                </h1>
                <p class="hero-desc">
                    Pilih dari berbagai makanan & minuman lezat yang tersedia di kantin. Pesan langsung dari HP-mu!
                </p>
                <form action="{{ route('menu.index') }}" method="GET" class="search-warm" id="searchForm">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" name="search" id="liveSearchInput" placeholder="Cari makanan, minuman..." value="{{ request('search') }}" autocomplete="off">
                    <button type="submit" class="btn-search">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </form>
                {{-- Live Search Dropdown --}}
                <div id="liveSearchResults" style="display:none;position:absolute;left:50%;transform:translateX(-50%);width:100%;max-width:520px;margin-top:4px;background:#fff;border:1px solid #DBEAFE;border-radius:16px;box-shadow:0 8px 32px rgba(26,86,219,0.12);z-index:100;max-height:360px;overflow-y:auto;"></div>
                <div class="stats-strip">
                    <div class="stat-item">
                        <i class="bi bi-grid-fill"></i>
                        <strong>{{ $menus->total() }}</strong> menu tersedia
                    </div>
                    <div class="stat-item">
                        <i class="bi bi-tags-fill"></i>
                        <strong>{{ $categories->count() }}</strong> kategori
                    </div>
                    <div class="stat-item">
                        <i class="bi bi-shop"></i>
                        <strong>{{ \App\Models\Store::where('is_active', true)->count() }}</strong> kantin
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══ Category Bar ═══ --}}
    <div class="container categories-section">
        <div class="categories-scroll">
            <a href="{{ route('menu.index', ['search' => request('search')]) }}" class="cat-chip {{ !request('category') ? 'active' : '' }}">
                <i class="bi bi-grid-3x3-gap"></i> Semua
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('menu.index', ['category' => $cat->slug, 'search' => request('search')]) }}"
                   class="cat-chip {{ request('category') == $cat->slug ? 'active' : '' }}">
                    {{ $cat->name }}
                    @if($cat->menus_count ?? false)
                        <span class="cat-count">{{ $cat->menus_count }}</span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>

    {{-- ═══ Menu Grid ═══ --}}
    <div class="container" style="position:relative;z-index:2;padding-top:2rem;padding-bottom:3rem;">
        @if($menus->count() > 0)
            <div class="results-bar">
                <div class="count">
                    Menampilkan <strong>{{ $menus->count() }}</strong> menu
                    @if(request('search'))
                        untuk "<strong>{{ request('search') }}</strong>"
                    @endif
                    @if(request('category'))
                        @php $activeCat = $categories->firstWhere('slug', request('category')); @endphp
                        @if($activeCat)
                            di <strong>{{ $activeCat->name }}</strong>
                        @endif
                    @endif
                </div>
            </div>

            <div class="row g-4">
                @foreach($menus as $idx => $menu)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="menu-card" style="animation-delay: {{ $idx * 0.06 }}s;">
                            <a href="{{ route('menu.show', $menu) }}" class="text-decoration-none">
                                <div class="img-wrapper">
                                    @if($menu->image)
                                        <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}">
                                    @else
                                        <div class="img-placeholder">
                                            <i class="bi bi-cup-hot"></i>
                                        </div>
                                    @endif
                                    <div class="img-overlay"></div>
                                    <span class="cat-float">{{ $menu->category->name }}</span>
                                    @if($menu->store)
                                        <span class="store-float"><i class="bi bi-shop"></i> {{ $menu->store->name }}</span>
                                    @endif
                                    <span class="price-float">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                    @if(!$menu->is_available)
                                        <div class="unavailable-overlay">
                                            <span><i class="bi bi-x-circle me-1"></i> Habis</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="card-info">
                                    <h6>{{ $menu->name }}</h6>
                                    @if($menu->description)
                                        <p class="desc">{{ $menu->description }}</p>
                                    @endif
                                </div>
                            </a>
                            @auth
                                @if(auth()->user()->role === 'customer' && $menu->is_available)
                                    <div class="card-action">
                                        <form action="{{ route('cart.add', $menu) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn-add-cart">
                                                <i class="bi bi-cart-plus"></i> Tambah
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $menus->withQueryString()->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="bi bi-emoji-frown"></i>
                </div>
                <h5>Menu tidak ditemukan</h5>
                <p>Coba ubah kata kunci pencarian atau pilih kategori lain</p>
                <a href="{{ route('menu.index') }}" class="btn btn-primary mt-2" style="border-radius:50px;font-weight:700;padding:0.6rem 1.8rem;background:linear-gradient(135deg,#2563EB,#1A56DB);border:none;">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Lihat Semua Menu
                </a>
            </div>
        @endif
    </div>
</div>
@push('scripts')
<script>
(function() {
    const input = document.getElementById('liveSearchInput');
    const dropdown = document.getElementById('liveSearchResults');
    const searchUrl = @json(route('menu.liveSearch'));
    let debounceTimer;

    function formatPrice(price) {
        return 'Rp ' + parseInt(price).toLocaleString('id-ID');
    }

    input.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const q = this.value.trim();
        if (q.length === 0) {
            dropdown.style.display = 'none';
            dropdown.innerHTML = '';
            return;
        }
        debounceTimer = setTimeout(function() {
            const category = document.querySelector('#searchForm input[name="category"]');
            let url = searchUrl + '?q=' + encodeURIComponent(q);
            if (category) url += '&category=' + encodeURIComponent(category.value);

            fetch(url)
                .then(r => r.json())
                .then(function(menus) {
                    if (menus.length === 0) {
                        dropdown.innerHTML = '<div style="padding:1.2rem;text-align:center;color:#aaa;font-size:0.85rem;"><i class="bi bi-emoji-frown me-1"></i>Tidak ditemukan</div>';
                        dropdown.style.display = 'block';
                        return;
                    }
                    let html = '';
                    menus.forEach(function(m) {
                        html += '<a href="' + m.url + '" class="ls-item">';
                        if (m.image_url) {
                            html += '<img src="' + m.image_url + '" alt="">';
                        } else {
                            html += '<div class="ls-placeholder"><i class="bi bi-cup-hot"></i></div>';
                        }
                        html += '<div class="ls-info">';
                        html += '<div class="ls-name">' + m.name + '</div>';
                        html += '<div class="ls-meta">' + m.category + ' &middot; ' + m.store + '</div>';
                        html += '</div>';
                        html += '<div class="ls-price">' + formatPrice(m.price) + '</div>';
                        html += '</a>';
                    });
                    dropdown.innerHTML = html;
                    dropdown.style.display = 'block';
                });
        }, 200);
    });

    document.addEventListener('click', function(e) {
        if (!dropdown.contains(e.target) && e.target !== input) {
            dropdown.style.display = 'none';
        }
    });

    input.addEventListener('focus', function() {
        if (dropdown.innerHTML && this.value.trim().length > 0) {
            dropdown.style.display = 'block';
        }
    });
})();
</script>
@endpush
@endsection
