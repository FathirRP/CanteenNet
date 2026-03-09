@extends('layouts.app')

@section('title', 'Login')

@push('styles')
<style>
    /* ── 60/30/10: White / Yellow / Orange ── */
    .login-wrap {
        background: linear-gradient(160deg, #FF8F00 0%, #FF6F00 40%, #E65100 100%);
        min-height: calc(100vh - 72px);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        padding: 2.5rem 0;
    }
    .login-wrap::before {
        content: '';
        position: absolute;
        top: -100px; left: -100px;
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(255,213,79,0.25) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .login-wrap::after {
        content: '';
        position: absolute;
        bottom: -120px; right: -80px;
        width: 450px; height: 450px;
        background: radial-gradient(circle, rgba(230,81,0,0.3) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    /* Main Layout */
    .login-container {
        display: flex;
        align-items: stretch;
        max-width: 960px;
        width: 100%;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    /* ── Left Panel: Welcome Card ── */
    .login-hero {
        flex: 0 0 280px;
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
    .login-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 28px;
        background: linear-gradient(to top, rgba(0,0,0,0.5) 0%, transparent 60%);
        z-index: 1;
    }
    .login-hero .hero-food-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 28px;
        z-index: 0;
    }
    .login-hero .hero-food-ph {
        position: absolute;
        inset: 0;
        border-radius: 28px;
        z-index: 0;
        background: linear-gradient(135deg, #FF8F00 0%, #E65100 50%, #BF360C 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .login-hero .hero-food-ph i {
        font-size: 6rem;
        color: rgba(255,255,255,0.12);
    }
    .login-hero .hero-text {
        position: relative;
        z-index: 2;
    }
    .login-hero .hero-text h2 {
        font-weight: 800;
        font-size: 2.8rem;
        color: #fff;
        line-height: 1.05;
        margin-bottom: 0.5rem;
        letter-spacing: -1px;
    }
    .login-hero .hero-text h2 .excl {
        color: #FFD54F;
    }
    .login-hero .hero-text p {
        color: rgba(255,255,255,0.7);
        font-size: 0.85rem;
        margin-bottom: 0;
        line-height: 1.5;
    }

    /* ── Center Panel: Login Form ── */
    .login-form-panel {
        flex: 1;
        background: #ffffff;
        border-radius: 28px;
        padding: 2.8rem 2.5rem;
        position: relative;
        z-index: 3;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        max-width: 420px;
    }
    .login-form-panel h3 {
        font-weight: 800;
        color: #1a1a1a;
        font-size: 1.5rem;
        margin-bottom: 0.2rem;
    }
    .login-form-panel .login-sub {
        color: #999;
        font-size: 0.85rem;
        margin-bottom: 1.5rem;
    }
    .login-form-panel .login-sub a {
        color: #FF6F00;
        font-weight: 600;
        text-decoration: underline;
    }

    /* Avatar icon */
    .login-avatar {
        width: 52px; height: 52px;
        border-radius: 50%;
        background: #FFF8E1;
        border: 2px solid #FFECB3;
        display: flex; align-items:center; justify-content:center;
        margin: 0 auto 1.2rem;
    }
    .login-avatar i {
        font-size: 1.4rem;
        color: #FF6F00;
    }

    /* Input groups */
    .login-input-group {
        position: relative;
        margin-bottom: 1rem;
    }
    .login-input-group .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #bbb;
        font-size: 1rem;
        z-index: 2;
        pointer-events: none;
    }
    .login-input-group .form-control {
        background: #f8f8f8;
        border: 1.5px solid #eee;
        border-radius: 50px;
        padding: 0.75rem 1rem 0.75rem 2.8rem;
        font-size: 0.9rem;
        transition: all 0.3s;
        color: #333;
    }
    .login-input-group .form-control:focus {
        background: #fff;
        border-color: #FFD54F;
        box-shadow: 0 0 0 3px rgba(255,193,7,0.12);
    }
    .login-input-group .form-control::placeholder {
        color: #bbb;
    }
    .login-input-group .toggle-pw {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #bbb;
        cursor: pointer;
        font-size: 1rem;
        z-index: 2;
        padding: 0;
    }
    .login-input-group .toggle-pw:hover { color: #FF6F00; }

    /* Remember & forgot */
    .login-options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.2rem;
    }
    .login-options .form-check-label {
        font-size: 0.82rem;
        color: #888;
    }
    .login-options .form-check-input:checked {
        background-color: #FF6F00;
        border-color: #FF6F00;
    }

    /* Buttons row */
    .login-btns {
        display: flex;
        gap: 0.8rem;
        margin-bottom: 1.2rem;
    }
    .btn-login-google {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #FFF8E1;
        border: 1.5px solid #FFECB3;
        border-radius: 50px;
        padding: 0.7rem 1rem;
        font-weight: 600;
        font-size: 0.85rem;
        color: #333;
        text-decoration: none;
        transition: all 0.3s;
    }
    .btn-login-google:hover {
        background: #FFECB3;
        border-color: #FFD54F;
        color: #333;
        transform: translateY(-1px);
        box-shadow: 0 4px 16px rgba(255,193,7,0.15);
    }
    .btn-login-submit {
        flex: 1;
        background: linear-gradient(135deg, #FF8F00, #FF6F00);
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 0.7rem 1rem;
        font-weight: 700;
        font-size: 0.85rem;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .btn-login-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 24px rgba(255,111,0,0.35);
        color: #fff;
    }

    /* Divider */
    .login-divider {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 1rem 0;
    }
    .login-divider hr {
        flex: 1;
        border-color: #eee;
        margin: 0;
    }
    .login-divider span {
        color: #bbb;
        font-size: 0.75rem;
        font-weight: 500;
        white-space: nowrap;
    }

    /* Footer link */
    .login-footer {
        text-align: center;
        color: #aaa;
        font-size: 0.82rem;
    }
    .login-footer a {
        color: #FF6F00;
        font-weight: 600;
        text-decoration: none;
    }
    .login-footer a:hover {
        text-decoration: underline;
    }

    /* ── Right Panel (optional branding) ── */
    .login-side-right {
        flex: 0 0 280px;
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
        padding: 2rem 1.2rem 2rem 2.5rem;
        margin-left: -30px;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }
    .login-side-right::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 28px;
        background: linear-gradient(to top, rgba(0,0,0,0.4) 0%, transparent 60%);
        z-index: 1;
    }
    .login-side-right .side-img {
        position: absolute;
        inset: 0;
        width: 100%; height: 100%;
        object-fit: cover;
        border-radius: 28px;
        z-index: 0;
    }
    .login-side-right .side-ph {
        position: absolute;
        inset: 0;
        border-radius: 28px;
        z-index: 0;
        background: linear-gradient(135deg, #BF360C 0%, #E65100 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .login-side-right .side-ph i {
        font-size: 4rem;
        color: rgba(255,255,255,0.1);
    }
    .login-side-right .side-text {
        position: relative;
        z-index: 2;
    }
    .login-side-right .side-text h4 {
        font-weight: 800;
        font-size: 1.6rem;
        color: #fff;
        line-height: 1.1;
        letter-spacing: -0.5px;
    }
    .login-side-right .side-text p {
        color: rgba(255,255,255,0.6);
        font-size: 0.78rem;
        margin-bottom: 0;
    }

    /* ── Responsive ── */
    @media (max-width: 991.98px) {
        .login-side-right { display: none; }
        .login-hero { flex: 0 0 260px; }
    }
    @media (max-width: 767.98px) {
        .login-container {
            flex-direction: column;
            padding: 0 1rem;
        }
        .login-hero {
            flex: 0 0 auto;
            height: 180px;
            margin-right: 0;
            margin-bottom: -20px;
            border-radius: 22px 22px 0 0;
        }
        .login-form-panel {
            max-width: 100%;
            border-radius: 0 0 22px 22px;
            padding: 2rem 1.5rem;
        }
        .login-hero .hero-text h2 { font-size: 2rem; }
    }

    /* ── Quick Login (Dev Only) ── */
    .quick-login-section {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }
    .ql-dropdown {
        flex: 1;
        position: relative;
    }
    .btn-ql-role {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        width: 100%;
        background: color-mix(in srgb, var(--ql-color) 8%, #fff);
        border: 1.5px solid color-mix(in srgb, var(--ql-color) 25%, transparent);
        border-radius: 50px;
        padding: 0.55rem 0.6rem;
        font-weight: 700;
        font-size: 0.72rem;
        color: var(--ql-color);
        cursor: pointer;
        transition: all 0.25s;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .btn-ql-role:hover {
        background: color-mix(in srgb, var(--ql-color) 15%, #fff);
        border-color: var(--ql-color);
        transform: translateY(-1px);
        box-shadow: 0 4px 14px color-mix(in srgb, var(--ql-color) 20%, transparent);
    }
    .btn-ql-role i { font-size: 0.85rem; }
    .btn-ql-role .bi-chevron-down { font-size: 0.6rem; margin-left: 2px; }
    .ql-dropdown-menu {
        display: none;
        position: absolute;
        bottom: calc(100% + 6px);
        left: 50%;
        transform: translateX(-50%);
        min-width: 200px;
        background: #fff;
        border: 1.5px solid #eee;
        border-radius: 14px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        z-index: 50;
        overflow: hidden;
        animation: qlFadeIn 0.15s ease;
    }
    .ql-dropdown.open .ql-dropdown-menu { display: block; }
    @keyframes qlFadeIn {
        from { opacity: 0; transform: translateX(-50%) translateY(4px); }
        to { opacity: 1; transform: translateX(-50%) translateY(0); }
    }
    .ql-dropdown-menu .ql-dd-item {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
        background: #fff;
        border: none;
        padding: 0.55rem 1rem;
        cursor: pointer;
        transition: background 0.15s;
    }
    .ql-dropdown-menu .ql-dd-item + .ql-dd-item {
        border-top: 1px solid #f0f0f0;
    }
    .ql-dropdown-menu .ql-dd-item:hover {
        background: color-mix(in srgb, var(--ql-color) 7%, #fff);
    }
    .ql-dropdown-menu .ql-dd-name {
        font-weight: 600;
        font-size: 0.8rem;
        color: #333;
    }
    .ql-dropdown-menu .ql-dd-email {
        font-size: 0.7rem;
        color: #999;
    }
</style>
@endpush

@section('content')
<div class="login-wrap">
    <div class="login-container">

        {{-- ── Left: Welcome Card ── --}}
        <div class="login-hero">
            @php
                $heroImg = \App\Models\Menu::where('is_available', true)->whereNotNull('image')->inRandomOrder()->first();
            @endphp
            @if($heroImg && $heroImg->image)
                <img src="{{ $heroImg->image_url }}" alt="" class="hero-food-img">
            @else
                <div class="hero-food-ph"><i class="bi bi-egg-fried"></i></div>
            @endif
            <div class="hero-text">
                <h2>Wel<br>come<span class="excl">!</span></h2>
                <p>Silakan masuk untuk memesan makanan favoritmu.</p>
            </div>
        </div>

        {{-- ── Center: Login Form ── --}}
        <div class="login-form-panel">
            <div class="login-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div class="text-center">
                <h3>SIGN IN</h3>
                <p class="login-sub">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="login-input-group">
                    <i class="bi bi-person input-icon"></i>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}" required autofocus
                           placeholder="Enter Username">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="login-input-group">
                    <i class="bi bi-lock input-icon"></i>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                           id="loginPassword" name="password" required
                           placeholder="Enter Password">
                    <button type="button" class="toggle-pw" onclick="togglePw()">
                        <i class="bi bi-eye" id="pwIcon"></i>
                    </button>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="login-options">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                </div>

                <div class="login-btns">
                    <a href="{{ route('google.redirect') }}" class="btn-login-google">
                        <svg width="18" height="18" viewBox="0 0 48 48">
                            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                        </svg>
                        Google
                    </a>
                    <button type="submit" class="btn-login-submit">
                        MASUK <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </form>

            @if(app()->environment('local'))
            <div class="login-divider">
                <hr><span>Quick Login (Dev Only)</span><hr>
            </div>

            @php
                $devUsers = \App\Models\User::select('id','name','email','role')->orderByRaw("FIELD(role, 'admin', 'seller', 'customer')")->get()->groupBy('role');
                $roleLabels = ['admin' => 'Admin', 'seller' => 'Seller', 'customer' => 'Customer'];
                $roleIcons = ['admin' => 'bi-shield-lock-fill', 'seller' => 'bi-shop', 'customer' => 'bi-person-fill'];
                $roleColors = ['admin' => '#dc3545', 'seller' => '#198754', 'customer' => '#0d6efd'];
            @endphp

            <div class="quick-login-section">
                @foreach($devUsers as $role => $users)
                    <div class="ql-dropdown" style="--ql-color: {{ $roleColors[$role] }}">
                        @if($users->count() === 1)
                            <form method="POST" action="{{ route('quick-login') }}">
                                @csrf
                                <input type="hidden" name="email" value="{{ $users->first()->email }}">
                                <button type="submit" class="btn-ql-role">
                                    <i class="bi {{ $roleIcons[$role] }}"></i>
                                    {{ $roleLabels[$role] }}
                                </button>
                            </form>
                        @else
                            <button type="button" class="btn-ql-role" onclick="toggleQlDropdown(this)">
                                <i class="bi {{ $roleIcons[$role] }}"></i>
                                {{ $roleLabels[$role] }}
                                <i class="bi bi-chevron-down"></i>
                            </button>
                            <div class="ql-dropdown-menu">
                                @foreach($users as $u)
                                    <form method="POST" action="{{ route('quick-login') }}">
                                        @csrf
                                        <input type="hidden" name="email" value="{{ $u->email }}">
                                        <button type="submit" class="ql-dd-item">
                                            <span class="ql-dd-name">{{ $u->name }}</span>
                                            <span class="ql-dd-email">{{ $u->email }}</span>
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
            @else
            <div class="login-divider">
                <hr><span>atau gunakan akun lain</span><hr>
            </div>
            @endif

            <p class="login-footer mb-0">
                Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
            </p>
        </div>

        {{-- ── Right: Branding Card ── --}}
        <div class="login-side-right d-none d-lg-flex">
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

<script>
function togglePw() {
    const inp = document.getElementById('loginPassword');
    const icon = document.getElementById('pwIcon');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        inp.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
function toggleQlDropdown(btn) {
    const dropdown = btn.closest('.ql-dropdown');
    const wasOpen = dropdown.classList.contains('open');
    document.querySelectorAll('.ql-dropdown.open').forEach(d => d.classList.remove('open'));
    if (!wasOpen) dropdown.classList.add('open');
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('.ql-dropdown')) {
        document.querySelectorAll('.ql-dropdown.open').forEach(d => d.classList.remove('open'));
    }
});
</script>
@endsection
