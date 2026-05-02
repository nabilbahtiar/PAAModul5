@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('styles')
<style>
    .books-header {
        display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;
    }
    .filter-card {
        background: white; padding: 20px; border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm); border: 1px solid var(--border);
        margin-bottom: 24px; display: flex; gap: 16px; align-items: flex-end;
    }
    .books-grid {
        display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 24px;
    }
    .book-card {
        background: white; border-radius: var(--radius-lg); overflow: hidden;
        border: 1px solid var(--border); transition: 0.2s;
        display: flex; flex-direction: column;
    }
    .book-card:hover {
        transform: translateY(-4px); box-shadow: var(--shadow-md);
        border-color: var(--primary-light);
    }
    .book-cover {
        height: 280px; width: 100%; object-fit: cover; background: #f1f5f9;
    }
    .book-info { padding: 16px; flex: 1; display: flex; flex-direction: column; }
    .book-category { font-size: 11px; text-transform: uppercase; font-weight: 700; color: var(--primary); margin-bottom: 4px; letter-spacing: 0.5px; }
    .book-title { font-size: 16px; font-weight: 600; color: var(--text-main); margin-bottom: 4px; line-height: 1.4; }
    .book-author { font-size: 13px; color: var(--text-muted); margin-bottom: 12px; }
    .book-footer {
        margin-top: auto; display: flex; justify-content: space-between; align-items: center;
        padding-top: 12px; border-top: 1px dashed var(--border);
    }
    .book-rating { display: flex; align-items: center; gap: 4px; font-size: 13px; font-weight: 600; color: var(--text-main); }
    .book-status { font-size: 12px; font-weight: 600; padding: 4px 8px; border-radius: 6px; }
    .status-available { background: #dcfce7; color: #16a34a; }
    .status-empty { background: #fee2e2; color: #dc2626; }
</style>
@endsection

@section('content')
<div class="books-header">
    <div>
        <h1>Daftar Buku</h1>
        <p style="color: var(--text-muted);">Cari buku yang kamu mau di sini.</p>
    </div>
    @if(session('role') === 'admin')
        <a href="/books/create" class="btn-primary">
            <span class="material-icons-outlined">add</span> Tambah Buku
        </a>
    @endif
</div>

<form method="GET" action="/books" class="filter-card">
    <div class="form-group" style="flex: 2; margin-bottom: 0;">
        <label>Cari Judul / Penulis</label>
        <input type="text" name="search" class="form-control" placeholder="Ketik kata kunci..." value="{{ request()->search }}">
    </div>
    <div class="form-group" style="flex: 1; margin-bottom: 0;">
        <label>Kategori</label>
        <select name="category" class="form-control">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ request()->category == $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn-primary" style="height: 44px; padding: 0 24px;">
        <span class="material-icons-outlined">search</span> Cari
    </button>
</form>

<div class="books-grid">
    @forelse($books as $book)
        <a href="/books/detail/{{ $book['_id'] ?? $book['id'] }}" class="book-card">
            <img src="{{ $book['coverImage'] ?? 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=400' }}" alt="Cover" class="book-cover">
            <div class="book-info">
                <div class="book-category">{{ $book['category'] ?? 'Umum' }}</div>
                <div class="book-title">{{ $book['title'] ?? 'Tanpa Judul' }}</div>
                <div class="book-author">{{ $book['author'] ?? 'Penulis Anonim' }}</div>
                
                <div class="book-footer">
                    <div class="book-rating">
                        <span class="material-icons-outlined" style="font-size: 16px; color: #f59e0b;">star</span>
                        {{ $book['rating'] ?? '0.0' }}
                    </div>
                    @if(($book['availableCopies'] ?? 0) > 0)
                        <span class="book-status status-available">{{ $book['availableCopies'] }} Tersedia</span>
                    @else
                        <span class="book-status status-empty">Habis</span>
                    @endif
                </div>
            </div>
        </a>
    @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 60px; background: white; border-radius: var(--radius-xl); border: 1px solid var(--border);">
            <span class="material-icons-outlined" style="font-size: 64px; color: #cbd5e1; margin-bottom: 16px;">search_off</span>
            <h3 style="margin-bottom: 8px;">Yah, bukunya nggak ada</h3>
            <p style="color: var(--text-muted);">Coba cari pakai kata kunci lain ya.</p>
        </div>
    @endforelse
</div>
@endsection
