@extends('layouts.app')

@section('title', $book['title'] ?? 'Detail Buku')

@section('styles')
<style>
    .detail-grid {
        display: grid; grid-template-columns: 300px 1fr; gap: 32px;
    }
    @media (max-width: 1024px) {
        .detail-grid { grid-template-columns: 1fr; }
    }
    .cover-wrapper {
        background: white; padding: 16px; border-radius: var(--radius-xl);
        box-shadow: var(--shadow-sm); border: 1px solid var(--border);
        position: sticky; top: 100px;
    }
    .cover-img {
        width: 100%; height: auto; border-radius: var(--radius-md);
        box-shadow: var(--shadow-md); margin-bottom: 24px;
    }
    .info-card {
        background: white; border-radius: var(--radius-xl); padding: 32px;
        box-shadow: var(--shadow-sm); border: 1px solid var(--border);
    }
    .book-title { font-size: 32px; margin-bottom: 8px; line-height: 1.2; }
    .book-author { font-size: 18px; color: var(--text-muted); margin-bottom: 24px; display: flex; align-items: center; gap: 8px; }
    .meta-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 16px; margin-bottom: 32px; padding: 24px;
        background: #f8fafc; border-radius: var(--radius-lg); border: 1px solid var(--border);
    }
    .meta-item { display: flex; flex-direction: column; gap: 4px; }
    .meta-label { font-size: 12px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; }
    .meta-value { font-size: 15px; font-weight: 600; color: var(--text-main); }
    .synopsis { font-size: 15px; line-height: 1.7; color: var(--text-main); margin-bottom: 32px; }
    
    .review-section { margin-top: 40px; }
    .review-card {
        padding: 20px; border-bottom: 1px solid var(--border);
    }
    .review-card:last-child { border-bottom: none; }
    .reviewer-info { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
    .reviewer-avatar { width: 40px; height: 40px; border-radius: 50%; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: bold; }
    .reviewer-name { font-weight: 600; font-size: 14px; }
    .review-date { font-size: 12px; color: var(--text-muted); }
    .review-text { font-size: 14px; line-height: 1.6; color: var(--text-main); }
    .stars { color: #f59e0b; display: flex; align-items: center; gap: 2px; }
</style>
@endsection

@section('content')
<a href="/books" class="btn-outline" style="display: inline-flex; margin-bottom: 24px;">
    <span class="material-icons-outlined">arrow_back</span> Kembali
</a>

<div class="detail-grid">
    <!-- Kolom Kiri: Cover & Action -->
    <div>
        <div class="cover-wrapper">
            <img src="{{ $book['coverImage'] ?? 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=400' }}" alt="Cover" class="cover-img">
            
            <div style="text-align: center; margin-bottom: 24px;">
                <div style="font-size: 14px; color: var(--text-muted); margin-bottom: 8px;">Ketersediaan</div>
                <div style="font-size: 24px; font-weight: 700; color: {{ ($book['availableCopies'] ?? 0) > 0 ? 'var(--success)' : 'var(--danger)' }};">
                    {{ $book['availableCopies'] ?? 0 }} / {{ $book['totalCopies'] ?? 0 }}
                </div>
            </div>

            @if(session('role') === 'member')
                @if(($book['availableCopies'] ?? 0) > 0)
                    <form action="/loans/borrow" method="POST">
                        @csrf
                        <input type="hidden" name="bookId" value="{{ $book['_id'] ?? $book['id'] }}">
                        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                            <span class="material-icons-outlined">bookmark_add</span> Pinjam Buku Ini
                        </button>
                    </form>
                @else
                    <button class="btn-primary" style="width: 100%; justify-content: center; background: #94a3b8; cursor: not-allowed;" disabled>
                        Habis Dipinjam
                    </button>
                @endif
            @elseif(session('role') === 'admin')
                <div style="display: flex; gap: 12px; flex-direction: column;">
                    <a href="/books/edit/{{ $book['_id'] ?? $book['id'] }}" class="btn-primary" style="justify-content: center; background: var(--warning);">
                        <span class="material-icons-outlined">edit</span> Edit Buku
                    </a>
                    <form action="/books/delete/{{ $book['_id'] ?? $book['id'] }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                        @csrf
                        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; background: var(--danger);">
                            <span class="material-icons-outlined">delete</span> Hapus Buku
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <!-- Kolom Kanan: Detail & Review -->
    <div>
        <div class="info-card">
            <span class="badge badge-primary" style="margin-bottom: 16px;">{{ strtoupper($book['category'] ?? 'UMUM') }}</span>
            <h1 class="book-title">{{ $book['title'] ?? 'Tanpa Judul' }}</h1>
            <div class="book-author">
                <span class="material-icons-outlined">person</span>
                Oleh <b>{{ $book['author'] ?? 'Penulis Anonim' }}</b>
            </div>

            <div class="meta-grid">
                <div class="meta-item">
                    <span class="meta-label">ISBN</span>
                    <span class="meta-value">{{ $book['isbn'] ?? '-' }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Penerbit</span>
                    <span class="meta-value">{{ $book['publisher'] ?? '-' }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Tahun Terbit</span>
                    <span class="meta-value">{{ $book['publishYear'] ?? '-' }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Jumlah Halaman</span>
                    <span class="meta-value">{{ $book['pages'] ?? '-' }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Lokasi Rak</span>
                    <span class="meta-value">{{ $book['location'] ?? '-' }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Rating</span>
                    <span class="meta-value" style="display: flex; align-items: center; gap: 4px;">
                        <span class="material-icons-outlined" style="font-size: 16px; color: #f59e0b;">star</span>
                        {{ $book['rating'] ?? '0.0' }} ({{ $book['totalReviews'] ?? 0 }})
                    </span>
                </div>
            </div>

            <h3 style="margin-bottom: 12px; font-size: 18px;">Sinopsis</h3>
            <div class="synopsis">
                {{ $book['description'] ?? 'Tidak ada sinopsis untuk buku ini.' }}
            </div>

            <!-- Bagian Review -->
            <div class="review-section">
                <h3 style="margin-bottom: 24px; font-size: 18px; border-bottom: 1px solid var(--border); padding-bottom: 16px;">
                    Apa kata mereka? ({{ count($reviews) }})
                </h3>

                @if(session('role') === 'member')
                <form action="/reviews" method="POST" style="margin-bottom: 32px; background: #f8fafc; padding: 24px; border-radius: 16px; border: 1px solid var(--border);">
                    @csrf
                    <input type="hidden" name="bookId" value="{{ $book['_id'] ?? $book['id'] }}">
                    <h4 style="margin-bottom: 16px;">Gimana menurut kamu?</h4>
                    <div class="form-group">
                        <label>Beri Rating (1-5)</label>
                        <select name="rating" class="form-control" style="width: 150px;">
                            <option value="5">5 Bintang (Sangat Bagus)</option>
                            <option value="4">4 Bintang (Bagus)</option>
                            <option value="3">3 Bintang (Cukup)</option>
                            <option value="2">2 Bintang (Kurang)</option>
                            <option value="1">1 Bintang (Buruk)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Komentar</label>
                        <textarea name="comment" class="form-control" rows="3" placeholder="Tulis pendapatmu di sini..." required minlength="5"></textarea>
                    </div>
                    <button type="submit" class="btn-primary" style="padding: 8px 16px; font-size: 13px;">Kirim Ulasan</button>
                </form>
                @endif

                <div class="review-list">
                    @forelse($reviews as $review)
                        <div class="review-card">
                            <div class="reviewer-info">
                                <div class="reviewer-avatar">
                                    {{ strtoupper(substr($review['member']['name'] ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="reviewer-name">{{ $review['member']['name'] ?? 'User' }}</div>
                                    <div class="review-date">{{ isset($review['createdAt']) ? \Carbon\Carbon::parse($review['createdAt'])->diffForHumans() : '-' }}</div>
                                </div>
                                <div class="stars" style="margin-left: auto;">
                                    @for($i=1; $i<=5; $i++)
                                        <span class="material-icons-outlined" style="font-size: 16px; color: {{ $i <= ($review['rating'] ?? 0) ? '#f59e0b' : '#e2e8f0' }}">star</span>
                                    @endfor
                                </div>
                            </div>
                            <div class="review-text">
                                {{ $review['comment'] ?? '' }}
                            </div>
                            @if(session('role') === 'admin' || (session('user._id') && session('user._id') == ($review['member']['_id'] ?? '')))
                                <form action="/reviews/delete/{{ $review['_id'] }}" method="POST" style="margin-top: 12px; text-align: right;">
                                    @csrf
                                    <button type="submit" style="background: none; border: none; color: var(--danger); font-size: 12px; font-weight: 600; cursor: pointer;">Hapus Ulasan</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <div style="text-align: center; padding: 32px; color: var(--text-muted);">
                            Belum ada yang kasih ulasan nih.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
