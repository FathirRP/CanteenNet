@extends('layouts.seller')

@section('title', 'Keuangan Toko')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 style="font-weight:800;color:#1a1a1a;margin:0;">Keuangan — {{ $store->name }}</h5>
</div>

{{-- Balance & Revenue Summary --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-green"><i class="bi bi-wallet2"></i></div>
                <div>
                    <div class="stat-label">Saldo Tersedia</div>
                    <div class="stat-value" style="font-size:1.1rem;">Rp {{ number_format(max(0, $availableBalance), 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-blue"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <div class="stat-label">Pendapatan Kotor</div>
                    <div class="stat-value" style="font-size:1.1rem;">Rp {{ number_format($grossRevenue, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-orange"><i class="bi bi-percent"></i></div>
                <div>
                    <div class="stat-label">Potongan Pajak ({{ $taxPercent }}%)</div>
                    <div class="stat-value" style="font-size:1.1rem;">Rp {{ number_format($taxAmount, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-red"><i class="bi bi-arrow-up-circle"></i></div>
                <div>
                    <div class="stat-label">Total Ditarik</div>
                    <div class="stat-value" style="font-size:1.1rem;">Rp {{ number_format($totalApprovedWithdrawals, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Balance Breakdown --}}
<div class="admin-card mb-4" style="padding:1rem 1.5rem;">
    <div class="d-flex align-items-center gap-2 mb-2">
        <i class="bi bi-info-circle" style="color:var(--cn-primary);"></i>
        <strong style="font-size:0.88rem;">Detail Perhitungan Saldo</strong>
    </div>
    <div style="font-size:0.84rem;color:#555;line-height:1.8;">
        <div class="d-flex justify-content-between">
            <span>Pendapatan Kotor (item selesai & lunas)</span>
            <span>Rp {{ number_format($grossRevenue, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between" style="color:#dc3545;">
            <span>− Pajak Platform ({{ $taxPercent }}%)</span>
            <span>− Rp {{ number_format($taxAmount, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between" style="border-top:1px dashed #ddd;padding-top:4px;margin-top:4px;">
            <strong>Pendapatan Bersih</strong>
            <strong>Rp {{ number_format($netRevenue, 0, ',', '.') }}</strong>
        </div>
        <div class="d-flex justify-content-between" style="color:#dc3545;">
            <span>− Sudah Ditarik</span>
            <span>− Rp {{ number_format($totalApprovedWithdrawals, 0, ',', '.') }}</span>
        </div>
        @if($totalPendingWithdrawals > 0)
        <div class="d-flex justify-content-between" style="color:#b8860b;">
            <span>− Penarikan Pending</span>
            <span>− Rp {{ number_format($totalPendingWithdrawals, 0, ',', '.') }}</span>
        </div>
        @endif
        <div class="d-flex justify-content-between" style="border-top:2px solid #333;padding-top:6px;margin-top:6px;font-size:0.95rem;">
            <strong style="color:var(--cn-primary);">Saldo Tersedia</strong>
            <strong style="color:var(--cn-primary);">Rp {{ number_format(max(0, $availableBalance), 0, ',', '.') }}</strong>
        </div>
    </div>
</div>

{{-- Date Filter --}}
<div class="admin-card mb-4" style="padding:1.2rem 1.5rem;">
    <form action="{{ route('seller.finance') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Akhir</label>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i> Filter</button>
        </div>
    </form>
</div>

{{-- Revenue Stats (Period) --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-green"><i class="bi bi-graph-up"></i></div>
                <div>
                    <div class="stat-label">Pendapatan Periode</div>
                    <div class="stat-value">Rp {{ number_format($periodRevenue, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-blue"><i class="bi bi-check-circle"></i></div>
                <div>
                    <div class="stat-label">Pesanan Lunas</div>
                    <div class="stat-value">{{ $totalPaidOrders }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card-new">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-box icon-orange"><i class="bi bi-exclamation-circle"></i></div>
                <div>
                    <div class="stat-label">Belum Lunas</div>
                    <div class="stat-value">{{ $totalUnpaidOrders }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Daily Revenue --}}
    <div class="col-lg-7">
        <div class="table-glass mb-4">
            <div style="background:var(--cn-yellow-bg);border-bottom:1px solid var(--cn-yellow-light);padding:1rem 1.5rem;">
                <h5 style="font-weight:700;font-size:0.95rem;color:#1a1a1a;margin:0;"><i class="bi bi-graph-up me-2"></i>Pendapatan Harian</h5>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Tanggal</th><th class="text-end">Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse($dailyRevenue as $day)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($day->date)->format('d M Y') }}</td>
                            <td class="text-end"><strong style="color:var(--cn-primary);">Rp {{ number_format($day->revenue, 0, ',', '.') }}</strong></td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="text-center text-muted py-4">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                    @if($dailyRevenue->count() > 0)
                    <tfoot style="background:#f8f8f8;">
                        <tr>
                            <td class="text-end"><strong>Total:</strong></td>
                            <td class="text-end"><strong style="color:var(--cn-primary);font-size:1.05rem;">Rp {{ number_format($periodRevenue, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    {{-- Request Withdrawal --}}
    <div class="col-lg-5">
        <div class="admin-card mb-4" style="padding:1.5rem;">
            <h6 style="font-weight:700;color:#1a1a1a;margin-bottom:0.3rem;"><i class="bi bi-arrow-up-right-circle me-2" style="color:var(--cn-primary);"></i>Ajukan Penarikan</h6>
            <p style="font-size:0.82rem;color:#888;margin-bottom:1rem;">Saldo tersedia: <strong style="color:var(--cn-primary);">Rp {{ number_format(max(0, $availableBalance), 0, ',', '.') }}</strong></p>

            @if($availableBalance < 1000)
                <div style="background:#FFF8E1;border:1px solid #FFECB3;border-radius:12px;padding:1rem;text-align:center;">
                    <i class="bi bi-info-circle" style="color:#FF8F00;font-size:1.3rem;"></i>
                    <p style="font-size:0.84rem;color:#666;margin:0.5rem 0 0;">
                        @if($grossRevenue == 0)
                            Belum ada pendapatan. Saldo akan terisi otomatis saat pesanan diselesaikan & dibayar.
                        @elseif($netRevenue > 0 && $totalPendingWithdrawals > 0)
                            Saldo sedang diproses untuk penarikan sebelumnya. Tunggu penarikan pending diselesaikan.
                        @else
                            Saldo minimum untuk penarikan adalah Rp 1.000.
                        @endif
                    </p>
                </div>
            @else
                <form action="{{ route('seller.withdrawal.request') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Jumlah (Rp)</label>
                        <input type="number" name="amount" class="form-control" min="1000" max="{{ max(0, floor($availableBalance)) }}" placeholder="Minimal Rp 1.000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Metode Penarikan</label>
                        <select name="method" id="withdrawMethod" class="form-select" required onchange="toggleMethodFields()">
                            <option value="cash">Cash (Ambil Langsung)</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>
                    <div id="transferFields" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label">Nama Bank</label>
                            <input type="text" name="bank_name" class="form-control" placeholder="BCA, BNI, Mandiri, dll">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor Rekening</label>
                            <input type="text" name="account_number" class="form-control" placeholder="1234567890">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Atas Nama</label>
                            <input type="text" name="account_name" class="form-control" placeholder="Nama pemilik rekening">
                        </div>
                    </div>
                    <div id="qrisFields" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label">Nama Akun QRIS</label>
                            <input type="text" name="account_name" class="form-control" placeholder="Nama toko/merchant QRIS">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan (opsional)</label>
                        <textarea name="notes" class="form-control" rows="2" maxlength="500" placeholder="Catatan tambahan..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-send me-1"></i> Ajukan Penarikan</button>
                </form>
            @endif
        </div>
    </div>
</div>

{{-- Deposit History --}}
<div class="table-glass mb-4">
    <div style="background:var(--cn-yellow-bg);border-bottom:1px solid var(--cn-yellow-light);padding:1rem 1.5rem;">
        <h5 style="font-weight:700;font-size:0.95rem;color:#1a1a1a;margin:0;"><i class="bi bi-journal-text me-2"></i>Riwayat Setoran dari Admin</h5>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th class="text-end">Gross</th>
                    <th class="text-center">Pajak</th>
                    <th class="text-end">Net (Anda Terima)</th>
                    <th class="text-center">Item</th>
                    <th class="text-center">Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($deposits as $dep)
                <tr>
                    <td style="font-size:0.85rem;">{{ $dep->period_start->format('d/m') }} - {{ $dep->period_end->format('d/m/Y') }}</td>
                    <td class="text-end">Rp {{ number_format($dep->gross_amount, 0, ',', '.') }}</td>
                    <td class="text-center"><span class="badge bg-warning text-dark">{{ $dep->tax_percent }}%</span></td>
                    <td class="text-end"><strong style="color:var(--cn-primary);">Rp {{ number_format($dep->net_amount, 0, ',', '.') }}</strong></td>
                    <td class="text-center">{{ $dep->items_sold }}</td>
                    <td class="text-center">
                        @if($dep->status === 'confirmed')
                            <span class="badge bg-success">Dikonfirmasi</span>
                        @elseif($dep->status === 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @else
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>
                    <td style="font-size:0.85rem;">{{ $dep->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada setoran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Withdrawal History --}}
<div class="table-glass mb-4">
    <div style="background:var(--cn-yellow-bg);border-bottom:1px solid var(--cn-yellow-light);padding:1rem 1.5rem;">
        <h5 style="font-weight:700;font-size:0.95rem;color:#1a1a1a;margin:0;"><i class="bi bi-arrow-up-right-circle me-2"></i>Riwayat Penarikan</h5>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th class="text-end">Jumlah</th>
                    <th>Metode</th>
                    <th>Detail</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($withdrawals as $wd)
                <tr>
                    <td style="font-size:0.85rem;">{{ $wd->created_at->format('d M Y H:i') }}</td>
                    <td class="text-end"><strong>Rp {{ number_format($wd->amount, 0, ',', '.') }}</strong></td>
                    <td>
                        @if($wd->method === 'cash') <span class="badge bg-success">Cash</span>
                        @elseif($wd->method === 'transfer') <span class="badge bg-primary">Transfer</span>
                        @else <span class="badge bg-info text-dark">QRIS</span>
                        @endif
                    </td>
                    <td style="font-size:0.82rem;">
                        @if($wd->method === 'transfer')
                            {{ $wd->bank_name }} — {{ $wd->account_number }}
                            <br><small class="text-muted">a.n. {{ $wd->account_name }}</small>
                        @elseif($wd->method === 'qris')
                            QRIS {{ $wd->account_name }}
                        @else
                            Cash pickup
                        @endif
                        @if($wd->notes) <br><small class="text-muted">{{ $wd->notes }}</small> @endif
                    </td>
                    <td class="text-center">
                        @if($wd->status === 'approved')
                            <span class="badge bg-success">Disetujui</span>
                        @elseif($wd->status === 'pending')
                            <span class="badge bg-warning text-dark">Menunggu</span>
                        @else
                            <span class="badge bg-danger">Ditolak</span>
                            @if($wd->admin_notes) <br><small class="text-muted">{{ $wd->admin_notes }}</small> @endif
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada penarikan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleMethodFields() {
    const method = document.getElementById('withdrawMethod').value;
    document.getElementById('transferFields').style.display = method === 'transfer' ? 'block' : 'none';
    document.getElementById('qrisFields').style.display = method === 'qris' ? 'block' : 'none';
}
</script>
@endsection
