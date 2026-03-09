@extends('layouts.app')

@section('title', 'Saldo Virtual')

@push('styles')
<style>
    .balance-hero {
        background: linear-gradient(135deg, #FF8F00 0%, #FF6F00 50%, #E65100 100%);
        border-radius: 24px;
        padding: 2.2rem 2rem;
        color: #fff;
        position: relative;
        overflow: hidden;
        margin-bottom: 2rem;
    }
    .balance-hero::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 200px; height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
        border-radius: 50%;
    }
    .balance-hero::after {
        content: '';
        position: absolute;
        bottom: -30px; left: 30%;
        width: 150px; height: 150px;
        background: radial-gradient(circle, rgba(255,213,79,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    .balance-hero .balance-label {
        font-size: 0.85rem;
        opacity: 0.8;
        font-weight: 500;
        position: relative;
        z-index: 1;
    }
    .balance-hero .balance-amount {
        font-size: 2.5rem;
        font-weight: 800;
        letter-spacing: -1px;
        position: relative;
        z-index: 1;
    }
    .balance-hero .balance-user {
        font-size: 0.85rem;
        opacity: 0.7;
        position: relative;
        z-index: 1;
    }
    .balance-hero .balance-icon {
        position: absolute;
        right: 2rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 5rem;
        opacity: 0.1;
    }

    .topup-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 2px 16px rgba(0,0,0,0.04);
    }
    .topup-card h5 {
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 1.2rem;
    }

    .amount-preset {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 1rem;
    }
    .amount-btn {
        background: #f8f8f8;
        border: 2px solid #eee;
        border-radius: 14px;
        padding: 0.8rem 0.5rem;
        text-align: center;
        font-weight: 700;
        font-size: 0.88rem;
        color: #555;
        cursor: pointer;
        transition: all 0.25s;
    }
    .amount-btn:hover {
        border-color: #FFECB3;
        background: #FFF8E1;
        color: #FF6F00;
    }
    .amount-btn.active {
        border-color: #FF6F00;
        background: #FFF8E1;
        color: #FF6F00;
        box-shadow: 0 4px 16px rgba(255,111,0,0.12);
    }

    .topup-input {
        background: #f8f8f8;
        border: 2px solid #eee;
        border-radius: 14px;
        padding: 0.8rem 1rem 0.8rem 3rem;
        font-size: 1.1rem;
        font-weight: 700;
        width: 100%;
        transition: all 0.3s;
    }
    .topup-input:focus {
        background: #fff;
        border-color: #FFD54F;
        box-shadow: 0 0 0 3px rgba(255,193,7,0.12);
        outline: none;
    }
    .topup-input-wrap {
        position: relative;
    }
    .topup-input-wrap .prefix {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        font-weight: 700;
        color: #999;
        font-size: 1rem;
    }

    .btn-topup {
        background: linear-gradient(135deg, #FF8F00, #FF6F00);
        color: #fff;
        border: none;
        border-radius: 14px;
        padding: 0.75rem 2rem;
        font-weight: 700;
        font-size: 0.95rem;
        width: 100%;
        transition: all 0.3s;
    }
    .btn-topup:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 24px rgba(255,111,0,0.35);
        color: #fff;
    }

    .info-card {
        background: #FFF8E1;
        border: 1px solid #FFECB3;
        border-radius: 16px;
        padding: 1.2rem;
    }
    .info-card h6 {
        font-weight: 700;
        font-size: 0.88rem;
        color: #1a1a1a;
        margin-bottom: 0.6rem;
    }
    .info-card ul {
        margin-bottom: 0;
        padding-left: 1.2rem;
    }
    .info-card li {
        font-size: 0.82rem;
        color: #666;
        margin-bottom: 0.3rem;
    }

    /* Request history */
    .req-table {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 2px 16px rgba(0,0,0,0.04);
    }
    .req-table .table { margin-bottom: 0; }
    .req-table .table thead th {
        background: #FFF8E1;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        color: #888;
        border-bottom: 1px solid #FFECB3;
        padding: 0.75rem 1rem;
    }
    .req-table .table tbody td {
        font-size: 0.85rem;
        color: #555;
        padding: 0.7rem 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f5f5f5;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <h2 class="page-title mb-4"><i class="bi bi-wallet2"></i> Saldo Virtual</h2>

    {{-- Balance Card --}}
    <div class="balance-hero">
        <div class="balance-label">Saldo Anda</div>
        <div class="balance-amount">Rp {{ number_format($user->balance, 0, ',', '.') }}</div>
        <div class="balance-user"><i class="bi bi-person-circle me-1"></i> {{ $user->name }} &bull; {{ $user->email }}</div>
        <i class="bi bi-wallet2 balance-icon"></i>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            {{-- Top Up Form --}}
            <div class="topup-card">
                <h5><i class="bi bi-plus-circle me-2" style="color:#FF6F00;"></i>Top Up Saldo</h5>

                <form action="{{ route('balance.topup') }}" method="POST">
                    @csrf

                    <p style="color:#888;font-size:0.85rem;margin-bottom:1rem;">Pilih nominal atau masukkan jumlah top-up:</p>

                    <div class="amount-preset">
                        <div class="amount-btn" data-amount="10000">Rp 10.000</div>
                        <div class="amount-btn" data-amount="20000">Rp 20.000</div>
                        <div class="amount-btn" data-amount="50000">Rp 50.000</div>
                        <div class="amount-btn" data-amount="100000">Rp 100.000</div>
                        <div class="amount-btn" data-amount="200000">Rp 200.000</div>
                        <div class="amount-btn" data-amount="500000">Rp 500.000</div>
                    </div>

                    <div class="topup-input-wrap mb-3">
                        <span class="prefix">Rp</span>
                        <input type="number" name="amount" id="topupAmount" class="topup-input @error('amount') is-invalid @enderror"
                               value="{{ old('amount') }}" placeholder="Masukkan jumlah" min="10000" max="1000000" required>
                    </div>
                    @error('amount')
                        <div class="text-danger mb-3" style="font-size:0.82rem;margin-top:-0.5rem;">{{ $message }}</div>
                    @enderror

                    <button type="submit" class="btn-topup">
                        <i class="bi bi-send me-1"></i> Ajukan Top Up
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            {{-- Info --}}
            <div class="info-card mb-3">
                <h6><i class="bi bi-info-circle me-1" style="color:#FF6F00;"></i> Tentang Saldo Virtual</h6>
                <ul>
                    <li>Saldo virtual digunakan untuk membayar pesanan di kantin.</li>
                    <li>Permintaan top-up harus <strong>disetujui admin</strong> terlebih dahulu.</li>
                    <li>Setelah disetujui, saldo akan otomatis bertambah.</li>
                    <li>Pesanan yang dibatalkan akan mengembalikan saldo secara otomatis.</li>
                    <li>Minimum top-up: <strong>Rp 10.000</strong></li>
                    <li>Maksimum top-up: <strong>Rp 1.000.000</strong></li>
                </ul>
            </div>

            <div class="info-card" style="background:#E8F5E9;border-color:#C8E6C9;">
                <h6><i class="bi bi-shield-check me-1" style="color:#2E7D32;"></i> Keuntungan Saldo</h6>
                <ul>
                    <li>Pembayaran <strong>instan</strong> tanpa menunggu konfirmasi.</li>
                    <li>Pesanan langsung berstatus <strong>Lunas</strong>.</li>
                    <li>Tidak perlu membawa uang tunai ke kantin.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Request History --}}
    <div class="req-table mt-4">
        <div style="padding:1rem 1.2rem;border-bottom:1px solid #eee;">
            <h5 style="margin:0;font-weight:800;font-size:1rem;color:#1a1a1a;">
                <i class="bi bi-clock-history me-1" style="color:#FF6F00;"></i> Riwayat Permintaan Top-Up
            </h5>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topupRequests as $req)
                        <tr>
                            <td>{{ $req->created_at->format('d M Y, H:i') }}</td>
                            <td style="font-weight:700;color:#FF6F00;">Rp {{ number_format($req->amount, 0, ',', '.') }}</td>
                            <td>
                                @switch($req->status)
                                    @case('pending')
                                        <span class="badge" style="background:rgba(240,173,78,0.15);color:#b8860b;font-size:0.78rem;padding:0.35em 0.7em;">
                                            <i class="bi bi-hourglass-split"></i> Menunggu
                                        </span>
                                        @break
                                    @case('approved')
                                        <span class="badge" style="background:rgba(45,106,79,0.12);color:#2d6a4f;font-size:0.78rem;padding:0.35em 0.7em;">
                                            <i class="bi bi-check-circle"></i> Disetujui
                                        </span>
                                        @break
                                    @case('rejected')
                                        <span class="badge" style="background:rgba(220,47,2,0.1);color:#dc2f02;font-size:0.78rem;padding:0.35em 0.7em;">
                                            <i class="bi bi-x-circle"></i> Ditolak
                                        </span>
                                        @break
                                @endswitch
                            </td>
                            <td style="font-size:0.82rem;color:#888;">
                                @if($req->status === 'rejected' && $req->notes)
                                    {{ $req->notes }}
                                @elseif($req->status === 'approved' && $req->processed_at)
                                    Disetujui {{ $req->processed_at->format('d M Y, H:i') }}
                                @elseif($req->status === 'pending')
                                    Menunggu persetujuan admin
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4" style="color:#ccc;">
                                <i class="bi bi-inbox" style="font-size:1.5rem;display:block;margin-bottom:0.3rem;"></i>
                                Belum ada riwayat permintaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Preset amount click
    document.querySelectorAll('.amount-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('topupAmount').value = this.dataset.amount;
        });
    });

    // Sync input with preset buttons
    document.getElementById('topupAmount').addEventListener('input', function() {
        const val = parseInt(this.value);
        document.querySelectorAll('.amount-btn').forEach(b => {
            b.classList.toggle('active', parseInt(b.dataset.amount) === val);
        });
    });
</script>
@endpush
@endsection
