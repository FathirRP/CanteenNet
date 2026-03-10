@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
<style>
    /* ═══════════════════════════════════════════════
       WELCOME PAGE — Pangeran Biru 60/30/10
       60% White  : #FFFFFF, #F8FAFC, #F0F5FF
       30% Blue   : #1A56DB, #2563EB, #3B82F6
       10% Gold   : #FBBF24, #F59E0B
    ═══════════════════════════════════════════════ */
    body { background: #F0F5FF !important; }

    .welcome-wrap {
        position: relative;
        overflow: hidden;
        min-height: 100vh;
    }

    /* --- Ambient Glow --- */
    .ambient-glow {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        pointer-events: none;
        z-index: 0;
    }
    .glow-1 {
        width: 600px; height: 600px;
        top: -15%; left: -10%;
        background: radial-gradient(circle, rgba(59,130,246,0.12) 0%, transparent 70%);
    }
    .glow-2 {
        width: 500px; height: 500px;
        top: 20%; right: -8%;
        background: radial-gradient(circle, rgba(26,86,219,0.10) 0%, transparent 70%);
    }
    .glow-3 {
        width: 400px; height: 400px;
        bottom: 5%; left: 30%;
        background: radial-gradient(circle, rgba(251,191,36,0.08) 0%, transparent 70%);
    }

    /* --- Floating Leaf Decor --- */
    .leaf {
        position: absolute;
        z-index: 1;
        opacity: 0.2;
        pointer-events: none;
        font-size: 2rem;
        color: #3B82F6;
        animation: leafDrift 6s ease-in-out infinite;
    }
    .leaf-1 { top: 8%; left: 5%; animation-delay: 0s; font-size: 2.5rem; }
    .leaf-2 { top: 35%; right: 3%; animation-delay: 1.5s; font-size: 1.8rem; opacity: 0.12; }
    .leaf-3 { bottom: 12%; left: 8%; animation-delay: 3s; font-size: 1.5rem; opacity: 0.15; }
    .leaf-4 { top: 60%; left: 50%; animation-delay: 2s; font-size: 1.2rem; opacity: 0.10; }
    @keyframes leafDrift {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-15px) rotate(8deg); }
    }

    /* === HERO === */
    .hero-main {
        position: relative;
        z-index: 2;
        padding: 3.5rem 0 2rem;
    }
    .hero-glass {
        background: #ffffff;
        border: 1px solid #DBEAFE;
        border-radius: 32px;
        padding: 3rem 2.5rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 40px rgba(26,86,219,0.08), 0 2px 12px rgba(0,0,0,0.03);
    }
    .hero-glass::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, transparent, #3B82F6, #FBBF24, #3B82F6, transparent);
    }
    .hero-glass::after {
        content: '';
        position: absolute;
        top: -80px; right: -80px;
        width: 250px; height: 250px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(219,234,254,0.4) 0%, transparent 70%);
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
        margin-bottom: 1.2rem;
    }
    .hero-badge i { font-size: 0.9rem; color: #FBBF24; }

    .hero-title {
        font-size: 3.2rem;
        font-weight: 800;
        color: #0F172A;
        line-height: 1.12;
        letter-spacing: -1px;
        margin-bottom: 1rem;
    }
    .hero-title span {
        background: linear-gradient(135deg, #1A56DB, #3B82F6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-desc {
        color: #64748b;
        font-size: 0.95rem;
        line-height: 1.7;
        max-width: 400px;
        margin-bottom: 1.5rem;
    }

    .hero-price {
        display: flex;
        align-items: baseline;
        gap: 10px;
        margin-bottom: 1.5rem;
    }
    .hero-price .current {
        font-size: 1.6rem;
        font-weight: 800;
        color: #1A56DB;
    }
    .hero-price .old {
        font-size: 1rem;
        color: #999;
        text-decoration: line-through;
    }

    .btn-hero-primary {
        background: linear-gradient(135deg, #3B82F6, #1A56DB);
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 0.7rem 2rem;
        font-weight: 700;
        font-size: 0.92rem;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-hero-primary:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(26,86,219,0.35);
    }
    .btn-hero-outline {
        background: #EFF6FF;
        color: #1A56DB;
        border: 1.5px solid #BFDBFE;
        border-radius: 50px;
        padding: 0.65rem 2rem;
        font-weight: 600;
        font-size: 0.92rem;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-hero-outline:hover {
        color: #fff;
        background: #1A56DB;
        border-color: #1A56DB;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(26,86,219,0.3);
    }

    /* Hero Image */
    .hero-visual {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .hero-visual .plate-wrap {
        position: relative;
        width: 380px;
        height: 380px;
    }
    .hero-visual .plate-ring {
        position: absolute;
        inset: -20px;
        border-radius: 50%;
        border: 2px solid rgba(59,130,246,0.2);
        animation: ringPulse 4s ease-in-out infinite;
    }
    .hero-visual .plate-ring-2 {
        position: absolute;
        inset: -45px;
        border-radius: 50%;
        border: 1px dashed rgba(191,219,254,0.4);
        animation: ringPulse 4s ease-in-out infinite 1s;
    }
    @keyframes ringPulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.03); opacity: 0.5; }
    }
    .hero-visual .plate-img {
        width: 380px;
        height: 380px;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 20px 60px rgba(26,86,219,0.12), 0 0 0 6px rgba(219,234,254,0.5);
        position: relative;
        z-index: 2;
    }
    .hero-visual .plate-placeholder {
        width: 380px;
        height: 380px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3B82F6 0%, #1A56DB 40%, #1E3A8A 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-shadow: 0 30px 80px rgba(26,86,219,0.2), 0 0 0 18px rgba(191,219,254,0.2), 0 0 0 36px rgba(219,234,254,0.12);
        position: relative;
        z-index: 2;
        gap: 0.3rem;
    }
    .hero-visual .plate-placeholder .ph-icon {
        width: 70px; height: 70px;
        border-radius: 20px;
        background: rgba(255,255,255,0.18);
        display: flex; align-items:center; justify-content:center;
        margin-bottom: 0.4rem;
    }
    .hero-visual .plate-placeholder .ph-icon i {
        font-size: 2rem;
        color: #fff;
    }
    .hero-visual .plate-placeholder .ph-brand {
        font-weight: 800; font-size: 1.4rem; color: #fff;
        letter-spacing: -0.5px;
    }
    .hero-visual .plate-placeholder .ph-sub {
        font-size: 0.68rem; color: rgba(255,255,255,0.65);
        letter-spacing: 0.15em; text-transform: uppercase;
    }

    /* === MENU CARDS BAR === */
    .menu-bar {
        position: relative;
        z-index: 2;
        margin-top: -1rem;
        padding-bottom: 2rem;
    }
    .menu-bar-scroll {
        display: flex;
        gap: 1rem;
        padding: 0 0.5rem 0.5rem;
        overflow-x: auto;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .menu-bar-scroll::-webkit-scrollbar { display: none; }

    .menu-card-sm {
        flex: 0 0 auto;
        width: 220px;
        background: #ffffff;
        border: 1px solid #DBEAFE;
        border-radius: 20px;
        padding: 1rem;
        display: flex;
        align-items: center;
        gap: 0.8rem;
        transition: all 0.3s;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(26,86,219,0.04);
    }
    .menu-card-sm:hover {
        background: #EFF6FF;
        border-color: #93C5FD;
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(26,86,219,0.12);
    }
    .menu-card-sm .mc-img {
        width: 60px; height: 60px;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        flex-shrink: 0;
    }
    .menu-card-sm .mc-img-ph {
        width: 60px; height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3B82F6, #1A56DB);
        display: flex; align-items:center; justify-content:center;
        flex-shrink: 0;
    }
    .menu-card-sm .mc-img-ph i {
        color: #fff; font-size: 1.3rem;
    }
    .menu-card-sm .mc-info h6 {
        font-weight: 700;
        font-size: 0.85rem;
        color: #1a1a1a;
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 120px;
    }
    .menu-card-sm .mc-info .mc-sub {
        font-size: 0.72rem;
        color: #94a3b8;
        margin-bottom: 4px;
    }
    .menu-card-sm .mc-info .mc-price {
        font-weight: 800;
        font-size: 0.88rem;
        color: #1A56DB;
    }
    .menu-card-sm .mc-info .mc-meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 4px;
    }
    .menu-card-sm .mc-info .mc-meta span {
        font-size: 0.68rem;
        color: #94a3b8;
        display: flex; align-items:center; gap:3px;
    }
    .menu-card-sm .mc-info .mc-meta i {
        font-size: 0.65rem;
    }
    .menu-card-sm .mc-info .mc-meta .star-val {
        color: #FBBF24;
    }

    /* === FEATURES SECTION === */
    .features-section {
        position: relative;
        z-index: 2;
        padding: 3rem 0 4rem;
    }
    .features-section .sec-head {
        text-align: center;
        margin-bottom: 2.5rem;
    }
    .features-section .sec-head h2 {
        font-weight: 800;
        font-size: 2rem;
        color: #0F172A;
        letter-spacing: -0.5px;
    }
    .features-section .sec-head h2 span {
        color: #1A56DB;
    }
    .features-section .sec-head p {
        color: #94a3b8;
        font-size: 0.92rem;
    }

    .feature-card {
        background: #ffffff;
        border: 1px solid #DBEAFE;
        border-radius: 22px;
        padding: 2rem 1.5rem;
        text-align: center;
        transition: all 0.35s;
        height: 100%;
        box-shadow: 0 2px 8px rgba(26,86,219,0.04);
    }
    .feature-card:hover {
        background: #EFF6FF;
        border-color: #93C5FD;
        transform: translateY(-6px);
        box-shadow: 0 16px 48px rgba(26,86,219,0.12);
    }
    .feature-card .fc-icon {
        width: 60px; height: 60px;
        border-radius: 18px;
        background: #EFF6FF;
        display: flex; align-items:center; justify-content:center;
        margin: 0 auto 1.2rem;
        transition: all 0.3s;
    }
    .feature-card:hover .fc-icon {
        background: linear-gradient(135deg, #3B82F6, #1A56DB);
        box-shadow: 0 8px 24px rgba(26,86,219,0.25);
    }
    .feature-card .fc-icon i {
        font-size: 1.5rem;
        color: #3B82F6;
        transition: color 0.3s;
    }
    .feature-card:hover .fc-icon i { color: #fff; }
    .feature-card h5 {
        font-weight: 700;
        color: #0F172A;
        font-size: 1rem;
        margin-bottom: 0.5rem;
    }
    .feature-card p {
        color: #64748b;
        font-size: 0.84rem;
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* === HIGHLIGHT SECTION === */
    .highlight-section {
        position: relative;
        z-index: 2;
        padding: 2rem 0 4rem;
    }
    .highlight-card {
        background: #ffffff;
        border: 1px solid #DBEAFE;
        border-radius: 28px;
        overflow: hidden;
        transition: all 0.3s;
        box-shadow: 0 2px 12px rgba(26,86,219,0.04);
    }
    .highlight-card:hover {
        border-color: #93C5FD;
        box-shadow: 0 20px 60px rgba(26,86,219,0.10);
    }
    .highlight-card .hl-img {
        width: 100%;
        height: 320px;
        object-fit: cover;
    }
    .highlight-card .hl-img-ph {
        width: 100%;
        height: 320px;
        background: linear-gradient(135deg, #3B82F6 0%, #1A56DB 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .highlight-card .hl-img-ph i {
        font-size: 5rem;
        color: rgba(255,255,255,0.5);
    }
    .highlight-card .hl-body {
        padding: 2rem 2.5rem;
    }
    .highlight-card .hl-tag {
        display: inline-block;
        background: #EFF6FF;
        color: #1A56DB;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 50px;
        margin-bottom: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .highlight-card .hl-body h3 {
        font-weight: 800;
        font-size: 1.6rem;
        color: #0F172A;
        line-height: 1.3;
        letter-spacing: -0.3px;
    }
    .highlight-card .hl-body p {
        color: #64748b;
        font-size: 0.92rem;
        line-height: 1.7;
    }
    .highlight-card .hl-body .hl-price {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1A56DB;
    }

    /* === CTA SECTION === */
    .cta-section {
        position: relative;
        z-index: 2;
        padding: 3rem 0 4rem;
    }
    .cta-box {
        background: linear-gradient(135deg, #1A56DB 0%, #1E3A8A 100%);
        border: none;
        border-radius: 28px;
        padding: 3rem 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .cta-box::before {
        content: '';
        position: absolute;
        top: -50%; right: -20%;
        width: 400px; height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(251,191,36,0.15) 0%, transparent 70%);
        pointer-events: none;
    }
    .cta-box h2 {
        font-weight: 800;
        font-size: 2rem;
        color: #ffffff;
        margin-bottom: 0.6rem;
        letter-spacing: -0.5px;
        position: relative;
    }
    .cta-box p {
        color: rgba(255,255,255,0.7);
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
        position: relative;
    }
    .cta-box .btn-hero-primary {
        background: linear-gradient(135deg, #FBBF24, #F59E0B);
        color: #1a1a1a;
        font-weight: 700;
        position: relative;
    }
    .cta-box .btn-hero-primary:hover {
        box-shadow: 0 8px 28px rgba(251,191,36,0.4);
        color: #1a1a1a;
    }
    .cta-box .btn-hero-outline {
        background: rgba(255,255,255,0.1);
        color: #fff;
        border-color: rgba(255,255,255,0.3);
        position: relative;
    }
    .cta-box .btn-hero-outline:hover {
        background: rgba(255,255,255,0.2);
        border-color: rgba(255,255,255,0.5);
        color: #fff;
    }

    /* === HERO CAROUSEL === */
    .hero-carousel { position: relative; }
    .hero-slide {
        display: none;
        animation: heroFadeIn 0.7s ease;
    }
    .hero-slide.active { display: flex; }
    @keyframes heroFadeIn {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .hero-slide .plate-img {
        animation: heroImgIn 0.8s cubic-bezier(.4,0,.2,1);
    }
    @keyframes heroImgIn {
        from { opacity: 0; transform: scale(0.85) rotate(-8deg); }
        to   { opacity: 1; transform: scale(1) rotate(0deg); }
    }

    /* Hero Carousel Dots */
    .hero-dots {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 1.5rem;
    }
    .hero-dots .dot {
        width: 10px; height: 10px;
        border-radius: 50%;
        background: #DBEAFE;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        padding: 0;
    }
    .hero-dots .dot.active {
        background: linear-gradient(135deg, #3B82F6, #1A56DB);
        width: 28px;
        border-radius: 50px;
        box-shadow: 0 2px 8px rgba(26,86,219,0.3);
    }

    /* Hero progress bar */
    .hero-progress {
        position: absolute;
        bottom: 0; left: 0;
        height: 3px;
        background: linear-gradient(90deg, #3B82F6, #FBBF24);
        border-radius: 0 0 32px 32px;
        transition: width linear;
        z-index: 10;
    }

    /* === HIGHLIGHT CAROUSEL === */
    .hl-carousel { position: relative; overflow: hidden; }
    .hl-slide {
        display: none;
    }
    .hl-slide.active {
        display: flex;
        animation: hlSlideIn 0.7s cubic-bezier(.4,0,.2,1);
    }
    @keyframes hlSlideIn {
        from { opacity: 0; transform: translateX(60px); }
        to   { opacity: 1; transform: translateX(0); }
    }
    .hl-slide .hl-img {
        animation: hlImgZoom 0.8s cubic-bezier(.4,0,.2,1);
    }
    @keyframes hlImgZoom {
        from { opacity: 0; transform: scale(1.08); }
        to   { opacity: 1; transform: scale(1); }
    }
    .hl-slide .hl-body h3,
    .hl-slide .hl-body p,
    .hl-slide .hl-body .hl-price,
    .hl-slide .hl-body .btn-hero-primary {
        animation: hlTextIn 0.6s ease both;
    }
    .hl-slide .hl-body p   { animation-delay: 0.08s; }
    .hl-slide .hl-body .hl-price { animation-delay: 0.14s; }
    .hl-slide .hl-body .btn-hero-primary { animation-delay: 0.2s; }
    @keyframes hlTextIn {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .hl-dots {
        display: flex;
        gap: 8px;
        margin-top: 1.2rem;
    }
    .hl-dots .dot {
        width: 10px; height: 10px;
        border-radius: 50%;
        background: #DBEAFE;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        padding: 0;
    }
    .hl-dots .dot.active {
        background: linear-gradient(135deg, #3B82F6, #1A56DB);
        width: 28px;
        border-radius: 50px;
        box-shadow: 0 2px 8px rgba(26,86,219,0.3);
    }

    /* Highlight nav arrows */
    .hl-nav {
        position: absolute;
        top: 50%; transform: translateY(-50%);
        width: 40px; height: 40px;
        border-radius: 50%;
        background: rgba(255,255,255,0.9);
        border: 1px solid #DBEAFE;
        color: #1A56DB;
        display: flex; align-items:center; justify-content:center;
        cursor: pointer;
        z-index: 5;
        transition: all 0.3s;
        box-shadow: 0 2px 12px rgba(26,86,219,0.08);
    }
    .hl-nav:hover {
        background: #1A56DB;
        color: #fff;
        border-color: #1A56DB;
        box-shadow: 0 4px 16px rgba(26,86,219,0.3);
    }
    .hl-nav.prev { left: 12px; }
    .hl-nav.next { right: 12px; }

    /* === RESPONSIVE === */
    @media (max-width: 991.98px) {
        .hero-glass { padding: 2rem 1.5rem; }
        .hero-title { font-size: 2.4rem; }
        .hero-visual .plate-wrap { width: 300px; height: 300px; }
        .hero-visual .plate-img, .hero-visual .plate-placeholder { width: 300px; height: 300px; }
        .hl-nav { display: none; }
    }
    @media (max-width: 767.98px) {
        .hero-title { font-size: 1.8rem; }
        .hero-glass { padding: 1.5rem 1.2rem; border-radius: 22px; }
        .hero-visual .plate-wrap { width: 220px; height: 220px; }
        .hero-visual .plate-img, .hero-visual .plate-placeholder { width: 220px; height: 220px; }
        .hero-visual .plate-ring { inset: -10px; }
        .hero-visual .plate-ring-2 { inset: -24px; }
        .hero-desc { font-size: 0.88rem; }
        .hero-price .current { font-size: 1.3rem; }
        .highlight-card .hl-body { padding: 1.5rem; }
        .highlight-card .hl-body h3 { font-size: 1.3rem; }
        .cta-box { padding: 2rem 1.2rem; }
        .cta-box h2 { font-size: 1.5rem; }
        .features-section .sec-head h2 { font-size: 1.5rem; }
        .feature-card { padding: 1.5rem 1rem; border-radius: 16px; }
        .menu-card-sm { width: 190px; padding: 0.8rem; }
    }
    @media (max-width: 575.98px) {
        .hero-main { padding: 2rem 0 1.5rem; }
        .hero-title { font-size: 1.5rem; }
        .btn-hero-primary, .btn-hero-outline { padding: 0.55rem 1.3rem; font-size: 0.82rem; }
        .feature-card .fc-icon { width: 48px; height: 48px; border-radius: 14px; }
        .feature-card .fc-icon i { font-size: 1.2rem; }
    }
</style>
@endpush

@section('content')
<div class="welcome-wrap">
    {{-- Ambient Glows --}}
    <div class="ambient-glow glow-1"></div>
    <div class="ambient-glow glow-2"></div>
    <div class="ambient-glow glow-3"></div>

    {{-- Floating Leaves --}}
    <div class="leaf leaf-1"><i class="bi bi-feather"></i></div>
    <div class="leaf leaf-2"><i class="bi bi-feather2"></i></div>
    <div class="leaf leaf-3"><i class="bi bi-feather"></i></div>
    <div class="leaf leaf-4"><i class="bi bi-feather2"></i></div>

    {{-- === HERO CAROUSEL === --}}
    @php
        $heroMenus = \App\Models\Menu::where('is_available', true)->whereNotNull('image')->inRandomOrder()->limit(5)->get();
    @endphp
    <section class="hero-main">
        <div class="container">
            <div class="hero-glass">
                <div class="hero-carousel" id="heroCarousel">
                    @forelse($heroMenus as $idx => $heroMenu)
                        <div class="row align-items-center g-4 hero-slide {{ $idx === 0 ? 'active' : '' }}" data-index="{{ $idx }}">
                            <div class="col-lg-6 order-2 order-lg-1">
                                <div class="hero-badge">
                                    <i class="bi bi-fire"></i> Kantin Online #1
                                </div>
                                <h1 class="hero-title">
                                    Rasakan yang<br>
                                    <span>Terbaik</span> dari<br>
                                    Kantin Kami
                                </h1>
                                <p class="hero-desc">
                                    {{ $heroMenu->description ?: 'Pesan makanan dan minuman favoritmu secara online. Cepat, mudah, dan praktis — langsung dari HP-mu tanpa antri!' }}
                                </p>
                                <div class="hero-price">
                                    <span class="current">Rp {{ number_format($heroMenu->price, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex gap-3 flex-wrap">
                                    <a href="{{ route('menu.index') }}" class="btn-hero-primary">
                                        <i class="bi bi-book"></i> Lihat Menu
                                    </a>
                                    @guest
                                        <a href="{{ route('register') }}" class="btn-hero-outline">
                                            <i class="bi bi-person-plus"></i> Daftar Gratis
                                        </a>
                                    @endguest
                                    @auth
                                        @if(auth()->user()->role === 'customer')
                                            <a href="{{ route('orders.index') }}" class="btn-hero-outline">
                                                <i class="bi bi-receipt"></i> Pesanan Saya
                                            </a>
                                        @elseif(auth()->user()->isSeller())
                                            <a href="{{ route('seller.dashboard') }}" class="btn-hero-outline">
                                                <i class="bi bi-shop"></i> Panel Penjual
                                            </a>
                                        @elseif(auth()->user()->isAdmin())
                                            <a href="{{ route('admin.dashboard') }}" class="btn-hero-outline">
                                                <i class="bi bi-speedometer2"></i> Admin Panel
                                            </a>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                            <div class="col-lg-6 order-1 order-lg-2">
                                <div class="hero-visual d-flex justify-content-center">
                                    <div class="plate-wrap">
                                        <div class="plate-ring"></div>
                                        <div class="plate-ring-2"></div>
                                        <img src="{{ $heroMenu->image_url }}" alt="{{ $heroMenu->name }}" class="plate-img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="row align-items-center g-4 hero-slide active">
                            <div class="col-lg-6 order-2 order-lg-1">
                                <div class="hero-badge">
                                    <i class="bi bi-fire"></i> Kantin Online #1
                                </div>
                                <h1 class="hero-title">
                                    Rasakan yang<br>
                                    <span>Terbaik</span> dari<br>
                                    Kantin Kami
                                </h1>
                                <p class="hero-desc">
                                    Pesan makanan dan minuman favoritmu secara online. Cepat, mudah, dan praktis — langsung dari HP-mu tanpa antri!
                                </p>
                                <div class="d-flex gap-3 flex-wrap">
                                    <a href="{{ route('menu.index') }}" class="btn-hero-primary">
                                        <i class="bi bi-book"></i> Lihat Menu
                                    </a>
                                    @guest
                                        <a href="{{ route('register') }}" class="btn-hero-outline">
                                            <i class="bi bi-person-plus"></i> Daftar Gratis
                                        </a>
                                    @endguest
                                </div>
                            </div>
                            <div class="col-lg-6 order-1 order-lg-2">
                                <div class="hero-visual d-flex justify-content-center">
                                    <div class="plate-wrap">
                                        <div class="plate-ring"></div>
                                        <div class="plate-ring-2"></div>
                                        <div class="plate-placeholder">
                                            <div class="ph-icon"><i class="bi bi-shop"></i></div>
                                            <span class="ph-brand">CanteenNet</span>
                                            <span class="ph-sub">Pesan &bull; Ambil &bull; Nikmati</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                @if($heroMenus->count() > 1)
                    <div class="hero-dots" id="heroDots">
                        @foreach($heroMenus as $idx => $m)
                            <button class="dot {{ $idx === 0 ? 'active' : '' }}" data-index="{{ $idx }}"></button>
                        @endforeach
                    </div>
                    <div class="hero-progress" id="heroProgress"></div>
                @endif
            </div>
        </div>
    </section>

    {{-- === MENU CARDS BAR === --}}
    @php
        $topMenus = \App\Models\Menu::where('is_available', true)->limit(8)->get();
    @endphp
    @if($topMenus->count() > 0)
    <section class="menu-bar">
        <div class="container">
            <div class="menu-bar-scroll">
                @foreach($topMenus as $menu)
                    <a href="{{ route('menu.show', $menu) }}" class="menu-card-sm">
                        @if($menu->image)
                            <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="mc-img">
                        @else
                            <div class="mc-img-ph"><i class="bi bi-cup-hot"></i></div>
                        @endif
                        <div class="mc-info">
                            <h6>{{ $menu->name }}</h6>
                            <div class="mc-sub">{{ $menu->category->name ?? 'Menu' }}</div>
                            <div class="mc-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                            <div class="mc-meta">
                                <span><i class="bi bi-star-fill star-val"></i> {{ number_format(rand(40, 50) / 10, 1) }}</span>
                                <span><i class="bi bi-bag-check"></i> {{ rand(15, 99) }}x</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- === FEATURES === --}}
    <section class="features-section">
        <div class="container">
            <div class="sec-head">
                <h2>Kenapa Pilih <span>CanteenNet</span>?</h2>
                <p>Kemudahan pesan makanan dalam genggaman</p>
            </div>
            <div class="row g-4">
                <div class="col-6 col-lg-3">
                    <div class="feature-card">
                        <div class="fc-icon"><i class="bi bi-phone"></i></div>
                        <h5>Pesan Online</h5>
                        <p>Pesan dari mana saja tanpa perlu mengantri di kantin</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="feature-card">
                        <div class="fc-icon"><i class="bi bi-lightning-charge"></i></div>
                        <h5>Cepat & Mudah</h5>
                        <p>Proses pemesanan instan, makanan siap dalam hitungan menit</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="feature-card">
                        <div class="fc-icon"><i class="bi bi-shield-check"></i></div>
                        <h5>Aman & Terpercaya</h5>
                        <p>Transaksi tercatat rapi, tidak perlu khawatir salah pesanan</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="feature-card">
                        <div class="fc-icon"><i class="bi bi-bag-check"></i></div>
                        <h5>Ambil di Tempat</h5>
                        <p>Pesanan siap, tinggal ambil di kantin tanpa menunggu lama</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- === HIGHLIGHT CAROUSEL === --}}
    @php
        $featuredMenus = \App\Models\Menu::where('is_available', true)->whereNotNull('image')->inRandomOrder()->limit(5)->get();
    @endphp
    <section class="highlight-section">
        <div class="container">
            <div class="highlight-card hl-carousel" id="hlCarousel">
                @forelse($featuredMenus as $idx => $featuredMenu)
                    <div class="row g-0 align-items-center hl-slide {{ $idx === 0 ? 'active' : '' }}" data-index="{{ $idx }}">
                        <div class="col-md-5">
                            <img src="{{ $featuredMenu->image_url }}" alt="{{ $featuredMenu->name }}" class="hl-img">
                        </div>
                        <div class="col-md-7">
                            <div class="hl-body">
                                <span class="hl-tag"><i class="bi bi-fire me-1"></i> Menu Pilihan</span>
                                <h3>{{ $featuredMenu->name }}</h3>
                                <p class="mt-2">
                                    {{ $featuredMenu->description ?: 'Nikmati berbagai pilihan menu lezat yang disajikan dengan bahan segar dan berkualitas tinggi dari kantin kami.' }}
                                </p>
                                <div class="hl-price mb-3">Rp {{ number_format($featuredMenu->price, 0, ',', '.') }}</div>
                                <div class="d-flex align-items-center gap-3 flex-wrap">
                                    <a href="{{ route('menu.show', $featuredMenu) }}" class="btn-hero-primary">
                                        Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                    @if($featuredMenus->count() > 1)
                                        <div class="hl-dots">
                                            @foreach($featuredMenus as $di => $dm)
                                                <button class="dot {{ $di === 0 ? 'active' : '' }}" data-index="{{ $di }}"></button>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="row g-0 align-items-center hl-slide active">
                        <div class="col-md-5">
                            <div class="hl-img-ph"><i class="bi bi-basket3"></i></div>
                        </div>
                        <div class="col-md-7">
                            <div class="hl-body">
                                <span class="hl-tag"><i class="bi bi-fire me-1"></i> Menu Pilihan</span>
                                <h3>Menu Spesial Hari Ini</h3>
                                <p class="mt-2">Nikmati berbagai pilihan menu lezat yang disajikan dengan bahan segar dan berkualitas tinggi dari kantin kami.</p>
                            </div>
                        </div>
                    </div>
                @endforelse

                @if($featuredMenus->count() > 1)
                    <button class="hl-nav prev" id="hlPrev"><i class="bi bi-chevron-left"></i></button>
                    <button class="hl-nav next" id="hlNext"><i class="bi bi-chevron-right"></i></button>
                @endif
            </div>
        </div>
    </section>

    {{-- === CTA === --}}
    <section class="cta-section">
        <div class="container">
            <div class="cta-box">
                <h2>Siap Pesan Sekarang?</h2>
                <p>Jelajahi menu lengkap kami dan temukan makanan favoritmu hari ini</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="{{ route('menu.index') }}" class="btn-hero-primary" style="padding:0.8rem 2.5rem;font-size:1rem;">
                        <i class="bi bi-book"></i> Explore Menu
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn-hero-outline" style="padding:0.75rem 2.5rem;font-size:1rem;">
                            <i class="bi bi-person-plus"></i> Buat Akun
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    <div style="height: 1rem;"></div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    /* ═══════════════════════════════════
       HERO CAROUSEL
       ═══════════════════════════════════ */
    const heroCarousel = document.getElementById('heroCarousel');
    const heroSlides = heroCarousel ? heroCarousel.querySelectorAll('.hero-slide') : [];
    const heroDots = document.querySelectorAll('#heroDots .dot');
    const heroProgress = document.getElementById('heroProgress');
    let heroIdx = 0;
    let heroTimer = null;
    const HERO_INTERVAL = 5000; // 5s per slide

    function heroGoTo(idx) {
        if (heroSlides.length <= 1) return;
        heroSlides[heroIdx].classList.remove('active');
        heroDots[heroIdx]?.classList.remove('active');
        heroIdx = idx % heroSlides.length;
        heroSlides[heroIdx].classList.add('active');
        heroDots[heroIdx]?.classList.add('active');
        resetHeroProgress();
    }

    function heroNext() {
        heroGoTo((heroIdx + 1) % heroSlides.length);
    }

    function resetHeroProgress() {
        if (!heroProgress) return;
        heroProgress.style.transition = 'none';
        heroProgress.style.width = '0%';
        // Force reflow
        heroProgress.offsetWidth;
        heroProgress.style.transition = 'width ' + HERO_INTERVAL + 'ms linear';
        heroProgress.style.width = '100%';
    }

    function startHeroAuto() {
        stopHeroAuto();
        resetHeroProgress();
        heroTimer = setInterval(heroNext, HERO_INTERVAL);
    }

    function stopHeroAuto() {
        if (heroTimer) clearInterval(heroTimer);
    }

    // Dot clicks
    heroDots.forEach(dot => {
        dot.addEventListener('click', function() {
            heroGoTo(parseInt(this.dataset.index));
            startHeroAuto();
        });
    });

    // Touch/swipe for hero
    let heroTouchX = 0;
    if (heroCarousel) {
        heroCarousel.addEventListener('touchstart', e => {
            heroTouchX = e.touches[0].clientX;
        }, { passive: true });
        heroCarousel.addEventListener('touchend', e => {
            const diff = heroTouchX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 50) {
                diff > 0 ? heroGoTo(heroIdx + 1) : heroGoTo((heroIdx - 1 + heroSlides.length) % heroSlides.length);
                startHeroAuto();
            }
        }, { passive: true });
    }

    if (heroSlides.length > 1) startHeroAuto();


    /* ═══════════════════════════════════
       HIGHLIGHT CAROUSEL
       ═══════════════════════════════════ */
    const hlCarousel = document.getElementById('hlCarousel');
    const hlSlides = hlCarousel ? hlCarousel.querySelectorAll('.hl-slide') : [];
    const hlAllDots = hlCarousel ? hlCarousel.querySelectorAll('.hl-dots .dot') : [];
    const hlPrev = document.getElementById('hlPrev');
    const hlNext = document.getElementById('hlNext');
    let hlIdx = 0;
    let hlTimer = null;
    const HL_INTERVAL = 6000;

    function hlGoTo(idx) {
        if (hlSlides.length <= 1) return;
        hlSlides[hlIdx].classList.remove('active');
        hlIdx = ((idx % hlSlides.length) + hlSlides.length) % hlSlides.length;
        hlSlides[hlIdx].classList.add('active');
        // Update all dot sets (each slide has its own dot row)
        hlAllDots.forEach(d => d.classList.remove('active'));
        hlAllDots.forEach(d => {
            if (parseInt(d.dataset.index) === hlIdx) d.classList.add('active');
        });
    }

    function hlNextSlide() {
        hlGoTo(hlIdx + 1);
    }

    function startHlAuto() {
        stopHlAuto();
        hlTimer = setInterval(hlNextSlide, HL_INTERVAL);
    }

    function stopHlAuto() {
        if (hlTimer) clearInterval(hlTimer);
    }

    // Arrow clicks
    if (hlPrev) hlPrev.addEventListener('click', () => { hlGoTo(hlIdx - 1); startHlAuto(); });
    if (hlNext) hlNext.addEventListener('click', () => { hlGoTo(hlIdx + 1); startHlAuto(); });

    // Dot clicks
    hlAllDots.forEach(dot => {
        dot.addEventListener('click', function() {
            hlGoTo(parseInt(this.dataset.index));
            startHlAuto();
        });
    });

    // Touch/swipe for highlight
    let hlTouchX = 0;
    if (hlCarousel) {
        hlCarousel.addEventListener('touchstart', e => {
            hlTouchX = e.touches[0].clientX;
        }, { passive: true });
        hlCarousel.addEventListener('touchend', e => {
            const diff = hlTouchX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 50) {
                diff > 0 ? hlGoTo(hlIdx + 1) : hlGoTo(hlIdx - 1);
                startHlAuto();
            }
        }, { passive: true });
    }

    if (hlSlides.length > 1) startHlAuto();
});
</script>
@endpush
