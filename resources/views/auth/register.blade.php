@extends('layouts.app')

@section('title', 'Daftar')

@push('styles')
<style>
    /* ── 60/30/10: White / Yellow / Orange ── */
    .register-wrap {
        background: linear-gradient(160deg, #FF8F00 0%, #FF6F00 40%, #E65100 100%);
        min-height: calc(100vh - 72px);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        padding: 2.5rem 0;
    }
    .register-wrap::before {
        content: '';
        position: absolute;
        top: -100px; left: -100px;
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(255,213,79,0.25) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .register-wrap::after {
        content: '';
        position: absolute;
        bottom: -120px; right: -80px;
        width: 450px; height: 450px;
        background: radial-gradient(circle, rgba(230,81,0,0.3) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    /* Main Layout */
    .register-container {
        display: flex;
        align-items: stretch;
        max-width: 1060px;
        width: 100%;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    /* ── Left Panel: Hero Card ── */
    .register-hero {
        flex: 0 0 260px;
        background: rgba(0,0,0,0.15);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 28px;
        padding: 2.5rem 2rem;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        position: relative;
        overflow: hidden;
        z-index: 2;
        margin-right: -30px;
    }
    .register-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 28px;
        background: linear-gradient(to top, rgba(0,0,0,0.5) 0%, transparent 60%);
        z-index: 1;
    }
    .register-hero .hero-food-ph {
        position: absolute;
        inset: 0;
        border-radius: 28px;
        z-index: 0;
        background: linear-gradient(135deg, #FF8F00 0%, #E65100 50%, #BF360C 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .register-hero .hero-food-ph i {
        font-size: 5rem;
        color: rgba(255,255,255,0.12);
    }
    .register-hero .hero-food-img {
        position: absolute;
        inset: 0;
        width: 100%; height: 100%;
        object-fit: cover;
        border-radius: 28px;
        z-index: 0;
    }
    .register-hero .hero-text {
        position: relative;
        z-index: 2;
    }
    .register-hero .hero-text h2 {
        font-weight: 800;
        font-size: 2.2rem;
        color: #fff;
        line-height: 1.05;
        margin-bottom: 0.5rem;
        letter-spacing: -1px;
    }
    .register-hero .hero-text h2 .excl { color: #FFD54F; }
    .register-hero .hero-text p {
        color: rgba(255,255,255,0.7);
        font-size: 0.82rem;
        margin-bottom: 0;
        line-height: 1.5;
    }

    /* ── Center Panel: Register Form ── */
    .register-form-panel {
        flex: 1;
        background: #ffffff;
        border-radius: 28px;
        padding: 2.5rem 2.2rem;
        position: relative;
        z-index: 3;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        max-width: 520px;
    }
    .register-form-panel h3 {
        font-weight: 800;
        color: #1a1a1a;
        font-size: 1.4rem;
        margin-bottom: 0.2rem;
    }
    .register-form-panel .reg-sub {
        color: #999;
        font-size: 0.82rem;
        margin-bottom: 1.3rem;
    }
    .register-form-panel .reg-sub a {
        color: #FF6F00;
        font-weight: 600;
        text-decoration: underline;
    }

    /* Avatar icon */
    .reg-avatar {
        width: 48px; height: 48px;
        border-radius: 50%;
        background: #FFF8E1;
        border: 2px solid #FFECB3;
        display: flex; align-items:center; justify-content:center;
        margin: 0 auto 1rem;
    }
    .reg-avatar i {
        font-size: 1.2rem;
        color: #FF6F00;
    }

    /* Input groups */
    .reg-input-group {
        position: relative;
        margin-bottom: 0.85rem;
    }
    .reg-input-group .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #bbb;
        font-size: 0.95rem;
        z-index: 2;
        pointer-events: none;
    }
    .reg-input-group .form-control,
    .reg-input-group textarea.form-control {
        background: #f8f8f8;
        border: 1.5px solid #eee;
        border-radius: 50px;
        padding: 0.7rem 1rem 0.7rem 2.6rem;
        font-size: 0.85rem;
        transition: all 0.3s;
        color: #333;
    }
    .reg-input-group textarea.form-control {
        border-radius: 16px;
        resize: none;
    }
    .reg-input-group .form-control:focus,
    .reg-input-group textarea.form-control:focus {
        background: #fff;
        border-color: #FFD54F;
        box-shadow: 0 0 0 3px rgba(255,193,7,0.12);
    }
    .reg-input-group .form-control::placeholder {
        color: #bbb;
    }

    /* Label */
    .reg-label {
        font-weight: 600;
        font-size: 0.78rem;
        color: #666;
        display: block;
        margin-bottom: 0.3rem;
    }
    .reg-label .req { color: #FF6F00; }

    /* Buttons */
    .reg-btns {
        display: flex;
        gap: 0.8rem;
        margin-top: 0.5rem;
        margin-bottom: 1rem;
    }
    .btn-reg-google {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #FFF8E1;
        border: 1.5px solid #FFECB3;
        border-radius: 50px;
        padding: 0.65rem 1rem;
        font-weight: 600;
        font-size: 0.82rem;
        color: #333;
        text-decoration: none;
        transition: all 0.3s;
    }
    .btn-reg-google:hover {
        background: #FFECB3;
        border-color: #FFD54F;
        color: #333;
        transform: translateY(-1px);
        box-shadow: 0 4px 16px rgba(255,193,7,0.15);
    }
    .btn-reg-submit {
        flex: 1;
        background: linear-gradient(135deg, #FF8F00, #FF6F00);
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 0.65rem 1rem;
        font-weight: 700;
        font-size: 0.82rem;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .btn-reg-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 24px rgba(255,111,0,0.35);
        color: #fff;
    }

    /* Divider */
    .reg-divider {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0.8rem 0;
    }
    .reg-divider hr {
        flex: 1;
        border-color: #eee;
        margin: 0;
    }
    .reg-divider span {
        color: #bbb;
        font-size: 0.72rem;
        font-weight: 500;
        white-space: nowrap;
    }

    /* Footer */
    .reg-footer {
        text-align: center;
        color: #aaa;
        font-size: 0.8rem;
    }
    .reg-footer a {
        color: #FF6F00;
        font-weight: 600;
        text-decoration: none;
    }
    .reg-footer a:hover { text-decoration: underline; }

    /* ── Right Panel ── */
    .register-side-right {
        flex: 0 0 200px;
        background: rgba(0,0,0,0.12);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 28px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 2rem 1.2rem;
        margin-left: -30px;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }
    .register-side-right::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 28px;
        background: linear-gradient(to top, rgba(0,0,0,0.4) 0%, transparent 60%);
        z-index: 1;
    }
    .register-side-right .side-ph {
        position: absolute;
        inset: 0;
        border-radius: 28px;
        z-index: 0;
        background: linear-gradient(135deg, #BF360C 0%, #E65100 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .register-side-right .side-ph i {
        font-size: 3.5rem;
        color: rgba(255,255,255,0.1);
    }
    .register-side-right .side-img {
        position: absolute;
        inset: 0;
        width: 100%; height: 100%;
        object-fit: cover;
        border-radius: 28px;
        z-index: 0;
    }
    .register-side-right .side-text {
        position: relative;
        z-index: 2;
    }
    .register-side-right .side-text h4 {
        font-weight: 800;
        font-size: 1.5rem;
        color: #fff;
        line-height: 1.1;
        letter-spacing: -0.5px;
    }
    .register-side-right .side-text p {
        color: rgba(255,255,255,0.6);
        font-size: 0.75rem;
        margin-bottom: 0;
    }

    /* ── Responsive ── */
    @media (max-width: 991.98px) {
        .register-side-right { display: none; }
        .register-hero { flex: 0 0 220px; }
    }
    @media (max-width: 767.98px) {
        .register-container {
            flex-direction: column;
            padding: 0 1rem;
        }
        .register-hero {
            flex: 0 0 auto;
            height: 160px;
            margin-right: 0;
            margin-bottom: -20px;
            border-radius: 22px 22px 0 0;
        }
        .register-form-panel {
            max-width: 100%;
            border-radius: 0 0 22px 22px;
            padding: 2rem 1.5rem;
        }
        .register-hero .hero-text h2 { font-size: 1.6rem; }
    }
</style>
@endpush

@section('content')
<div class="register-wrap">
    <div class="register-container">

        {{-- ── Left: Hero Card ── --}}
        <div class="register-hero">
            @php
                $heroImg = \App\Models\Menu::where('is_available', true)->whereNotNull('image')->inRandomOrder()->first();
            @endphp
            @if($heroImg && $heroImg->image)
                <img src="{{ $heroImg->image_url }}" alt="" class="hero-food-img">
            @else
                <div class="hero-food-ph"><i class="bi bi-person-plus"></i></div>
            @endif
            <div class="hero-text">
                <h2>Join<br>Us<span class="excl">!</span></h2>
                <p>Buat akun untuk mulai memesan makanan favoritmu.</p>
            </div>
        </div>

        {{-- ── Center: Register Form ── --}}
        <div class="register-form-panel">
            <div class="reg-avatar">
                <i class="bi bi-person-plus-fill"></i>
            </div>

            <div class="text-center">
                <h3>DAFTAR AKUN</h3>
                <p class="reg-sub">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="reg-label">Nama Lengkap <span class="req">*</span></label>
                        <div class="reg-input-group">
                            <i class="bi bi-person input-icon"></i>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   name="name" value="{{ old('name') }}" required autofocus
                                   placeholder="Nama lengkap">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="reg-label">Email <span class="req">*</span></label>
                        <div class="reg-input-group">
                            <i class="bi bi-envelope input-icon"></i>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}" required
                                   placeholder="nama@email.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="reg-label">Password <span class="req">*</span></label>
                        <div class="reg-input-group">
                            <i class="bi bi-lock input-icon"></i>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                   name="password" required
                                   placeholder="Min. 8 karakter">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="reg-label">Konfirmasi Password <span class="req">*</span></label>
                        <div class="reg-input-group">
                            <i class="bi bi-lock-fill input-icon"></i>
                            <input type="password" class="form-control"
                                   name="password_confirmation" required
                                   placeholder="Ulangi password">
                        </div>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="reg-label">No. Telepon</label>
                        <div class="reg-input-group">
                            <i class="bi bi-phone input-icon"></i>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                   name="phone" value="{{ old('phone') }}"
                                   placeholder="08xxxxxxxxxx">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="reg-label">Alamat</label>
                        <div class="reg-input-group">
                            <i class="bi bi-geo-alt input-icon" style="top:30%"></i>
                            <textarea class="form-control @error('address') is-invalid @enderror"
                                      name="address" rows="1"
                                      placeholder="Alamat (opsional)">{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="reg-btns">
                    <a href="{{ route('google.redirect') }}" class="btn-reg-google">
                        <svg width="16" height="16" viewBox="0 0 48 48">
                            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                        </svg>
                        Google
                    </a>
                    <button type="submit" class="btn-reg-submit">
                        DAFTAR <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </form>

            <div class="reg-divider">
                <hr><span>atau gunakan akun lain</span><hr>
            </div>

            <p class="reg-footer mb-0">
                Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
            </p>
        </div>

        {{-- ── Right: Branding Card ── --}}
        <div class="register-side-right d-none d-lg-flex">
            @php
                $sideImg = \App\Models\Menu::where('is_available', true)->whereNotNull('image')->inRandomOrder()->first();
            @endphp
            @if($sideImg && $sideImg->image)
                <img src="{{ $sideImg->image_url }}" alt="" class="side-img">
            @else
                <div class="side-ph"><i class="bi bi-cup-hot"></i></div>
            @endif
            <div class="side-text">
                <h4>Canteen<br>Net</h4>
                <p class="mt-1">Pesan makanan kantin secara online</p>
            </div>
        </div>

    </div>
</div>
@endsection
