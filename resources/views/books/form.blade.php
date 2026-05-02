@extends('layouts.app')

@section('title', isset($book) ? 'Edit Buku' : 'Tambah Buku Baru')

@section('styles')
<style>
    .form-card {
        background: white; border-radius: var(--radius-xl); padding: 40px;
        box-shadow: var(--shadow-sm); border: 1px solid var(--border);
        max-width: 800px; margin: 0 auto;
    }
    .form-grid {
        display: grid; grid-template-columns: 1fr 1fr; gap: 20px;
    }
    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; }
    }
    .full-width { grid-column: 1 / -1; }
</style>
@endsection

@section('content')
<a href="/books" class="btn-outline" style="display: inline-flex; margin-bottom: 24px;">
    <span class="material-icons-outlined">arrow_back</span> Kembali ke Katalog
</a>

<div class="form-card">
    <h1 style="font-size: 24px; margin-bottom: 32px; padding-bottom: 16px; border-bottom: 1px solid var(--border);">
        {{ isset($book) ? 'Edit Informasi Buku' : 'Tambah Buku Baru' }}
    </h1>

    <form action="{{ isset($book) ? '/books/update/'.($book['_id'] ?? $book['id']) : '/books/store' }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="form-group full-width">
                <label>Judul Buku <span style="color: var(--danger);">*</span></label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $book['title'] ?? '') }}" required>
            </div>
            
            <div class="form-group">
                <label>Penulis <span style="color: var(--danger);">*</span></label>
                <input type="text" name="author" class="form-control" value="{{ old('author', $book['author'] ?? '') }}" required>
            </div>

            <div class="form-group">
                <label>ISBN <span style="color: var(--danger);">*</span></label>
                <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $book['isbn'] ?? '') }}" required>
            </div>

            <div class="form-group">
                <label>Kategori <span style="color: var(--danger);">*</span></label>
                <select name="category" class="form-control" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ (old('category', $book['category'] ?? '') == $cat) ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="publisher" class="form-control" value="{{ old('publisher', $book['publisher'] ?? '') }}">
            </div>

            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="publishYear" class="form-control" value="{{ old('publishYear', $book['publishYear'] ?? '') }}">
            </div>

            <div class="form-group">
                <label>Jumlah Halaman</label>
                <input type="number" name="pages" class="form-control" value="{{ old('pages', $book['pages'] ?? '') }}">
            </div>

            <div class="form-group">
                <label>Total Stok (Eksemplar) <span style="color: var(--danger);">*</span></label>
                <input type="number" name="totalCopies" class="form-control" value="{{ old('totalCopies', $book['totalCopies'] ?? '') }}" required min="1">
            </div>

            @if(isset($book))
            <div class="form-group">
                <label>Stok Tersedia Saat Ini</label>
                <input type="number" name="availableCopies" class="form-control" value="{{ old('availableCopies', $book['availableCopies'] ?? '') }}" required min="0" max="{{ $book['totalCopies'] ?? 100 }}">
            </div>
            @endif

            <div class="form-group {{ isset($book) ? '' : 'full-width' }}">
                <label>Lokasi Rak</label>
                <input type="text" name="location" class="form-control" value="{{ old('location', $book['location'] ?? '') }}" placeholder="Contoh: Rak A-12">
            </div>

            <div class="form-group full-width">
                <label>URL Gambar Sampul (Opsional)</label>
                <input type="url" name="coverImage" class="form-control" value="{{ old('coverImage', $book['coverImage'] ?? '') }}" placeholder="https://...">
            </div>

            <div class="form-group full-width">
                <label>Sinopsis / Deskripsi</label>
                <textarea name="description" class="form-control" rows="5">{{ old('description', $book['description'] ?? '') }}</textarea>
            </div>
        </div>

        <div style="margin-top: 32px; display: flex; justify-content: flex-end; gap: 16px;">
            <a href="/books" class="btn-outline">Batal</a>
            <button type="submit" class="btn-primary">
                <span class="material-icons-outlined">save</span> 
                {{ isset($book) ? 'Simpan Perubahan' : 'Tambahkan Buku' }}
            </button>
        </div>
    </form>
</div>
@endsection
