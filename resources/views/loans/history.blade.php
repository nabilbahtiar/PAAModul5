@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')

@section('styles')
<style>
    .review-toggle-form {
        display: none;
        margin-top: 16px;
        padding: 20px;
        background: #f8fafc;
        border-radius: 12px;
        border: 1px solid var(--border);
        animation: slideDown 0.25s ease;
    }
    .review-toggle-form.open { display: block; }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* CSS-only star rating (RTL trick) */
    .star-select { display: flex; flex-direction: row-reverse; gap: 4px; margin-bottom: 12px; }
    .star-select input[type="radio"] { display: none; }
    .star-select label { font-size: 28px; cursor: pointer; color: #cbd5e1; transition: color 0.15s; line-height: 1; }
    .star-select input[type="radio"]:checked ~ label,
    .star-select label:hover,
    .star-select label:hover ~ label { color: #f59e0b; }

    /* Tampilan review yang sudah ada */
    .existing-review {
        margin-top: 16px;
        padding: 16px 20px;
        background: linear-gradient(135deg, #fffbeb, #fff7ed);
        border-radius: 12px;
        border: 1px solid #fde68a;
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }
    .star-display { color: #f59e0b; font-size: 18px; letter-spacing: 2px; }
    .star-empty { color: #e2e8f0; }
</style>
@endsection

@section('content')
<div style="margin-bottom: 32px;">
    <h1>Riwayat Peminjaman Saya</h1>
    <p style="color: var(--text-muted);">Lihat semua buku yang pernah kamu pinjam. Jangan lupa kasih ulasan ya!</p>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    @forelse($loans as $loan)
        @php
            $bookId     = $loan['book']['_id'] ?? ($loan['book']['id'] ?? null);
            $myReview   = $bookId ? ($myReviewsByBookId[$bookId] ?? null) : null;
            $isReturned = ($loan['status'] ?? '') === 'returned';
        @endphp
        <div style="padding: 24px; border-bottom: 1px solid var(--border);">

            {{-- Baris Utama --}}
            <div style="display: flex; gap: 24px;">
                <img src="{{ $loan['book']['coverImage'] ?? 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=200' }}"
                     alt="Cover"
                     style="width: 100px; height: 140px; border-radius: 8px; object-fit: cover; box-shadow: var(--shadow-sm); flex-shrink: 0;">

                <div style="flex: 1; display: flex; flex-direction: column;">
                    <h3 style="font-size: 18px; margin-bottom: 4px;">{{ $loan['book']['title'] ?? 'Tanpa Judul' }}</h3>
                    <div style="color: var(--text-muted); font-size: 14px; margin-bottom: 16px;">
                        Kode: <span style="font-family: monospace; font-weight: 600; color: var(--text-main);">{{ $loan['loanCode'] ?? '-' }}</span>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: auto; padding-top: 16px; border-top: 1px dashed var(--border);">
                        <div>
                            <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Tanggal Pinjam</div>
                            <div style="font-weight: 500;">{{ isset($loan['loanDate']) ? \Carbon\Carbon::parse($loan['loanDate'])->format('d M Y') : '-' }}</div>
                        </div>
                        <div>
                            <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Batas Waktu</div>
                            <div style="font-weight: 500; color: {{ ($loan['status'] ?? '') === 'overdue' ? 'var(--danger)' : 'inherit' }};">
                                {{ isset($loan['dueDate']) ? \Carbon\Carbon::parse($loan['dueDate'])->format('d M Y') : '-' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kolom Status & Tombol --}}
                <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 12px; min-width: 160px;">
                    @if(($loan['status'] ?? '') === 'borrowed')
                        <span class="badge badge-primary" style="font-size: 14px; padding: 6px 12px;">Sedang Dipinjam</span>

                    @elseif($isReturned)
                        <span class="badge badge-success" style="font-size: 14px; padding: 6px 12px;">Dikembalikan</span>
                        <div style="font-size: 12px; color: var(--text-muted);">
                            {{ isset($loan['returnDate']) ? \Carbon\Carbon::parse($loan['returnDate'])->format('d M Y') : '-' }}
                        </div>

                        {{-- Tampilkan tombol HANYA jika belum review --}}
                        @if($bookId && !$myReview)
                        <button onclick="toggleReview('review-{{ $loop->index }}')"
                                style="background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; border: none; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(79,70,229,0.3); transition: 0.2s;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width: 14px; height: 14px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                            Beri Ulasan
                        </button>
                        @elseif($myReview)
                        {{-- Badge sudah diulas --}}
                        <span style="font-size: 12px; font-weight: 600; color: #d97706; background: #fef3c7; padding: 4px 10px; border-radius: 20px; display: flex; align-items: center; gap: 4px;">
                            <svg viewBox="0 0 24 24" fill="#d97706" stroke="none" style="width: 12px; height: 12px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                            Sudah Diulas
                        </span>
                        @endif

                    @elseif(($loan['status'] ?? '') === 'overdue')
                        <span class="badge badge-danger" style="font-size: 14px; padding: 6px 12px;">Terlambat</span>
                        @if(($loan['fineAmount'] ?? 0) > 0)
                            <div style="background: #fef2f2; color: var(--danger); border: 1px solid #fecaca; padding: 8px 12px; border-radius: 8px; font-size: 13px; font-weight: 600;">
                                Denda: Rp {{ number_format($loan['fineAmount'], 0, ',', '.') }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            {{-- Tampilkan review yang sudah ada --}}
            @if($isReturned && $myReview)
            <div class="existing-review">
                <div style="flex-shrink: 0; width: 36px; height: 36px; border-radius: 50%; background: #fde68a; display: flex; align-items: center; justify-content: center;">
                    <svg viewBox="0 0 24 24" fill="#d97706" stroke="none" style="width: 18px; height: 18px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                </div>
                <div style="flex: 1;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                        <span class="star-display">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= ($myReview['rating'] ?? 0))
                                    ★
                                @else
                                    <span class="star-empty">★</span>
                                @endif
                            @endfor
                        </span>
                        <span style="font-size: 12px; font-weight: 600; color: #92400e;">Ulasan Saya</span>
                        <span style="font-size: 11px; color: var(--text-muted); margin-left: auto;">{{ isset($myReview['createdAt']) ? \Carbon\Carbon::parse($myReview['createdAt'])->format('d M Y') : '' }}</span>
                    </div>
                    <p style="font-size: 14px; color: #78350f; font-style: italic; margin: 0;">"{{ $myReview['comment'] ?? '' }}"</p>
                </div>
                {{-- Tombol hapus ulasan --}}
                <form action="/reviews/delete/{{ $myReview['_id'] }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?');" style="flex-shrink: 0;">
                    @csrf
                    <button type="submit" title="Hapus Ulasan" style="background: none; border: none; cursor: pointer; color: #fca5a5; padding: 4px; border-radius: 6px; transition: 0.2s; display: flex;" onmouseover="this.style.color='var(--danger)'" onmouseout="this.style.color='#fca5a5'">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width: 16px; height: 16px;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><path d="M9 6V4h6v2"></path></svg>
                    </button>
                </form>
            </div>
            @endif

            {{-- Form Ulasan Inline (hanya muncul jika belum review dan sudah dikembalikan) --}}
            @if($isReturned && $bookId && !$myReview)
            <div id="review-{{ $loop->index }}" class="review-toggle-form">
                <h4 style="margin-bottom: 14px; font-size: 15px; display: flex; align-items: center; gap: 8px; color: var(--primary);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width: 16px; height: 16px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                    Ulasan untuk "{{ $loan['book']['title'] ?? 'Buku ini' }}"
                </h4>
                <form action="/reviews" method="POST">
                    @csrf
                    <input type="hidden" name="bookId" value="{{ $bookId }}">

                    <div style="margin-bottom: 12px;">
                        <label style="font-size: 13px; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 6px;">Pilih Rating</label>
                        <div class="star-select">
                            <input type="radio" id="s5-{{ $loop->index }}" name="rating" value="5"><label for="s5-{{ $loop->index }}" title="5">★</label>
                            <input type="radio" id="s4-{{ $loop->index }}" name="rating" value="4"><label for="s4-{{ $loop->index }}" title="4">★</label>
                            <input type="radio" id="s3-{{ $loop->index }}" name="rating" value="3" checked><label for="s3-{{ $loop->index }}" title="3">★</label>
                            <input type="radio" id="s2-{{ $loop->index }}" name="rating" value="2"><label for="s2-{{ $loop->index }}" title="2">★</label>
                            <input type="radio" id="s1-{{ $loop->index }}" name="rating" value="1"><label for="s1-{{ $loop->index }}" title="1">★</label>
                        </div>
                    </div>

                    <div style="margin-bottom: 14px;">
                        <label style="font-size: 13px; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 6px;">Komentar</label>
                        <textarea name="comment" class="form-control" rows="3"
                            placeholder="Tulis pendapatmu tentang buku ini..." required minlength="5"
                            style="resize: none;"></textarea>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn-primary" style="padding: 8px 20px; font-size: 13px;">Kirim Ulasan</button>
                        <button type="button" onclick="toggleReview('review-{{ $loop->index }}')"
                            style="padding: 8px 16px; font-size: 13px; background: white; border: 1px solid var(--border); border-radius: 8px; cursor: pointer; font-weight: 500;">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
            @endif

        </div>
    @empty
        <div style="padding: 60px; text-align: center;">
            <svg viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="width: 64px; height: 64px; margin: 0 auto 16px; display: block;"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
            <h3 style="margin-bottom: 8px;">Belum Ada Riwayat</h3>
            <p style="color: var(--text-muted);">Kamu belum pernah pinjam buku. Yuk cari dulu!</p>
            <a href="/books" class="btn-primary" style="margin-top: 24px;">Lihat Katalog</a>
        </div>
    @endforelse
</div>
@endsection

@section('scripts')
<script>
function toggleReview(id) {
    const el = document.getElementById(id);
    el.classList.toggle('open');
    if (el.classList.contains('open')) {
        setTimeout(() => el.scrollIntoView({ behavior: 'smooth', block: 'nearest' }), 50);
    }
}
</script>
@endsection
