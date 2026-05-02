@extends('layouts.app')

@section('title', 'Member Dashboard')

@section('styles')
<style>
    .welcome-card {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        border-radius: var(--radius-xl);
        padding: 40px;
        color: white;
        margin-bottom: 32px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-md);
    }
    .welcome-bg {
        position: absolute;
        right: 0; top: 0; bottom: 0; width: 50%;
        background-image: url('https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&q=80&w=800');
        background-size: cover; background-position: center;
        opacity: 0.2; mix-blend-mode: overlay;
    }
    .welcome-content { position: relative; z-index: 10; max-width: 60%; }
    .welcome-content h1 { font-size: 36px; margin-bottom: 12px; }
    .welcome-content p { font-size: 16px; opacity: 0.9; margin-bottom: 24px; line-height: 1.6; }
    
    .stats-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 24px; margin-bottom: 32px;
    }
    .stat-card {
        padding: 24px; background: white; border-radius: var(--radius-xl);
        box-shadow: var(--shadow-sm); border: 1px solid var(--border);
        display: flex; align-items: center; gap: 20px;
    }
    .stat-icon { width: 56px; height: 56px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 28px; }
    .bg-blue-light { background: #e0e7ff; color: #4f46e5; }
    .bg-green-light { background: #dcfce7; color: #16a34a; }
    
    .stat-info p { font-size: 13px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; margin-bottom: 4px; }
    .stat-info h3 { font-size: 28px; color: var(--text-main); line-height: 1; }

    .history-card { background: white; border-radius: var(--radius-xl); box-shadow: var(--shadow-sm); border: 1px solid var(--border); overflow: hidden; }
    .history-header { padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
    .history-header h2 { font-size: 18px; }
    
    .list-item { padding: 20px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 20px; transition: 0.2s; }
    .list-item:hover { background: var(--surface-hover); }
    .list-item:last-child { border-bottom: none; }
    .book-cover { width: 60px; height: 80px; object-fit: cover; border-radius: 8px; box-shadow: var(--shadow-sm); }
    .book-details { flex: 1; }
    .book-title { font-weight: 600; font-size: 16px; color: var(--text-main); margin-bottom: 4px; }
    .book-author { font-size: 13px; color: var(--text-muted); }
</style>
@endsection

@section('content')
<div class="welcome-card">
    <div class="welcome-bg"></div>
    <div class="welcome-content">
        <h1>Halo, {{ explode(' ', $user['name'] ?? 'User')[0] }}! 👋</h1>
        <p>Senang melihat Anda kembali. Lanjutkan petualangan membaca Anda hari ini dengan menjelajahi koleksi buku terbaru kami.</p>
        <a href="/books" class="btn-primary" style="background: white; color: var(--primary);">
            <span class="material-icons-outlined">search</span> Cari Buku Baru
        </a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon bg-blue-light"><span class="material-icons-outlined">book</span></div>
        <div class="stat-info">
            <p>Total Pinjam</p>
            <h3>{{ $user['totalBorrowed'] ?? 0 }}</h3>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-green-light"><span class="material-icons-outlined">library_add_check</span></div>
        <div class="stat-info">
            <p>Limit Peminjaman</p>
            <h3>{{ $user['maxBorrowLimit'] ?? 3 }}</h3>
        </div>
    </div>
</div>

<div class="history-card">
    <div class="history-header">
        <h2>Riwayat Peminjaman Terbaru</h2>
        <a href="/loans/history" class="btn-outline" style="font-size: 12px; padding: 6px 12px;">Lihat Semua</a>
    </div>
    
    <div>
        @forelse($recentLoans as $loan)
            <div class="list-item">
                <img src="{{ $loan['book']['coverImage'] ?? 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=150' }}" alt="Cover" class="book-cover">
                <div class="book-details">
                    <div class="book-title">{{ $loan['book']['title'] ?? 'Judul Buku' }}</div>
                    <div class="book-author">Dipinjam pada: {{ isset($loan['loanDate']) ? \Carbon\Carbon::parse($loan['loanDate'])->format('d M Y') : '-' }}</div>
                </div>
                <div>
                    @if(($loan['status'] ?? '') === 'borrowed')
                        <span class="badge badge-primary">Dipinjam</span>
                    @elseif(($loan['status'] ?? '') === 'returned')
                        <span class="badge badge-success">Dikembalikan</span>
                    @elseif(($loan['status'] ?? '') === 'overdue')
                        <span class="badge badge-danger">Terlambat</span>
                    @endif
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                <span class="material-icons-outlined" style="font-size: 48px; color: #cbd5e1; display: block; margin-bottom: 16px;">history</span>
                Anda belum memiliki riwayat peminjaman.
            </div>
        @endforelse
    </div>
</div>
@endsection
