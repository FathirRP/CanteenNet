@extends('layouts.app')

@section('title', 'Kantin')

@push('styles')
<style>
    .canteen-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 40%, #0f3460 100%);
        padding: 3rem 0 4rem;
        margin-top: -1rem;
        text-align: center;
    }
    .canteen-hero h1 {
        font-weight: 800;
        font-size: 2.2rem;
        color: #fff;
    }
    .canteen-hero h1 span {
        background: linear-gradient(135deg, var(--cn-accent), var(--cn-primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .canteen-hero p { color: rgba(255,255,255,0.5); font-size: 0.92rem; }
    .store-card {
        background: rgba(255,255,255,0.6);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255,255,255,0.7);
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s;
        height: 100%;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .store-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 40px rgba(232,93,4,0.12);
        border-color: rgba(232,93,4,0.15);
        color: inherit;
    }
    .store-card .img-wrapper {
        height: 180px;
        overflow: hidden;
        position: relative;
    }
    .store-card .img-wrapper img {
        width: 100%; height: 100%; object-fit: cover;
        transition: transform 0.4s;
    }
    .store-card:hover .img-wrapper img { transform: scale(1.08); }
    .store-card .card-body { padding: 1.2rem; }
    .store-card h5 { font-weight: 800; color: #1a1a1a; margin-bottom: 0.3rem; font-size: 1.1rem; }
    .store-card .location { font-size: 0.82rem; color: #888; }
    .store-card .menu-count {
        display: inline-flex; align-items: center; gap: 4px;
        background: rgba(232,93,4,0.08); color: var(--cn-primary);
        padding: 0.3rem 0.7rem; border-radius: 50px;
        font-size: 0.78rem; font-weight: 700; margin-top: 0.8rem;
    }
</style>
@endpush

@section('content')
<div class="canteen-hero">
    <div class="container">
        <h1><i class="bi bi-shop me-2"></i>Daftar <span>Kantin</span></h1>
        <p>Temukan kantin favorit dan lihat menu yang tersedia</p>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">
        @forelse($stores as $store)
        <div class="col-sm-6 col-lg-4">
            <a href="{{ route('canteen.show', $store) }}" class="store-card">
                <div class="img-wrapper">
                    @if($store->image)
                        <img src="{{ $store->image_url }}" alt="{{ $store->name }}">
                    @else
                        <div style="width:100%;height:100%;background:linear-gradient(135deg,#1a2332,#2d3e50);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.3);font-size:3rem;">
                            <i class="bi bi-shop"></i>
                        </div>
                    @endif
                </div>
                <div class="card-body">
                    <h5>{{ $store->name }}</h5>
                    @if($store->location)
                        <p class="location"><i class="bi bi-geo-alt me-1"></i>{{ $store->location }}</p>
                    @endif
                    @if($store->description)
                        <p style="font-size:0.85rem;color:#666;margin-bottom:0;">{{ Str::limit($store->description, 80) }}</p>
                    @endif
                    <div class="menu-count">
                        <i class="bi bi-box-seam"></i> {{ $store->menus_count }} menu tersedia
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">
            <i class="bi bi-shop" style="font-size:4rem;opacity:0.2;"></i>
            <p class="mt-3">Belum ada kantin terdaftar.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
