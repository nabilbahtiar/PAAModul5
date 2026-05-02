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

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }

    .stat-card {
        padding: 24px;
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .stat-info p {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }

    .stat-info h3 {
        font-size: 28px;
        color: var(--text-main);
        line-height: 1;
    }

    .bg-blue-light { background: #e0e7ff; color: #4f46e5; }
    .bg-yellow-light { background: #fef3c7; color: #d97706; }
    .bg-green-light { background: #dcfce7; color: #16a34a; }
    .bg-red-light { background: #fee2e2; color: #dc2626; }

    .recent-section {
        background: white;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
        overflow: hidden;
    }

    .recent-header {
        padding: 24px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .recent-header h2 {
        font-size: 18px;
        color: var(--text-main);
    }

    .list-group {
        display: flex;
        flex-direction: column;
    }

    .list-item {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: background 0.2s;
    }

    .list-item:hover {
        background: var(--surface-hover);
    }

    .list-item:last-child {
        border-bottom: none;
    }

    .user-block {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .user-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, #cbd5e1, #94a3b8);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 18px;
    }

    .user-details h4 {
        margin: 0 0 4px 0;
        font-size: 15px;
    }

    .user-details p {
        margin: 0;
        font-size: 13px;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .action-block {
        text-align: right;
    }
</style>

<div class="page-header">
    <h1>Statistik Peminjaman</h1>
    <p>Analisis cepat aktivitas peminjaman buku di perpustakaan.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon bg-blue-light">
            <span class="material-icons-outlined">swap_horiz</span>
        </div>
        <div class="stat-info">
            <p>Total Transaksi</p>
            <h3>{{ $totalBorrowed ?? 0 }}</h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon bg-yellow-light">
            <span class="material-icons-outlined">hourglass_top</span>
        </div>
        <div class="stat-info">
            <p>Sedang Dipinjam</p>
            <h3>{{ $active ?? 0 }}</h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon bg-green-light">
            <span class="material-icons-outlined">check_circle</span>
        </div>
        <div class="stat-info">
            <p>Dikembalikan</p>
            <h3>{{ $returned ?? 0 }}</h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon bg-red-light">
            <span class="material-icons-outlined">warning</span>
        </div>
        <div class="stat-info">
            <p>Terlambat</p>
            <h3>{{ $overdue ?? 0 }}</h3>
        </div>
    </div>
</div>

<div class="recent-section">
    <div class="recent-header">
        <h2>Transaksi Peminjaman Terbaru</h2>
        <a href="/loans" class="btn-primary" style="padding: 8px 16px; font-size: 13px;">
            Lihat Semua Transaksi
        </a>
    </div>

    <div class="list-group">
        @forelse($recent as $loan)
            <div class="list-item">
                <div class="user-block">
                    <div class="user-avatar">
                        {{ strtoupper(substr($loan['user']['name'] ?? 'U', 0, 1)) }}
                    </div>
                    <div class="user-details">
                        <h4>{{ $loan['user']['name'] ?? 'Unknown' }}</h4>
                        <p>
                            <span class="material-icons-outlined" style="font-size: 14px;">menu_book</span>
                            Meminjam: <b>{{ $loan['book']['title'] ?? 'Tanpa Judul' }}</b>
                        </p>
                    </div>
                </div>

                <div class="action-block">
                    @if($loan['status'] === 'borrowed')
                        <span class="badge badge-primary">Aktif</span>
                    @elseif($loan['status'] === 'returned')
                        <span class="badge badge-success">Dikembalikan</span>
                    @elseif($loan['status'] === 'overdue')
                        <span class="badge badge-danger">Terlambat</span>
                    @endif
                    
                    <div style="font-size: 12px; color: var(--text-muted); margin-top: 6px;">
                        Tanggal: {{ isset($loan['borrowedAt']) ? \Carbon\Carbon::parse($loan['borrowedAt'])->format('d M Y') : '-' }}
                    </div>
                </div>
            </div>
        @empty
            <div style="padding: 40px; text-align: center; color: var(--text-muted);">
                <span class="material-icons-outlined" style="font-size: 48px; color: #cbd5e1; margin-bottom: 16px; display: block;">hourglass_empty</span>
                Belum ada transaksi terbaru.
            </div>
        @endforelse
    </div>
</div>

@endsection