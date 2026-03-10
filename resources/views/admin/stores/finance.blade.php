@extends('layouts.admin')

@section('title', 'Keuangan Toko: ' . $store->name)

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('admin.stores.show', $store) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    <h5 style="font-weight:800;color:#1a1a1a;margin:0;">Keuangan — {{ $store->name }}</h5>
</div>

{{-- Balance Overview --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="padding:1.2rem 1.3rem;">
            <div class="d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;border-radius:14px;background:linear-gradient(135deg,#4CAF50,#43A047);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.2rem;">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <div style="font-size:0.75rem;color:#999;font-weight:600;">Total Gross</div>
                    <div style="font-size:1.05rem;font-weight:800;color:#1a1a1a;">Rp {{ number_format($totalGross, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="padding:1.2rem 1.3rem;">
            <div class="d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;border-radius:14px;background:linear-gradient(135deg,#1A56DB,#1E3A8A);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.2rem;">
                    <i class="bi bi-percent"></i>
                </div>
                <div>
                    <div style="font-size:0.75rem;color:#999;font-weight:600;">Total Pajak ({{ $taxPercent }}%)</div>
                    <div style="font-size:1.05rem;font-weight:800;color:#1a1a1a;">Rp {{ number_format($totalTax, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="padding:1.2rem 1.3rem;">
            <div class="d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;border-radius:14px;background:linear-gradient(135deg,#2196F3,#1565C0);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.2rem;">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div>
                    <div style="font-size:0.75rem;color:#999;font-weight:600;">Saldo Toko (Net)</div>
                    <div style="font-size:1.05rem;font-weight:800;color:#1a1a1a;">Rp {{ number_format($storeBalance, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="padding:1.2rem 1.3rem;">
            <div class="d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;border-radius:14px;background:linear-gradient(135deg,#9C27B0,#7B1FA2);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.2rem;">
                    <i class="bi bi-arrow-up-circle"></i>
                </div>
                <div>
                    <div style="font-size:0.75rem;color:#999;font-weight:600;">Total Ditarik</div>
                    <div style="font-size:1.05rem;font-weight:800;color:#1a1a1a;">Rp {{ number_format($totalWithdrawn, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Daily Sales --}}
    <div class="col-lg-7">
        <div class="table-glass mb-4">
            <div style="background:var(--cn-yellow-bg);border-bottom:1px solid var(--cn-yellow-light);padding:1rem 1.5rem;display:flex;justify-content:space-between;align-items:center;">
                <h5 style="font-weight:700;font-size:0.95rem;color:#1a1a1a;margin:0;"><i class="bi bi-cart-check me-2"></i>Penjualan Harian</h5>
                <form action="{{ route('admin.stores.finance', $store) }}" method="GET" class="d-flex gap-2 align-items-center">
                    <input type="date" name="date" class="form-control form-control-sm" value="{{ $date }}" style="width:160px;border-radius:10px;font-size:0.82rem;">
                    <button class="btn btn-sm btn-primary" style="border-radius:10px;font-size:0.78rem;white-space:nowrap;"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dailyByMenu as $item)
                        <tr>
                            <td><strong>{{ $item['name'] }}</strong></td>
                            <td class="text-center">{{ $item['quantity'] }}</td>
                            <td class="text-end"><strong style="color:var(--cn-primary);">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Tidak ada penjualan pada tanggal ini.</td></tr>
                        @endforelse
                    </tbody>
                    @if($dailyByMenu->count())
                    <tfoot style="background:#f8f8f8;">
                        <tr>
                            <td><strong>Total</strong></td>
                            <td class="text-center"><strong>{{ $dailyItemsCount }}</strong></td>
                            <td class="text-end"><strong style="color:var(--cn-primary);font-size:1.05rem;">Rp {{ number_format($dailyGross, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    {{-- Create Deposit --}}
    <div class="col-lg-5">
        <div class="admin-card mb-4" style="padding:1.5rem;">
            <h6 style="font-weight:700;color:#1a1a1a;margin-bottom:1rem;"><i class="bi bi-plus-circle me-2" style="color:var(--cn-primary);"></i>Buat Setoran Baru</h6>
            <p style="font-size:0.82rem;color:#888;margin-bottom:1rem;">Hitung otomatis dari pesanan lunas dalam periode. Pajak layanan: <strong>{{ $taxPercent }}%</strong></p>
            <form action="{{ route('admin.stores.deposit', $store) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Periode Mulai</label>
                    <input type="date" name="period_start" class="form-control" value="{{ now()->startOfMonth()->toDateString() }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Periode Akhir</label>
                    <input type="date" name="period_end" class="form-control" value="{{ now()->toDateString() }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea name="notes" class="form-control" rows="2" maxlength="500" placeholder="Catatan tambahan..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100" onclick="return confirm('Buat setoran untuk periode ini? Akan menghitung secara otomatis dari pesanan lunas.')"><i class="bi bi-check-circle me-1"></i> Buat Setoran</button>
            </form>
        </div>

        {{-- Tax Rate --}}
        <div class="admin-card" style="padding:1.2rem 1.5rem;">
            <h6 style="font-weight:700;color:#1a1a1a;margin-bottom:0.8rem;"><i class="bi bi-gear me-2" style="color:var(--cn-primary);"></i>Tarif Pajak Layanan</h6>
            <form action="{{ route('admin.tax.update') }}" method="POST" class="d-flex gap-2">
                @csrf
                <div class="input-group">
                    <input type="number" name="tax_percent" class="form-control" value="{{ $taxPercent }}" min="0" max="100" step="0.1" required>
                    <span class="input-group-text">%</span>
                </div>
                <button type="submit" class="btn btn-sm btn-warning" style="white-space:nowrap;" onclick="return confirm('Ubah tarif pajak?')"><i class="bi bi-check"></i> Simpan</button>
            </form>
        </div>
    </div>
</div>

{{-- Deposit History --}}
<div class="table-glass mt-4 mb-4">
    <div style="background:var(--cn-yellow-bg);border-bottom:1px solid var(--cn-yellow-light);padding:1rem 1.5rem;">
        <h5 style="font-weight:700;font-size:0.95rem;color:#1a1a1a;margin:0;"><i class="bi bi-journal-text me-2"></i>Riwayat Setoran</h5>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th class="text-end">Gross</th>
                    <th class="text-center">Pajak</th>
                    <th class="text-end">Net</th>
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
                    <td style="font-size:0.85rem;">{{ $dep->created_at->format('d M Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data setoran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Withdrawal Requests --}}
<div class="table-glass mb-4">
    <div style="background:var(--cn-yellow-bg);border-bottom:1px solid var(--cn-yellow-light);padding:1rem 1.5rem;">
        <h5 style="font-weight:700;font-size:0.95rem;color:#1a1a1a;margin:0;"><i class="bi bi-arrow-up-right-circle me-2"></i>Permintaan Penarikan</h5>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pemohon</th>
                    <th class="text-end">Jumlah</th>
                    <th>Metode</th>
                    <th>Detail</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($withdrawals as $wd)
                <tr>
                    <td style="font-size:0.85rem;">{{ $wd->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $wd->user->name ?? '-' }}</td>
                    <td class="text-end"><strong>Rp {{ number_format($wd->amount, 0, ',', '.') }}</strong></td>
                    <td>
                        @if($wd->method === 'cash') <span class="badge bg-success">Cash</span>
                        @elseif($wd->method === 'transfer') <span class="badge bg-primary">Transfer</span>
                        @else <span class="badge bg-info text-dark">QRIS</span>
                        @endif
                    </td>
                    <td style="font-size:0.82rem;">
                        @if($wd->method === 'transfer')
                            {{ $wd->bank_name }} — {{ $wd->account_number }}<br>
                            <small class="text-muted">a.n. {{ $wd->account_name }}</small>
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
                            <span class="badge bg-warning text-dark">Pending</span>
                        @else
                            <span class="badge bg-danger">Ditolak</span>
                            @if($wd->admin_notes) <br><small class="text-muted">{{ $wd->admin_notes }}</small> @endif
                        @endif
                    </td>
                    <td class="text-center">
                        @if($wd->status === 'pending')
                        <div class="d-flex gap-1 justify-content-center">
                            <form action="{{ route('admin.withdrawals.approve', $wd) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-success" style="border-radius:8px;font-size:0.75rem;" onclick="return confirm('Setujui penarikan ini?')"><i class="bi bi-check-lg"></i></button>
                            </form>
                            <button class="btn btn-sm btn-danger" style="border-radius:8px;font-size:0.75rem;" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $wd->id }}"><i class="bi bi-x-lg"></i></button>

                            {{-- Reject Modal --}}
                            <div class="modal fade" id="rejectModal{{ $wd->id }}" tabindex="-1">
                                <div class="modal-dialog modal-sm">
                                    <div class="modal-content" style="border-radius:16px;">
                                        <form action="{{ route('admin.withdrawals.reject', $wd) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <div class="modal-header" style="border-bottom:1px solid #eee;">
                                                <h6 class="modal-title" style="font-weight:700;">Tolak Penarikan</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <textarea name="admin_notes" class="form-control" rows="3" placeholder="Alasan penolakan..." maxlength="500"></textarea>
                                            </div>
                                            <div class="modal-footer" style="border-top:1px solid #eee;">
                                                <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada permintaan penarikan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
