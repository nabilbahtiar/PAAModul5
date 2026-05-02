@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }
    .stat-card {
        padding: 24px;
        background: white;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 20px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }
    .stat-icon {
        width: 64px;
        height: 64px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
    }
    .bg-blue-light { background: #e0e7ff; color: #4f46e5; }
    .bg-green-light { background: #dcfce7; color: #16a34a; }
    .bg-purple-light { background: #fae8ff; color: #c026d3; }
    .bg-red-light { background: #fee2e2; color: #dc2626; }
    .bg-yellow-light { background: #fef3c7; color: #d97706; }

    .stat-info p {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    .stat-info h3 {
        font-size: 32px;
        color: var(--text-main);
        line-height: 1;
    }

    .dashboard-sections {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
    }
    @media (max-width: 1024px) {
        .dashboard-sections { grid-template-columns: 1fr; }
    }

    .list-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px 0;
        border-bottom: 1px solid var(--border);
    }
    .list-item:last-child { border-bottom: none; padding-bottom: 0; }
    .item-icon {
        width: 48px; height: 48px; border-radius: 12px;
        background: #f1f5f9; display: flex; align-items: center; justify-content: center;
        color: var(--text-muted);
    }
    .item-details { flex: 1; }
    .item-title { font-weight: 600; font-size: 15px; color: var(--text-main); margin-bottom: 4px; }
    .item-subtitle { font-size: 13px; color: var(--text-muted); }
</style>
@endsection

@section('content')
<div style="margin-bottom: 32px;">
    <h1>Halo, Admin!</h1>
    <p style="color: var(--text-muted);">Cek data buku, peminjaman, dan anggota di sini.</p>
</div>

@php
    $stats = $data['stats'] ?? [];
    $popular = $data['popularBooks'] ?? [];
    $recent = $data['recentLoans'] ?? [];
@endphp

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon bg-blue-light">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 32px; height: 32px;"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
        </div>
        <div class="stat-info">
            <p>Total Koleksi Buku</p>
            <h3>{{ $stats['totalBooks'] ?? 0 }}</h3>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-purple-light">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 32px; height: 32px;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        </div>
        <div class="stat-info">
            <p>Total Anggota Aktif</p>
            <h3>{{ $stats['totalMembers'] ?? 0 }}</h3>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-green-light">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 32px; height: 32px;"><polyline points="16 3 21 3 21 8"></polyline><line x1="4" y1="20" x2="21" y2="3"></line><polyline points="21 16 21 21 16 21"></polyline><line x1="15" y1="15" x2="21" y2="21"></line><line x1="4" y1="4" x2="9" y2="9"></line></svg>
        </div>
        <div class="stat-info">
            <p>Peminjaman Aktif</p>
            <h3>{{ $stats['activeLoans'] ?? 0 }}</h3>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-red-light">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 32px; height: 32px;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
        </div>
        <div class="stat-info">
            <p>Denda Belum Lunas</p>
            <h3 style="white-space: nowrap; display: flex; align-items: baseline; font-size: 28px;">
                <span style="font-size: 16px; font-weight: 600; color: var(--text-muted); margin-right: 4px;">Rp</span>
                {{ number_format($stats['unpaidFineAmount'] ?? 0, 0, ',', '.') }}
            </h3>
        </div>
    </div>
</div>

<div class="dashboard-sections">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 18px;">Peminjaman Terbaru</h2>
            <a href="/loans" class="btn-outline" style="font-size: 12px; padding: 6px 12px;">Lihat Semua</a>
        </div>
        
        <div>
            @forelse($recent as $loan)
                <div class="list-item">
                    <div class="item-icon bg-blue-light">
                        <span class="material-icons-outlined">assignment_ind</span>
                    </div>
                    <div class="item-details">
                        <div class="item-title">{{ $loan['book']['title'] ?? 'Buku' }}</div>
                        <div class="item-subtitle">Dipinjam oleh: <b>{{ $loan['member']['name'] ?? 'Anggota' }}</b></div>
                    </div>
                    <div style="text-align: right;">
                        @if(($loan['status'] ?? '') === 'borrowed')
                            <span class="badge badge-primary">Dipinjam</span>
                        @elseif(($loan['status'] ?? '') === 'overdue')
                            <span class="badge badge-danger">Terlambat</span>
                        @endif
                        <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">{{ isset($loan['loanDate']) ? \Carbon\Carbon::parse($loan['loanDate'])->format('d M Y') : '-' }}</div>
                    </div>
                </div>
            @empty
                <div style="text-align: center; padding: 32px; color: var(--text-muted);">Belum ada peminjaman terbaru.</div>
            @endforelse
        </div>
    </div>

    <div class="card">
        <h2 style="font-size: 18px; margin-bottom: 24px;">Buku Terpopuler</h2>
        <div>
            @forelse($popular as $book)
                <div class="list-item">
                    <img src="{{ $book['coverImage'] ?? 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=100' }}" style="width: 48px; height: 64px; object-fit: cover; border-radius: 8px; box-shadow: var(--shadow-sm);" alt="Cover">
                    <div class="item-details">
                        <div class="item-title" style="font-size: 14px;">{{ $book['title'] ?? 'Judul' }}</div>
                        <div class="item-subtitle" style="display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                            <span class="material-icons-outlined" style="font-size: 14px; color: #f59e0b;">star</span>
                            <span style="font-weight: 600; color: var(--text-main);">{{ $book['rating'] ?? 0 }}</span>
                            <span>({{ $book['totalReviews'] ?? 0 }} ulasan)</span>
                        </div>
                    </div>
                </div>
            @empty
                <div style="text-align: center; padding: 32px; color: var(--text-muted);">Belum ada data buku populer.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
