@extends('Layouts.app')

@section('content')

<style>
    .dashboard-header {
        margin-bottom: 32px;
    }

    .dashboard-header h1 {
        font-size: 32px;
        color: var(--text-main);
        margin-bottom: 8px;
    }

    .dashboard-header p {
        color: var(--text-muted);
        font-size: 16px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }

    .stat-card {
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        border-left: 4px solid;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
    }

    .stat-info p {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-muted);
        margin-bottom: 4px;
    }

    .stat-info h3 {
        font-size: 28px;
        color: var(--text-main);
        line-height: 1;
    }

    /* Colors for stats */
    .stat-blue { border-color: var(--primary); }
    .stat-blue .stat-icon { background: linear-gradient(135deg, #6366f1, #4f46e5); box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }

    .stat-purple { border-color: #a855f7; }
    .stat-purple .stat-icon { background: linear-gradient(135deg, #a855f7, #9333ea); box-shadow: 0 4px 12px rgba(168, 85, 247, 0.3); }

    .stat-green { border-color: #10b981; }
    .stat-green .stat-icon { background: linear-gradient(135deg, #34d399, #10b981); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }

    .stat-red { border-color: #ef4444; }
    .stat-red .stat-icon { background: linear-gradient(135deg, #f87171, #ef4444); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); }

    .actions-section {
        background: white;
        padding: 32px;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
    }

    .actions-section h2 {
        font-size: 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
    }

    .action-card {
        padding: 24px 16px;
        border-radius: var(--radius-lg);
        background: var(--surface-hover);
        text-align: center;
        text-decoration: none;
        color: var(--text-main);
        font-weight: 600;
        transition: all 0.3s ease;
        border: 1px solid transparent;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }

    .action-card .material-icons-outlined {
        font-size: 32px;
        color: var(--primary);
        transition: transform 0.3s ease;
    }

    .action-card:hover {
        background: white;
        border-color: var(--primary-light);
        box-shadow: var(--shadow-md);
        color: var(--primary);
        transform: translateY(-4px);
    }

    .action-card:hover .material-icons-outlined {
        transform: scale(1.1);
    }
</style>

<div class="dashboard-header">
    <h1>Selamat Datang, {{ session('user.name') ?? 'Admin' }}!</h1>
    <p>Ini adalah ringkasan sistem manajemen perpustakaan hari ini.</p>
</div>

<div class="stats-grid">
    <div class="card stat-card stat-blue">
        <div class="stat-icon">
            <span class="material-icons-outlined">library_books</span>
        </div>
        <div class="stat-info">
            <p>Total Buku</p>
            <h3>{{ $totalBooks ?? '0' }}</h3>
        </div>
    </div>

    <div class="card stat-card stat-purple">
        <div class="stat-icon">
            <span class="material-icons-outlined">swap_horiz</span>
        </div>
        <div class="stat-info">
            <p>Total Dipinjam</p>
            <h3>{{ $totalLoans ?? '0' }}</h3>
        </div>
    </div>

    <div class="card stat-card stat-green">
        <div class="stat-icon">
            <span class="material-icons-outlined">check_circle</span>
        </div>
        <div class="stat-info">
            <p>Dikembalikan</p>
            <h3>{{ $returned ?? '0' }}</h3>
        </div>
    </div>

    <div class="card stat-card stat-red">
        <div class="stat-icon">
            <span class="material-icons-outlined">warning</span>
        </div>
        <div class="stat-info">
            <p>Terlambat</p>
            <h3>{{ $overdue ?? '0' }}</h3>
        </div>
    </div>
</div>

<div class="actions-section">
    <h2><span class="material-icons-outlined">bolt</span> Aksi Cepat</h2>
    <div class="actions-grid">
        @if(session('role') === 'admin')
        <a href="/books/create" class="action-card">
            <span class="material-icons-outlined">add_circle</span>
            Tambah Buku Baru
        </a>
        <a href="/books" class="action-card">
            <span class="material-icons-outlined">edit_note</span>
            Kelola Katalog Buku
        </a>
        <a href="/loans" class="action-card">
            <span class="material-icons-outlined">gavel</span>
            Tinjau Peminjaman & Denda
        </a>
        @else
        <a href="/books" class="action-card">
            <span class="material-icons-outlined">search</span>
            Cari Buku
        </a>
        <a href="/loans/history" class="action-card">
            <span class="material-icons-outlined">history</span>
            Riwayat Peminjaman Saya
        </a>
        @endif
    </div>
</div>

@endsection