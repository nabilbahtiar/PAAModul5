@extends('layouts.app')

@section('title', session('role') === 'admin' ? 'Kelola Denda' : 'Denda & Tagihan Saya')

@section('content')
<div style="margin-bottom: 32px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>{{ session('role') === 'admin' ? 'Manajemen Denda' : 'Denda & Tagihan Saya' }}</h1>
        <p style="color: var(--text-muted);">{{ session('role') === 'admin' ? 'Atur semua tagihan denda di sini.' : 'Bayar denda kamu dulu ya biar bisa pinjam buku lagi.' }}</p>
    </div>
</div>

@if(session('role') === 'admin' && isset($stats))
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 24px;">
        <div class="card" style="display: flex; align-items: center; gap: 16px;">
            <div style="width: 56px; height: 56px; border-radius: 16px; background: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center;"><span class="material-icons-outlined" style="font-size: 28px;">warning</span></div>
            <div><p style="font-size: 13px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Belum Lunas</p><h3 style="font-size: 24px;">{{ $stats['unpaidCount'] ?? 0 }} Tagihan</h3></div>
        </div>
        <div class="card" style="display: flex; align-items: center; gap: 16px;">
            <div style="width: 56px; height: 56px; border-radius: 16px; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center;"><span class="material-icons-outlined" style="font-size: 28px;">check_circle</span></div>
            <div><p style="font-size: 13px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Lunas</p><h3 style="font-size: 24px;">{{ $stats['paidCount'] ?? 0 }} Tagihan</h3></div>
        </div>
        <div class="card" style="display: flex; align-items: center; gap: 16px;">
            <div style="width: 56px; height: 56px; border-radius: 16px; background: #e0e7ff; color: #4f46e5; display: flex; align-items: center; justify-content: center;"><span class="material-icons-outlined" style="font-size: 28px;">payments</span></div>
            <div><p style="font-size: 13px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Total Piutang</p><h3 style="font-size: 24px; white-space: nowrap; display: flex; align-items: baseline;"><span style="font-size: 14px; font-weight: 600; color: var(--text-muted); margin-right: 4px;">Rp</span> {{ number_format($stats['totalUnpaidAmount'] ?? 0, 0, ',', '.') }}</h3></div>
        </div>
    </div>

    <!-- Buat Denda Manual -->
    <div class="card" style="margin-bottom: 24px;">
        <h3 style="margin-bottom: 16px; font-size: 16px;">Buat Denda Manual (Kerusakan/Kehilangan)</h3>
        <form action="/fines/manual" method="POST" style="display: flex; gap: 16px; align-items: flex-end;">
            @csrf
            <div class="form-group" style="flex: 2; margin-bottom: 0;">
                <label>ID Peminjaman (Loan ID)</label>
                <input type="text" name="loanId" class="form-control" required placeholder="Paste ID...">
            </div>
            <div class="form-group" style="flex: 1; margin-bottom: 0;">
                <label>Nominal (Rp)</label>
                <input type="number" name="amount" class="form-control" required min="1000">
            </div>
            <div class="form-group" style="flex: 1; margin-bottom: 0;">
                <label>Alasan</label>
                <select name="reason" class="form-control" required>
                    <option value="kerusakan">Kerusakan Buku</option>
                    <option value="kehilangan">Buku Hilang</option>
                </select>
            </div>
            <button type="submit" class="btn-primary" style="height: 44px; padding: 0 24px;"><span class="material-icons-outlined">add</span> Buat Denda</button>
        </form>
    </div>
@endif

<div class="card" style="padding: 0; overflow-x: auto;">
    <table>
        <thead>
            <tr>
                <th>Kode Tagihan</th>
                @if(session('role') === 'admin')<th>Anggota</th>@endif
                <th>Alasan</th>
                <th>Nominal</th>
                <th>Status</th>
                <th style="text-align: right;">Aksi Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($fines as $fine)
            <tr>
                <td><span style="font-family: monospace; font-size: 13px; font-weight: 600; color: var(--text-muted);">{{ $fine['fineCode'] ?? '-' }}</span></td>
                
                @if(session('role') === 'admin')
                <td>
                    <div style="font-weight: 600;">{{ $fine['member']['name'] ?? 'Unknown' }}</div>
                </td>
                @endif
                
                <td>
                    <div style="font-weight: 600; text-transform: capitalize;">{{ $fine['reason'] ?? 'Keterlambatan' }}</div>
                    @if(($fine['reason'] ?? '') === 'keterlambatan')
                        <div style="font-size: 12px; color: var(--text-muted);">Terlambat {{ $fine['lateDays'] ?? 0 }} hari</div>
                    @endif
                </td>
                <td>
                    <strong style="color: var(--text-main); font-size: 15px;">Rp {{ number_format($fine['amount'] ?? 0, 0, ',', '.') }}</strong>
                </td>
                <td>
                    @if(($fine['status'] ?? '') === 'unpaid')
                        <span class="badge badge-danger">Belum Lunas</span>
                    @else
                        <span class="badge badge-success">Lunas</span>
                        <div style="font-size: 11px; color: var(--text-muted); margin-top: 4px;">{{ isset($fine['paidAt']) ? \Carbon\Carbon::parse($fine['paidAt'])->format('d M Y') : '' }}</div>
                    @endif
                </td>
                <td style="text-align: right;">
                    @if(($fine['status'] ?? '') === 'unpaid')
                        <form action="/fines/{{ $fine['_id'] ?? $fine['id'] }}/pay" method="POST" style="display: inline-flex; gap: 8px;">
                            @csrf
                            <select name="paymentMethod" style="padding: 8px; border: 1px solid var(--border); border-radius: 8px; font-size: 12px; outline: none;">
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                            <button type="submit" class="btn-primary" style="padding: 6px 16px; font-size: 12px;" onclick="return confirm('Proses pembayaran denda ini?');">
                                Bayar
                            </button>
                        </form>
                    @else
                        <span style="color: var(--success); font-weight: 600; font-size: 13px;"><span class="material-icons-outlined" style="font-size: 16px; vertical-align: bottom;">task_alt</span> Berhasil</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="{{ session('role') === 'admin' ? 6 : 5 }}" style="text-align: center; padding: 40px; color: var(--text-muted);">Tidak ada tagihan denda.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
