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
    <h1>Tambah Buku Baru</h1>
    <p>Masukkan detail informasi buku untuk ditambahkan ke dalam katalog.</p>
</div>

<div class="form-card">
    <form action="/books/store" method="POST">
        @csrf
        
        <div class="form-grid">
            <div class="form-group full-width">
                <label>Judul Buku</label>
                <input type="text" name="title" class="form-control" placeholder="Contoh: Belajar Laravel 11" required>
            </div>

            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="author" class="form-control" placeholder="Nama Penulis" required>
            </div>

            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="publisher" class="form-control" placeholder="Nama Penerbit" required>
            </div>

            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="publishYear" class="form-control" placeholder="2024" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="category" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ ucfirst($cat) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn" class="form-control" placeholder="Nomor ISBN" required>
            </div>

            <div class="form-group">
                <label>Lokasi Rak</label>
                <input type="text" name="location" class="form-control" placeholder="Contoh: Rak A1" required>
            </div>

            <div class="form-group">
                <label>Jumlah Halaman</label>
                <input type="number" name="pages" class="form-control" placeholder="100" required>
            </div>

            <div class="form-group">
                <label>Total Copy (Stok)</label>
                <input type="number" name="totalCopies" class="form-control" placeholder="10" required>
            </div>

            <div class="form-group full-width">
                <label>URL Cover Image</label>
                <input type="url" name="coverImage" class="form-control" placeholder="https://example.com/image.jpg">
            </div>

            <div class="form-group full-width">
                <label>Deskripsi Buku</label>
                <textarea name="description" class="form-control" placeholder="Tuliskan sinopsis atau deskripsi singkat buku..."></textarea>
            </div>
        </div>

        <div class="form-actions">
            <a href="/books" class="btn-cancel">Batal</a>
            <button type="submit" class="btn-primary">
                <span class="material-icons-outlined">save</span>
                Simpan Buku
            </button>
        </div>
    </form>
</div>

@endsection