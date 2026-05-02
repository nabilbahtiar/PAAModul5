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

    .form-card {
        background: white;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
        padding: 32px;
        max-width: 800px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-main);
    }

    .form-control {
        padding: 14px 16px;
        border: 1px solid var(--border);
        border-radius: 10px;
        font-size: 14px;
        background: #f8fafc;
        transition: all 0.2s;
        width: 100%;
        font-family: 'Inter', sans-serif;
    }

    .form-control:focus {
        background: white;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        outline: none;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .form-actions {
        margin-top: 32px;
        display: flex;
        justify-content: flex-end;
        gap: 16px;
        padding-top: 24px;
        border-top: 1px solid var(--border);
    }

    .btn-cancel {
        padding: 12px 24px;
        background: white;
        color: var(--text-main);
        border: 1px solid var(--border);
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-cancel:hover {
        background: var(--surface-hover);
        border-color: #cbd5e1;
    }
</style>

<div class="page-header">
    <h1>Edit Buku</h1>
    <p>Perbarui informasi detail buku yang sudah ada di sistem.</p>
</div>

<div class="form-card">
    <form action="/books/update/{{ $book['id'] }}" method="POST">
        @csrf
        
        <div class="form-grid">
            <div class="form-group full-width">
                <label>Judul Buku</label>
                <input type="text" name="title" class="form-control" value="{{ $book['title'] ?? '' }}" required>
            </div>

            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="author" class="form-control" value="{{ $book['author'] ?? '' }}" required>
            </div>

            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="publisher" class="form-control" value="{{ $book['publisher'] ?? '' }}" required>
            </div>

            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="publishYear" class="form-control" value="{{ $book['publishYear'] ?? '' }}" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="category" class="form-control" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ ($book['category'] ?? '') == $cat ? 'selected' : '' }}>
                            {{ ucfirst($cat) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn" class="form-control" value="{{ $book['isbn'] ?? '' }}" required>
            </div>

            <div class="form-group">
                <label>Lokasi Rak</label>
                <input type="text" name="location" class="form-control" value="{{ $book['location'] ?? '' }}" required>
            </div>

            <div class="form-group">
                <label>Jumlah Halaman</label>
                <input type="number" name="pages" class="form-control" value="{{ $book['pages'] ?? '' }}" required>
            </div>

            <div class="form-group">
                <label>Total Copy (Stok)</label>
                <input type="number" name="totalCopies" class="form-control" value="{{ $book['totalCopies'] ?? '' }}" required>
            </div>

            <div class="form-group full-width">
                <label>URL Cover Image</label>
                <input type="url" name="coverImage" class="form-control" value="{{ $book['coverImage'] ?? '' }}">
            </div>

            <div class="form-group full-width">
                <label>Deskripsi Buku</label>
                <textarea name="description" class="form-control">{{ $book['description'] ?? '' }}</textarea>
            </div>
        </div>

        <div class="form-actions">
            <a href="/books" class="btn-cancel">Batal</a>
            <button type="submit" class="btn-primary">
                <span class="material-icons-outlined">update</span>
                Update Buku
            </button>
        </div>
    </form>
</div>

@endsection