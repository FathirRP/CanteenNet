@extends('layouts.app')

@section('title', $store->name)

@push('styles')
<style>
    /* ── Dynamic Island Breadcrumb ── */
    .floating-breadcrumb-nav {
        position: sticky;
        top: 56px;
        z-index: 1040;
        padding: 0.6rem 0;
        display: flex;
        justify-content: center;
        pointer-events: none;
        animation: islandDrop 0.7s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }
    @keyframes islandDrop {
        0%   { opacity: 0; transform: translateY(-30px) scaleX(0.6); }
        60%  { opacity: 1; transform: translateY(4px) scaleX(1.02); }
        100% { opacity: 1; transform: translateY(0) scaleX(1); }
    }
    .floating-breadcrumb-inner {
        display: inline-flex;
        align-items: center;
        gap: 0;
        background: rgba(15, 15, 30, 0.82);
        backdrop-filter: blur(24px) saturate(1.8);
        -webkit-backdrop-filter: blur(24px) saturate(1.8);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 50px;
        padding: 0.4rem 0.5rem;
        box-shadow:
            0 8px 32px rgba(0,0,0,0.28),
            0 0 0 1px rgba(255,255,255,0.04),
            inset 0 1px 0 rgba(255,255,255,0.06);
        position: relative;
        overflow: hidden;
        pointer-events: all;
        transition: all 0.5s cubic-bezier(0.22, 1, 0.36, 1);
    }
    /* Animated shimmer sweep */
    .floating-breadcrumb-inner::before {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.03) 40%, rgba(252,191,73,0.06) 50%, rgba(255,255,255,0.03) 60%, transparent 100%);
        animation: shimmerBar 5s ease-in-out infinite;
    }
    @keyframes shimmerBar {
        0%   { left: -100%; }
        100% { left: 100%; }
    }
    /* Subtle glow ring */
    .floating-breadcrumb-inner::after {
        content: '';
        position: absolute;
        inset: -1px;
        border-radius: 50px;
        background: linear-gradient(135deg, rgba(252,191,73,0.15), transparent 40%, transparent 60%, rgba(232,93,4,0.12));
        z-index: -1;
        opacity: 0;
        transition: opacity 0.4s;
    }
    .floating-breadcrumb-nav:hover .floating-breadcrumb-inner::after,
    .floating-breadcrumb-nav.scrolled .floating-breadcrumb-inner::after {
        opacity: 1;
    }

    .floating-breadcrumb-inner .nav-crumb {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        text-decoration: none;
        padding: 0.32rem 0.75rem;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        color: rgba(255,255,255,0.5);
        position: relative;
        transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        white-space: nowrap;
        animation: crumbPop 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }
    .floating-breadcrumb-inner .nav-crumb:nth-child(1) { animation-delay: 0.25s; }
    .floating-breadcrumb-inner .nav-crumb:nth-child(3) { animation-delay: 0.4s; }
    @keyframes crumbPop {
        from { opacity: 0; transform: scale(0.7); }
        to   { opacity: 1; transform: scale(1); }
    }
    .floating-breadcrumb-inner .nav-crumb i {
        font-size: 0.85rem;
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .floating-breadcrumb-inner .nav-crumb:hover {
        color: #fff;
        background: rgba(255,255,255,0.1);
    }
    .floating-breadcrumb-inner .nav-crumb:hover i {
        transform: scale(1.25) rotate(-5deg);
    }
    .floating-breadcrumb-inner .nav-crumb.active {
        color: #fff;
        background: linear-gradient(135deg, rgba(252,191,73,0.25), rgba(232,93,4,0.18));
        pointer-events: none;
    }
    .crumb-separator {
        color: rgba(255,255,255,0.18);
        font-size: 0.65rem;
        margin: 0 0.05rem;
        animation: crumbPop 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        animation-delay: 0.32s;
    }

    /* Scrolled: slightly smaller, more opaque */
    .floating-breadcrumb-nav.scrolled .floating-breadcrumb-inner {
        padding: 0.3rem 0.45rem;
        background: rgba(10, 10, 25, 0.92);
        box-shadow:
            0 4px 20px rgba(0,0,0,0.35),
            0 0 0 1px rgba(255,255,255,0.05);
        transform: scale(0.97);
    }

    .store-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 40%, #0f3460 100%);
        padding: 3rem 0;
        margin-top: -1rem;
        position: relative;
        overflow: hidden;
    }
    .store-hero::before {
        content: '';
        position: absolute;
        top: -60%; right: -10%;
        width: 500px; height: 500px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(232,93,4,0.15) 0%, transparent 70%);
    }
    .store-info {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 2rem;
    }
    .store-avatar {
        width: 120px; height: 120px;
        border-radius: 20px;
        object-fit: cover;
        border: 3px solid rgba(255,255,255,0.2);
        flex-shrink: 0;
    }
    .store-avatar-placeholder {
        width: 120px; height: 120px;
        border-radius: 20px;
        background: linear-gradient(135deg,#FFC107,#FF6F00);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 2.5rem; flex-shrink: 0;
    }
    .store-details h1 {
        font-weight: 800; font-size: 1.8rem; color: #fff; margin-bottom: 0.3rem;
    }
    .store-details .location { color: rgba(255,255,255,0.6); font-size: 0.9rem; }
    .store-details .description { color: rgba(255,255,255,0.5); font-size: 0.88rem; margin-top: 0.5rem; }
    .store-stat {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(255,255,255,0.1); backdrop-filter: blur(8px);
        padding: 0.35rem 0.8rem; border-radius: 50px;
        font-size: 0.82rem; font-weight: 600; color: rgba(255,255,255,0.8);
        margin-top: 0.8rem;
    }
    .store-stat i { color: var(--cn-accent); }
    .menu-card {
        background: rgba(255,255,255,0.6);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255,255,255,0.7);
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .menu-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 40px rgba(232,93,4,0.12);
    }
    .menu-card .img-wrapper {
        height: 180px; overflow: hidden; position: relative;
    }
    .menu-card .img-wrapper img {
        width: 100%; height: 100%; object-fit: cover;
        transition: transform 0.4s;
    }
    .menu-card:hover .img-wrapper img { transform: scale(1.08); }
    .menu-card .price-float {
        position: absolute; bottom: 12px; right: 12px;
        background: rgba(255,255,255,0.92); backdrop-filter: blur(8px);
        padding: 0.3rem 0.75rem; border-radius: 10px;
        font-weight: 800; font-size: 0.88rem; color: var(--cn-primary);
    }
    .menu-card .card-body { padding: 1rem; flex: 1; }
    .menu-card .card-body h6 { font-weight: 700; color: #1a1a1a; margin-bottom: 4px; }

    @media (max-width: 576px) {
        .floating-breadcrumb-inner .nav-crumb { padding: 0.25rem 0.55rem; font-size: 0.74rem; }
    }
</style>
@endpush

@section('content')
{{-- Floating Breadcrumb Navbar --}}
<nav class="floating-breadcrumb-nav" id="floatingBreadcrumb" aria-label="breadcrumb">
    <div class="floating-breadcrumb-inner">
        <a href="{{ route('canteen.index') }}" class="nav-crumb">
            <i class="bi bi-shop"></i>
            <span class="crumb-label">Kantin</span>
        </a>
        <span class="crumb-separator"><i class="bi bi-chevron-right"></i></span>
        <span class="nav-crumb active">
            <i class="bi bi-geo-alt-fill"></i>
            <span class="crumb-label">{{ $store->name }}</span>
        </span>
    </div>
</nav>

<div class="store-hero">
    <div class="container">
        <div class="store-info">
            @if($store->image)
                <img src="{{ $store->image_url }}" alt="{{ $store->name }}" class="store-avatar">
            @else
                <div class="store-avatar-placeholder"><i class="bi bi-shop"></i></div>
            @endif
            <div class="store-details">
                <h1>{{ $store->name }}</h1>
                @if($store->location)
                    <p class="location"><i class="bi bi-geo-alt me-1"></i>{{ $store->location }}</p>
                @endif
                @if($store->description)
                    <p class="description">{{ $store->description }}</p>
                @endif
                <div class="store-stat">
                    <i class="bi bi-box-seam"></i> {{ $menus->total() }} menu tersedia
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    @if($menus->count() > 0)
    <div class="row g-4">
        @foreach($menus as $menu)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="menu-card">
                <a href="{{ route('menu.show', $menu) }}" class="text-decoration-none text-dark" style="height:100%;display:flex;flex-direction:column;">
                    <div class="img-wrapper">
                        @if($menu->image)
                            <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}">
                        @else
                            <div style="width:100%;height:100%;background:linear-gradient(135deg,#FFC107,#FF6F00);display:flex;align-items:center;justify-content:center;color:#fff;font-size:2rem;">
                                <i class="bi bi-cup-hot"></i>
                            </div>
                        @endif
                        <div class="price-float">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                    </div>
                    <div class="card-body">
                        <h6>{{ $menu->name }}</h6>
                        <span class="badge-glass" style="font-size:0.72rem;">{{ $menu->category->name ?? '-' }}</span>
                    </div>
                </a>
                @auth
                    @if(auth()->user()->role === 'customer' && $menu->is_available)
                    <div style="padding:0 1rem 1rem;">
                        <form action="{{ route('cart.add', $menu) }}" method="POST">
                            @csrf
                            <button class="btn btn-primary btn-sm w-100" style="border-radius:10px;font-size:0.82rem;">
                                <i class="bi bi-cart-plus me-1"></i> Tambah
                            </button>
                        </form>
                    </div>
                    @endif
                @endauth
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $menus->links() }}</div>
    @else
    <div class="text-center py-5 text-muted">
        <i class="bi bi-box-seam" style="font-size:3rem;opacity:0.2;"></i>
        <p class="mt-2">Kantin ini belum memiliki menu.</p>
    </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nav = document.getElementById('floatingBreadcrumb');
    let lastScroll = 0;
    window.addEventListener('scroll', function() {
        const y = window.scrollY;
        nav.classList.toggle('scrolled', y > 80);
        lastScroll = y;
    }, { passive: true });
});
</script>
@endpush
@endsection
