@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
<a href="/members" class="btn-outline" style="display: inline-flex; margin-bottom: 24px;">
    <span class="material-icons-outlined">arrow_back</span> Kembali
</a>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px;">
    <!-- Kiri: Info Profil -->
    <div>
        <div class="card" style="text-align: center; margin-bottom: 24px;">
            <div style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; display: flex; align-items: center; justify-content: center; font-size: 40px; font-weight: 700; margin: 0 auto 16px;">
                {{ strtoupper(substr($member['name'] ?? 'U', 0, 1)) }}
            </div>
            <h2 style="font-size: 20px; margin-bottom: 4px;">{{ $member['name'] ?? 'Unknown' }}</h2>
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 16px;">{{ $member['email'] ?? '-' }}</p>
            
            <div style="display: flex; justify-content: center; gap: 8px; margin-bottom: 24px;">
                <span class="badge badge-primary">{{ $member['memberCode'] ?? '-' }}</span>
                @if($member['isActive'] ?? true)
                    <span class="badge badge-success">Akun Aktif</span>
                @else
                    <span class="badge badge-danger">Akun Nonaktif</span>
                @endif
            </div>

            <div style="text-align: left; padding-top: 16px; border-top: 1px solid var(--border);">
                <div style="margin-bottom: 12px;">
                    <span style="font-size: 11px; font-weight: 600; color: var(--text-muted); text-transform: uppercase;">Telepon</span>
                    <div style="font-size: 14px;">{{ $member['phone'] ?? '-' }}</div>
                </div>
                <div style="margin-bottom: 12px;">
                    <span style="font-size: 11px; font-weight: 600; color: var(--text-muted); text-transform: uppercase;">Alamat</span>
                    <div style="font-size: 14px;">{{ $member['address'] ?? '-' }}</div>
                </div>
                <div style="margin-bottom: 12px;">
                    <span style="font-size: 11px; font-weight: 600; color: var(--text-muted); text-transform: uppercase;">Terdaftar Sejak</span>
                    <div style="font-size: 14px;">{{ isset($member['createdAt']) ? \Carbon\Carbon::parse($member['createdAt'])->format('d M Y') : '-' }}</div>
                </div>
            </div>
        </div>

        <div class="card">
            <h3 style="font-size: 16px; margin-bottom: 16px;">Kelola Status Anggota</h3>
            <form action="/members/{{ $member['_id'] ?? $member['id'] }}/status" method="POST">
                @csrf
                <div class="form-group">
                    <label>Status Akun</label>
                    <select name="isActive" class="form-control">
                        <option value="1" {{ ($member['isActive'] ?? true) ? 'selected' : '' }}>Aktif (Diizinkan Meminjam)</option>
                        <option value="0" {{ !($member['isActive'] ?? true) ? 'selected' : '' }}>Nonaktif (Diblokir)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Limit Peminjaman Bersamaan</label>
                    <input type="number" name="maxBorrowLimit" class="form-control" value="{{ $member['maxBorrowLimit'] ?? 3 }}" min="1">
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <!-- Kanan: Statistik & Aktivitas -->
    <div>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px;">
            <div class="card" style="padding: 20px;">
                <div style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 8px;">Total Meminjam</div>
                <h3 style="font-size: 28px; color: var(--primary);">{{ $member['totalBorrowed'] ?? 0 }}</h3>
            </div>
            <div class="card" style="padding: 20px;">
                <div style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 8px;">Peminjaman Aktif</div>
                <h3 style="font-size: 28px; color: var(--success);">{{ count($stats['activeLoans'] ?? []) }}</h3>
            </div>
            <div class="card" style="padding: 20px;">
                <div style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 8px;">Denda Belum Dibayar</div>
                <h3 style="font-size: 28px; color: var(--danger);">{{ count($stats['unpaidFines'] ?? []) }}</h3>
            </div>
        </div>

        <div class="card" style="margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h3 style="font-size: 18px;">Peminjaman Sedang Berjalan</h3>
                <a href="/loans?memberId={{ $member['_id'] ?? $member['id'] }}" style="font-size: 13px; color: var(--primary); font-weight: 600;">Lihat Semua</a>
            </div>
            @if(count($stats['activeLoans'] ?? []) > 0)
                @foreach($stats['activeLoans'] as $loan)
                    <div style="padding: 12px; border: 1px solid var(--border); border-radius: 8px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-weight: 600; margin-bottom: 4px;">{{ $loan['book']['title'] ?? 'Buku' }}</div>
                            <div style="font-size: 12px; color: {{ ($loan['status'] ?? '') === 'overdue' ? 'var(--danger)' : 'var(--text-muted)' }};">
                                Batas: {{ isset($loan['dueDate']) ? \Carbon\Carbon::parse($loan['dueDate'])->format('d M Y') : '-' }}
                            </div>
                        </div>
                        @if(($loan['status'] ?? '') === 'overdue')
                            <span class="badge badge-danger">Terlambat</span>
                        @else
                            <span class="badge badge-primary">Aktif</span>
                        @endif
                    </div>
                @endforeach
            @else
                <div style="text-align: center; padding: 20px; color: var(--text-muted); background: #f8fafc; border-radius: 8px;">Tidak ada peminjaman aktif.</div>
            @endif
        </div>

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h3 style="font-size: 18px;">Tagihan Denda Belum Lunas</h3>
            </div>
            @if(count($stats['unpaidFines'] ?? []) > 0)
                @foreach($stats['unpaidFines'] as $fine)
                    <div style="padding: 12px; border: 1px solid #fecaca; background: #fef2f2; border-radius: 8px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-weight: 600; color: var(--danger); margin-bottom: 4px;">Rp {{ number_format($fine['amount'] ?? 0, 0, ',', '.') }}</div>
                            <div style="font-size: 12px; color: #991b1b;">Alasan: {{ ucfirst($fine['reason'] ?? 'keterlambatan') }}</div>
                        </div>
                        <a href="/fines" class="btn-primary" style="padding: 4px 12px; font-size: 12px; background: var(--danger);">Kelola</a>
                    </div>
                @endforeach
            @else
                <div style="text-align: center; padding: 20px; color: var(--text-muted); background: #f8fafc; border-radius: 8px;">Tidak ada denda tertunggak.</div>
            @endif
        </div>
    </div>
</div>
@endsection
