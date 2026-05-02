@extends('Layouts.app')

@section('content')

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 32px;
    }

    .page-title h1 {
        font-size: 28px;
        color: var(--text-main);
        margin-bottom: 8px;
    }

    .page-title p {
        color: var(--text-muted);
    }

    .filter-card {
        background: white;
        padding: 20px;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
        margin-bottom: 24px;
        display: flex;
        gap: 16px;
        align-items: flex-end;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        flex: 1;
    }

    .form-group label {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
    }

    .form-control {
        padding: 12px 16px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        background: #f8fafc;
    }

    .form-control:focus {
        border-color: var(--primary);
        background: white;
    }

    .table-container {
        background: white;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border);
        overflow: hidden;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    th {
        background: var(--surface-hover);
        padding: 16px 24px;
        font-size: 13px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid var(--border);
    }

    td {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
        font-size: 14px;
        color: var(--text-main);
        vertical-align: middle;
    }

    tr:last-child td {
        border-bottom: none;
    }

    tr:hover {
        background: #f8fafc;
    }

    .book-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .book-icon {
        width: 40px;
        height: 40px;
        background: var(--primary-light);
        color: var(--primary);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .book-details h4 {
        margin: 0 0 4px 0;
        font-size: 15px;
        font-weight: 600;
    }

    .book-details p {
        margin: 0;
        font-size: 13px;
        color: var(--text-muted);
    }

    .fine-amount {
        color: #ef4444;
        font-weight: 700;
        background: #fef2f2;
        padding: 4px 8px;
        border-radius: 6px;
        display: inline-block;
        margin-top: 4px;
    }

    .btn-return {
        background: var(--primary);
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-return:hover {
        background: var(--primary-hover);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }
</style>

<div class="page-header">
    <div class="page-title">
        <h1>Kelola Peminjaman</h1>
        <p>Pantau semua transaksi peminjaman buku, status pengembalian, dan denda.</p>
    </div>
</div>

<form method="GET" action="/loans" class="filter-card">
    <div class="form-group" style="flex: 2;">
        <label>Cari Peminjam atau Judul Buku</label>
        <input type="text" name="search" class="form-control" placeholder="Ketik kata kunci..." value="{{ request()->search }}">
    </div>

    <div class="form-group">
        <label>Status Peminjaman</label>
        <select name="status" class="form-control">
            <option value="">-- Semua Status --</option>
            <option value="borrowed" {{ request()->status == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
            <option value="returned" {{ request()->status == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
            <option value="overdue" {{ request()->status == 'overdue' ? 'selected' : '' }}>Terlambat</option>
        </select>
    </div>

    <button type="submit" class="btn-primary" style="height: 44px; padding: 0 24px;">
        <span class="material-icons-outlined">filter_list</span> Terapkan Filter
    </button>
</form>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Status & Denda</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loans as $loan)
            <tr>
                <td>
                    <div style="font-weight: 600;">{{ $loan['user']['name'] ?? 'Unknown' }}</div>
                    <div style="font-size: 12px; color: var(--text-muted);">{{ $loan['user']['email'] ?? '' }}</div>
                </td>
                <td>
                    <div class="book-info">
                        <div class="book-icon">
                            <span class="material-icons-outlined">menu_book</span>
                        </div>
                        <div class="book-details">
                            <h4>{{ $loan['book']['title'] ?? 'Tanpa Judul' }}</h4>
                            <p>ISBN: {{ $loan['book']['isbn'] ?? '-' }}</p>
                        </div>
                    </div>
                </td>
                <td>
                    <div>{{ isset($loan['borrowedAt']) ? \Carbon\Carbon::parse($loan['borrowedAt'])->format('d M Y') : '-' }}</div>
                </td>
                <td>
                    @if($loan['status'] === 'borrowed')
                        <span class="badge badge-primary">Dipinjam</span>
                    @elseif($loan['status'] === 'returned')
                        <span class="badge badge-success">Dikembalikan</span>
                    @elseif($loan['status'] === 'overdue')
                        <span class="badge badge-danger">Terlambat ({{ $loan['lateDays'] ?? 0 }} hari)</span>
                        @if(isset($loan['fineAmount']) && $loan['fineAmount'] > 0)
                            <div class="fine-amount">Denda: Rp {{ number_format($loan['fineAmount'], 0, ',', '.') }}</div>
                        @endif
                    @endif
                </td>
                <td style="text-align: right;">
                    @if($loan['status'] !== 'returned')
                    <form action="/loans/return/{{ $loan['id'] }}" method="POST" style="display: inline-block;">
                        @csrf
                        <button type="submit" class="btn-return" onclick="return confirm('Proses pengembalian buku? Pastikan denda (jika ada) sudah diselesaikan.');">
                            <span class="material-icons-outlined" style="font-size: 16px;">assignment_return</span>
                            Proses Kembali
                        </button>
                    </form>
                    @else
                    <span style="color: #10b981; font-weight: 500; font-size: 13px; display: flex; align-items: center; justify-content: flex-end; gap: 4px;">
                        <span class="material-icons-outlined" style="font-size: 18px;">task_alt</span> Selesai
                    </span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">
                    <span class="material-icons-outlined" style="font-size: 48px; color: #cbd5e1; display: block; margin-bottom: 16px;">search_off</span>
                    Tidak ada data peminjaman yang ditemukan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection