@extends('Layouts.app')

@section('content')

<style>
    .page-header {
        margin-bottom: 32px;
    }

    .page-header h1 {
        font-size: 28px;
        color: var(--text-main);
        margin-bottom: 8px;
    }

    .page-header p {
        color: var(--text-muted);
    }

    .history-card {
        background: white;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border);
        overflow: hidden;
    }

    .history-list {
        display: flex;
        flex-direction: column;
    }

    .history-item {
        padding: 24px;
        border-bottom: 1px solid var(--border);
        display: flex;
        gap: 24px;
        transition: background 0.2s;
    }

    .history-item:hover {
        background: var(--surface-hover);
    }

    .history-item:last-child {
        border-bottom: none;
    }

    .book-cover {
        width: 100px;
        height: 140px;
        border-radius: 8px;
        object-fit: cover;
        box-shadow: var(--shadow-sm);
        background: #f1f5f9;
        flex-shrink: 0;
    }

    .book-details {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .book-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 6px;
    }

    .book-author {
        font-size: 14px;
        color: var(--text-muted);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .loan-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 16px;
        margin-top: auto;
        padding-top: 16px;
        border-top: 1px dashed var(--border);
    }

    .info-block {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .info-label {
        font-size: 12px;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    .info-value {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-main);
    }

    .status-badge-container {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 8px;
        min-width: 150px;
    }

    .fine-alert {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4); }
        70% { box-shadow: 0 0 0 6px rgba(220, 38, 38, 0); }
        100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0); }
    }

    @media (max-width: 768px) {
        .history-item {
            flex-direction: column;
        }
        .status-badge-container {
            align-items: flex-start;
            margin-top: 16px;
        }
    }
</style>

<div class="page-header">
    <h1>Riwayat Peminjaman Saya</h1>
    <p>Pantau status buku yang sedang Anda pinjam dan riwayat peminjaman sebelumnya.</p>
</div>

<div class="history-card">
    <div class="history-list">
        @forelse($loans as $loan)
            <div class="history-item">
                <img src="{{ $loan['book']['coverImage'] ?? 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=200' }}" alt="Cover" class="book-cover">
                
                <div class="book-details">
                    <h3 class="book-title">{{ $loan['book']['title'] ?? 'Tanpa Judul' }}</h3>
                    <div class="book-author">
                        <span class="material-icons-outlined" style="font-size: 16px;">person</span>
                        {{ $loan['book']['author'] ?? 'Anonim' }}
                    </div>

                    <div class="loan-info-grid">
                        <div class="info-block">
                            <span class="info-label">Tanggal Pinjam</span>
                            <span class="info-value">
                                {{ isset($loan['borrowedAt']) ? \Carbon\Carbon::parse($loan['borrowedAt'])->format('d M Y') : '-' }}
                            </span>
                        </div>
                        <div class="info-block">
                            <span class="info-label">Batas Waktu</span>
                            <span class="info-value" style="color: {{ $loan['status'] === 'overdue' ? 'var(--danger)' : 'var(--text-main)' }}">
                                {{ isset($loan['borrowedAt']) ? \Carbon\Carbon::parse($loan['borrowedAt'])->addDays(14)->format('d M Y') : '-' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="status-badge-container">
                    @if($loan['status'] === 'borrowed')
                        <span class="badge badge-primary" style="font-size: 14px; padding: 6px 12px;">Sedang Dipinjam</span>
                    @elseif($loan['status'] === 'returned')
                        <span class="badge badge-success" style="font-size: 14px; padding: 6px 12px;">Telah Dikembalikan</span>
                        <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                            {{ isset($loan['returnedAt']) ? \Carbon\Carbon::parse($loan['returnedAt'])->format('d M Y') : '' }}
                        </div>
                    @elseif($loan['status'] === 'overdue')
                        <span class="badge badge-danger" style="font-size: 14px; padding: 6px 12px;">Terlambat Pengembalian</span>
                        @if(isset($loan['fineAmount']) && $loan['fineAmount'] > 0)
                            <div class="fine-alert">
                                <span class="material-icons-outlined" style="font-size: 16px;">money_off</span>
                                Denda: Rp {{ number_format($loan['fineAmount'], 0, ',', '.') }}
                            </div>
                            <div style="font-size: 11px; color: var(--text-muted); text-align: right;">Terlambat {{ $loan['lateDays'] ?? 0 }} hari</div>
                        @endif
                    @endif
                </div>
            </div>
        @empty
            <div style="padding: 60px 20px; text-align: center; color: var(--text-muted);">
                <span class="material-icons-outlined" style="font-size: 64px; color: #cbd5e1; margin-bottom: 16px; display: block;">auto_stories</span>
                <h3 style="color: var(--text-main); margin-bottom: 8px;">Belum Ada Riwayat</h3>
                <p>Anda belum pernah meminjam buku. Jelajahi koleksi kami dan mulai membaca hari ini!</p>
                <a href="/books" class="btn-primary" style="margin-top: 24px;">
                    Lihat Koleksi Buku
                </a>
            </div>
        @endforelse
    </div>
</div>

@endsection