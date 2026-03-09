@extends('layouts.admin')

@section('title', 'Kelola Top-Up')

@section('content')
{{-- Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="admin-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;border-radius:12px;background:rgba(240,173,78,0.12);display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-hourglass-split" style="color:#b8860b;font-size:1.1rem;"></i>
                </div>
                <div>
                    <div style="font-size:0.75rem;color:#999;">Menunggu</div>
                    <div style="font-size:1.3rem;font-weight:800;color:#1a1a1a;">{{ $stats['pending'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="admin-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;border-radius:12px;background:rgba(45,106,79,0.1);display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-check-circle" style="color:#2d6a4f;font-size:1.1rem;"></i>
                </div>
                <div>
                    <div style="font-size:0.75rem;color:#999;">Disetujui</div>
                    <div style="font-size:1.3rem;font-weight:800;color:#1a1a1a;">{{ $stats['approved'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="admin-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;border-radius:12px;background:rgba(220,47,2,0.08);display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-x-circle" style="color:#dc2f02;font-size:1.1rem;"></i>
                </div>
                <div>
                    <div style="font-size:0.75rem;color:#999;">Ditolak</div>
                    <div style="font-size:1.3rem;font-weight:800;color:#1a1a1a;">{{ $stats['rejected'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="admin-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;border-radius:12px;background:rgba(255,111,0,0.1);display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-wallet2" style="color:var(--cn-primary);font-size:1.1rem;"></i>
                </div>
                <div>
                    <div style="font-size:0.75rem;color:#999;">Total Disetujui</div>
                    <div style="font-size:1.1rem;font-weight:800;color:var(--cn-primary);">Rp {{ number_format($stats['total_approved'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="admin-card p-3 mb-4">
    <form method="GET" class="d-flex align-items-center gap-2 flex-wrap">
        <span style="font-size:0.85rem;font-weight:600;color:#555;"><i class="bi bi-funnel me-1"></i> Filter:</span>
        <a href="{{ route('admin.topups') }}" class="btn btn-sm {{ !request('status') ? 'btn-dark' : 'btn-outline-secondary' }}" style="border-radius:10px;font-size:0.8rem;">
            Semua
        </a>
        <a href="{{ route('admin.topups', ['status' => 'pending']) }}" class="btn btn-sm {{ request('status') == 'pending' ? 'btn-warning' : 'btn-outline-warning' }}" style="border-radius:10px;font-size:0.8rem;">
            <i class="bi bi-hourglass-split"></i> Menunggu ({{ $stats['pending'] }})
        </a>
        <a href="{{ route('admin.topups', ['status' => 'approved']) }}" class="btn btn-sm {{ request('status') == 'approved' ? 'btn-success' : 'btn-outline-success' }}" style="border-radius:10px;font-size:0.8rem;">
            <i class="bi bi-check-circle"></i> Disetujui
        </a>
        <a href="{{ route('admin.topups', ['status' => 'rejected']) }}" class="btn btn-sm {{ request('status') == 'rejected' ? 'btn-danger' : 'btn-outline-danger' }}" style="border-radius:10px;font-size:0.8rem;">
            <i class="bi bi-x-circle"></i> Ditolak
        </a>
    </form>
</div>

{{-- Table --}}
<div class="table-glass">
    <div class="card-header-glass d-flex align-items-center justify-content-between">
        <h5><i class="bi bi-wallet2 me-2" style="color:var(--cn-primary);"></i> Permintaan Top-Up</h5>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pengguna</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Tanggal Request</th>
                    <th>Diproses Oleh</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topupRequests as $topup)
                    <tr>
                        <td style="font-weight:600;color:#999;">{{ $topup->id }}</td>
                        <td>
                            <div style="font-weight:600;">{{ $topup->user->name }}</div>
                            <div style="font-size:0.78rem;color:#999;">{{ $topup->user->email }}</div>
                            <div style="font-size:0.75rem;color:#aaa;">Saldo: Rp {{ number_format($topup->user->balance, 0, ',', '.') }}</div>
                        </td>
                        <td style="font-weight:700;color:var(--cn-primary);font-size:0.95rem;">
                            Rp {{ number_format($topup->amount, 0, ',', '.') }}
                        </td>
                        <td>
                            @switch($topup->status)
                                @case('pending')
                                    <span class="badge" style="background:rgba(240,173,78,0.15);color:#b8860b;font-size:0.8rem;padding:0.4em 0.8em;">
                                        <i class="bi bi-hourglass-split"></i> Menunggu
                                    </span>
                                    @break
                                @case('approved')
                                    <span class="badge" style="background:rgba(45,106,79,0.12);color:#2d6a4f;font-size:0.8rem;padding:0.4em 0.8em;">
                                        <i class="bi bi-check-circle"></i> Disetujui
                                    </span>
                                    @break
                                @case('rejected')
                                    <span class="badge" style="background:rgba(220,47,2,0.1);color:#dc2f02;font-size:0.8rem;padding:0.4em 0.8em;">
                                        <i class="bi bi-x-circle"></i> Ditolak
                                    </span>
                                    @if($topup->notes)
                                        <div style="font-size:0.72rem;color:#999;margin-top:2px;" title="{{ $topup->notes }}">
                                            <i class="bi bi-chat-text"></i> {{ Str::limit($topup->notes, 30) }}
                                        </div>
                                    @endif
                                    @break
                            @endswitch
                        </td>
                        <td style="font-size:0.85rem;">
                            {{ $topup->created_at->format('d M Y') }}
                            <div style="font-size:0.75rem;color:#999;">{{ $topup->created_at->format('H:i') }}</div>
                        </td>
                        <td style="font-size:0.85rem;">
                            @if($topup->admin)
                                {{ $topup->admin->name }}
                                <div style="font-size:0.75rem;color:#999;">{{ $topup->processed_at?->format('d M Y H:i') }}</div>
                            @else
                                <span style="color:#ccc;">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($topup->isPending())
                                <div class="d-flex gap-1 justify-content-center">
                                    {{-- Approve --}}
                                    <form action="{{ route('admin.topups.approve', $topup) }}" method="POST"
                                          onsubmit="return confirm('Setujui top-up Rp {{ number_format($topup->amount, 0, ',', '.') }} untuk {{ $topup->user->name }}?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm" style="background:rgba(45,106,79,0.9);color:#fff;border:none;border-radius:10px;font-size:0.78rem;font-weight:600;padding:0.35rem 0.7rem;">
                                            <i class="bi bi-check-lg"></i> Setujui
                                        </button>
                                    </form>

                                    {{-- Reject --}}
                                    <button type="button" class="btn btn-sm btn-outline-danger" style="border-radius:10px;font-size:0.78rem;font-weight:600;padding:0.35rem 0.7rem;"
                                            data-bs-toggle="modal" data-bs-target="#rejectModal{{ $topup->id }}">
                                        <i class="bi bi-x-lg"></i> Tolak
                                    </button>
                                </div>

                                {{-- Reject Modal --}}
                                <div class="modal fade" id="rejectModal{{ $topup->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content" style="border-radius:20px;border:none;">
                                            <div class="modal-header" style="border-bottom:1px solid #eee;padding:1.2rem 1.5rem;">
                                                <h6 class="modal-title" style="font-weight:700;">Tolak Permintaan Top-Up</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('admin.topups.reject', $topup) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <div class="modal-body" style="padding:1.5rem;">
                                                    <div class="mb-3 p-3" style="background:#FFF8E1;border-radius:12px;">
                                                        <div style="font-size:0.82rem;color:#888;">Pengguna</div>
                                                        <div style="font-weight:700;">{{ $topup->user->name }}</div>
                                                        <div style="font-size:0.82rem;color:#888;margin-top:0.3rem;">Jumlah</div>
                                                        <div style="font-weight:700;color:var(--cn-primary);">Rp {{ number_format($topup->amount, 0, ',', '.') }}</div>
                                                    </div>
                                                    <div>
                                                        <label class="form-label" style="font-weight:600;font-size:0.85rem;">Alasan Penolakan (opsional)</label>
                                                        <textarea name="notes" class="form-control" rows="3" placeholder="Masukkan alasan penolakan..." style="border-radius:12px;font-size:0.88rem;"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer" style="border-top:1px solid #eee;padding:1rem 1.5rem;">
                                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:10px;">Batal</button>
                                                    <button type="submit" class="btn btn-sm btn-danger" style="border-radius:10px;font-weight:600;">
                                                        <i class="bi bi-x-circle me-1"></i> Tolak Permintaan
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <span style="color:#ccc;font-size:0.8rem;">Sudah diproses</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div style="color:#ccc;">
                                <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:0.5rem;"></i>
                                Belum ada permintaan top-up.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
@if($topupRequests->hasPages())
    <div class="mt-3 d-flex justify-content-center">
        {{ $topupRequests->appends(request()->query())->links() }}
    </div>
@endif
@endsection
