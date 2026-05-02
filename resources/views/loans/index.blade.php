@extends('layouts.app')

@section('title', 'Kelola Peminjaman')

@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>Kelola Peminjaman</h1>
        <p style="color: var(--text-muted);">Pantau transaksi peminjaman buku oleh anggota.</p>
    </div>
</div>

<form method="GET" action="/loans" class="card" style="margin-bottom: 24px; display: flex; gap: 16px; align-items: flex-end; padding: 20px;">
    <div class="form-group" style="flex: 2; margin-bottom: 0;">
        <label>ID Anggota (Opsional)</label>
        <input type="text" name="memberId" class="form-control" placeholder="Contoh: 64b8f..." value="{{ request()->memberId }}">
    </div>
    <div class="form-group" style="flex: 1; margin-bottom: 0;">
        <label>Status Peminjaman</label>
        <select name="status" class="form-control">
            <option value="">Semua Status</option>
            <option value="borrowed" {{ request()->status == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
            <option value="returned" {{ request()->status == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
            <option value="overdue" {{ request()->status == 'overdue' ? 'selected' : '' }}>Terlambat</option>
            <option value="lost" {{ request()->status == 'lost' ? 'selected' : '' }}>Hilang</option>
        </select>
    </div>
    <button type="submit" class="btn-primary" style="height: 44px; padding: 0 24px;">Filter</button>
</form>

<div class="card" style="padding: 0; overflow-x: auto;">
    <table>
        <thead>
            <tr>
                <th>Kode Pinjam</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tgl Pinjam / Batas</th>
                <th>Status</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loans as $loan)
            <tr>
                <td>
                    <span style="font-family: monospace; font-size: 13px; font-weight: 600; color: var(--text-muted);">{{ $loan['loanCode'] ?? '-' }}</span>
                    <button type="button" title="Copy Loan ID" onclick="navigator.clipboard.writeText('{{ $loan['_id'] ?? $loan['id'] }}'); alert('Loan ID tersalin: {{ $loan['_id'] ?? $loan['id'] }}');" style="border: none; background: none; cursor: pointer; color: var(--primary); vertical-align: middle; padding: 0 4px;">
                        <span class="material-icons-outlined" style="font-size: 14px;">content_copy</span>
                    </button>
                </td>
                <td>
                    <div style="font-weight: 600;">{{ $loan['member']['name'] ?? 'Unknown' }}</div>
                    <div style="font-size: 12px; color: var(--text-muted);">{{ $loan['member']['email'] ?? '' }}</div>
                </td>
                <td>
                    <div style="font-weight: 600;">{{ $loan['book']['title'] ?? 'Tanpa Judul' }}</div>
                    <div style="font-size: 12px; color: var(--text-muted);">ISBN: {{ $loan['book']['isbn'] ?? '-' }}</div>
                </td>
                <td>
                    <div style="font-size: 13px;">Pinjam: {{ isset($loan['loanDate']) ? \Carbon\Carbon::parse($loan['loanDate'])->format('d M Y') : '-' }}</div>
                    <div style="font-size: 13px; color: {{ ($loan['status'] ?? '') === 'overdue' ? 'var(--danger)' : 'var(--text-muted)' }};">
                        Batas: {{ isset($loan['dueDate']) ? \Carbon\Carbon::parse($loan['dueDate'])->format('d M Y') : '-' }}
                    </div>
                </td>
                <td>
                    @if(($loan['status'] ?? '') === 'borrowed')
                        <span class="badge badge-primary">Dipinjam</span>
                    @elseif(($loan['status'] ?? '') === 'returned')
                        <span class="badge badge-success">Dikembalikan</span>
                    @elseif(($loan['status'] ?? '') === 'overdue')
                        <span class="badge badge-danger">Terlambat</span>
                        @if(($loan['fineAmount'] ?? 0) > 0)
                            <div style="font-size: 11px; color: var(--danger); font-weight: 600; margin-top: 4px;">Denda: Rp {{ number_format($loan['fineAmount'], 0, ',', '.') }}</div>
                        @endif
                    @else
                        <span class="badge badge-warning">{{ ucfirst($loan['status'] ?? '') }}</span>
                    @endif
                </td>
                <td style="text-align: right;">
                    @if(($loan['status'] ?? '') === 'borrowed' || ($loan['status'] ?? '') === 'overdue')
                    <form action="/loans/{{ $loan['_id'] ?? $loan['id'] }}/return" method="POST" style="display: inline-block;">
                        @csrf
                        <button type="submit" class="btn-primary" style="padding: 6px 12px; font-size: 12px;" onclick="return confirm('Proses pengembalian buku ini?');">
                            Proses Kembali
                        </button>
                    </form>
                    @else
                        <span style="color: var(--success); font-size: 12px; font-weight: 600;"><span class="material-icons-outlined" style="font-size: 16px; vertical-align: bottom;">check_circle</span> Selesai</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">Tidak ada data peminjaman.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
