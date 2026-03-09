@extends('layouts.app')

@section('title', $menu->name)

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
    .floating-breadcrumb-nav.scrolled .floating-breadcrumb-inner {
        padding: 0.3rem 0.45rem;
        background: rgba(10, 10, 25, 0.92);
        box-shadow:
            0 4px 20px rgba(0,0,0,0.35),
            0 0 0 1px rgba(255,255,255,0.05);
        transform: scale(0.97);
    }
    @media (max-width: 576px) {
        .floating-breadcrumb-inner .nav-crumb { padding: 0.25rem 0.55rem; font-size: 0.74rem; }
    }
</style>
@endpush

@section('content')
{{-- Dynamic Island Breadcrumb --}}
<nav class="floating-breadcrumb-nav" id="floatingBreadcrumb" aria-label="breadcrumb">
    <div class="floating-breadcrumb-inner">
        <a href="{{ route('menu.index') }}" class="nav-crumb">
            <i class="bi bi-grid-fill"></i>
            <span class="crumb-label">Menu</span>
        </a>
        <span class="crumb-separator"><i class="bi bi-chevron-right"></i></span>
        <span class="nav-crumb active">
            <i class="bi bi-cup-hot-fill"></i>
            <span class="crumb-label">{{ $menu->name }}</span>
        </span>
    </div>
</nav>

<div class="container py-4">
    <div class="glass-card" style="padding:0;">
        <div class="row g-0">
            <div class="col-md-5">
                @if($menu->image)
                    <img src="{{ $menu->image_url }}" class="img-fluid" alt="{{ $menu->name }}" style="width:100%;height:100%;object-fit:cover;border-radius:18px 0 0 18px;min-height:350px;">
                @else
                    <div class="menu-placeholder" style="height:100%;min-height:350px;border-radius:18px 0 0 18px;">
                        <i class="bi bi-cup-hot"></i>
                    </div>
                @endif
            </div>
            <div class="col-md-7 p-4 d-flex flex-column justify-content-center">
                <span class="badge-glass mb-2 d-inline-block" style="align-self:flex-start;">{{ $menu->category->name }}</span>
                <h2 style="font-weight:800;color:#1a1a1a;letter-spacing:-0.5px;">{{ $menu->name }}</h2>
                @if($menu->store)
                    <a href="{{ route('canteen.show', $menu->store) }}" class="d-inline-flex align-items-center gap-1 mb-2" style="font-size:0.85rem;color:#1565C0;text-decoration:none;font-weight:600;">
                        <i class="bi bi-shop"></i> {{ $menu->store->name }}
                        @if($menu->store->location)
                            <span style="color:#888;font-weight:400;">— {{ $menu->store->location }}</span>
                        @endif
                    </a>
                @endif
                <p style="color:#888;line-height:1.7;">{{ $menu->description ?? 'Tidak ada deskripsi.' }}</p>

                <div class="mb-3">
                    <span class="price-tag" style="font-size:1.8rem;">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                </div>

                @if($menu->is_available)
                    <span class="badge mb-3 d-inline-block" style="background:rgba(45,106,79,0.1);color:#2d6a4f;font-size:0.82rem;padding:0.4em 0.8em;border-radius:8px;align-self:flex-start;"><i class="bi bi-check-circle me-1"></i> Tersedia</span>
                @else
                    <span class="badge mb-3 d-inline-block" style="background:rgba(220,47,2,0.1);color:#dc2f02;font-size:0.82rem;padding:0.4em 0.8em;border-radius:8px;align-self:flex-start;"><i class="bi bi-x-circle me-1"></i> Tidak Tersedia</span>
                @endif

                @auth
                    @if(auth()->user()->role === 'customer' && $menu->is_available)
                        <form action="{{ route('cart.add', $menu) }}" method="POST" class="mt-2">
                            @csrf
                            <div class="d-flex align-items-end gap-3">
                                <div style="width: 100px;">
                                    <label for="quantity" style="font-size:0.8rem;color:#888;font-weight:500;">Jumlah</label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" value="1" min="1" max="99">
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg" style="border-radius:14px;font-weight:700;">
                                    <i class="bi bi-cart-plus me-1"></i> Tambah ke Keranjang
                                </button>
                            </div>
                        </form>
                    @endif
                @else
                    <div class="mt-2">
                        <a href="{{ route('login') }}" class="btn btn-outline-primary" style="border-radius:14px;font-weight:600;">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login untuk memesan
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    {{-- Related Items --}}
    @if($related->count() > 0)
        <div style="margin-top:3rem;">
            <h4 style="font-weight:800;color:#1a1a1a;letter-spacing:-0.3px;">Menu Lainnya dalam {{ $menu->category->name }}</h4>
            <div class="row g-4 mt-1">
                @foreach($related as $item)
                    <div class="col-6 col-md-3">
                        <div class="card card-menu h-100">
                            <a href="{{ route('menu.show', $item) }}" class="text-decoration-none text-dark">
                                @if($item->image)
                                    <img src="{{ $item->image_url }}" class="card-img-top" alt="{{ $item->name }}">
                                @else
                                    <div class="menu-placeholder">
                                        <i class="bi bi-cup-hot"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h6 style="font-weight:700;color:#1a1a1a;margin-bottom:4px;">{{ $item->name }}</h6>
                                    <span class="price-tag">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nav = document.getElementById('floatingBreadcrumb');
    window.addEventListener('scroll', function() {
        nav.classList.toggle('scrolled', window.scrollY > 80);
    }, { passive: true });
});
</script>
@endpush
@endsection
