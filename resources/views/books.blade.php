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

    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 24px;
    }

    .book-card {
        background: white;
        border-radius: var(--radius-lg);
        overflow: hidden;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .book-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary-light);
    }

    .book-cover {
        height: 200px;
        width: 100%;
        background-color: #f1f5f9;
        position: relative;
        overflow: hidden;
    }

    .book-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .book-card:hover .book-cover img {
        transform: scale(1.05);
    }

    .book-category {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(0,0,0,0.6);
        color: white;
        padding: 4px 10px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        backdrop-filter: blur(4px);
    }

    .book-content {
        padding: 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .book-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 4px;
        line-height: 1.3;
    }

    .book-author {
        font-size: 14px;
        color: var(--text-muted);
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .book-meta {
        display: flex;
        justify-content: space-between;
        margin-top: auto;
        padding-top: 16px;
        border-top: 1px dashed var(--border);
        font-size: 13px;
        color: var(--text-muted);
    }

    .book-actions {
        padding: 16px 20px;
        background: var(--surface-hover);
        border-top: 1px solid var(--border);
        display: flex;
        gap: 10px;
    }

    .btn-action {
        flex: 1;
        padding: 10px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }

    .btn-borrow {
        background: var(--primary);
        color: white;
    }

    .btn-borrow:hover {
        background: var(--primary-hover);
    }

    .btn-edit {
        background: var(--warning);
        color: white;
    }

    .btn-edit:hover {
        background: #d97706;
    }

    .btn-delete {
        background: var(--danger);
        color: white;
    }

    .btn-delete:hover {
        background: var(--danger-hover);
    }
    
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: var(--radius-lg);
        border: 1px dashed #cbd5e1;
    }

    .empty-state .material-icons-outlined {
        font-size: 48px;
        color: #cbd5e1;
        margin-bottom: 16px;
    }
</style>

<div class="page-header">
    <div class="page-title">
        <h1>Koleksi Buku</h1>
        <p>Jelajahi berbagai koleksi buku yang tersedia di perpustakaan kami.</p>
    </div>
    
    @if(session('role') === 'admin')
    <a href="/books/create" class="btn-primary">
        <span class="material-icons-outlined">add</span>
        Tambah Buku Baru
    </a>
    @endif
</div>

<div class="books-grid">
    @forelse($books as $book)
    <div class="book-card">
        <div class="book-cover">
            <span class="book-category">{{ $book['category'] ?? 'Umum' }}</span>
            <img src="{{ $book['coverImage'] ?? 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=400' }}" alt="Cover Buku">
        </div>
        
        <div class="book-content">
            <h3 class="book-title">{{ $book['title'] ?? 'Tanpa Judul' }}</h3>
            <div class="book-author">
                <span class="material-icons-outlined" style="font-size: 16px;">person</span>
                {{ $book['author'] ?? 'Anonim' }}
            </div>
            
            <div class="book-meta">
                <span>Stok: <b>{{ $book['totalCopies'] ?? 0 }}</b></span>
                <span>Tahun: {{ $book['publishYear'] ?? '-' }}</span>
            </div>
        </div>

        <div class="book-actions">
            @if(session('role') === 'admin')
                <a href="/books/edit/{{ $book['id'] }}" class="btn-action btn-edit">
                    <span class="material-icons-outlined" style="font-size: 16px;">edit</span>
                    Edit
                </a>
                <form action="/books/delete/{{ $book['id'] }}" method="POST" style="flex:1; display:flex;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                    @csrf
                    <button type="submit" class="btn-action btn-delete" style="width: 100%;">
                        <span class="material-icons-outlined" style="font-size: 16px;">delete</span>
                        Hapus
                    </button>
                </form>
            @else
                <form action="/borrow/{{ $book['id'] }}" method="POST" style="flex:1; display:flex;">
                    @csrf
                    <button type="submit" class="btn-action btn-borrow" style="width: 100%;">
                        <span class="material-icons-outlined" style="font-size: 16px;">bookmark_add</span>
                        Pinjam Buku Ini
                    </button>
                </form>
            @endif
        </div>
    </div>
    @empty
    <div class="empty-state">
        <span class="material-icons-outlined">menu_book</span>
        <h3>Belum ada buku tersedia</h3>
        <p style="color: var(--text-muted); margin-top: 8px;">Daftar buku masih kosong saat ini.</p>
    </div>
    @endforelse
</div>

@endsection