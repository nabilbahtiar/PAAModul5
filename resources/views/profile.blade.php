@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<style>
    .profile-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
    }
    @media (min-width: 1024px) {
        .profile-grid { grid-template-columns: 1fr 1fr; }
    }
    .profile-header {
        display: flex; align-items: center; gap: 20px;
        margin-bottom: 24px; padding-bottom: 24px; border-bottom: 1px solid var(--border);
    }
    .profile-avatar {
        width: 80px; height: 80px; border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white; font-size: 32px; font-weight: 700;
        display: flex; align-items: center; justify-content: center;
        box-shadow: var(--shadow-md);
    }
    .profile-info h2 { font-size: 24px; margin-bottom: 4px; }
    .profile-info p { color: var(--text-muted); font-size: 14px; }
</style>

<div class="profile-grid">
    <!-- Edit Profil -->
    <div class="card">
        <div class="profile-header">
            <div class="profile-avatar">
                {{ strtoupper(substr($user['name'] ?? 'U', 0, 1)) }}
            </div>
            <div class="profile-info">
                <h2>{{ $user['name'] ?? 'User' }}</h2>
                <p>{{ $user['email'] ?? 'email@example.com' }}</p>
                @if(($user['role'] ?? '') === 'member')
                    <span class="badge badge-primary" style="margin-top: 8px;">{{ $user['memberCode'] ?? 'Member' }}</span>
                @else
                    <span class="badge badge-warning" style="margin-top: 8px;">Administrator</span>
                @endif
            </div>
        </div>

        <h3 style="margin-bottom: 16px; font-size: 18px;">Informasi Dasar</h3>
        <form action="/profile/update" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ $user['name'] ?? '' }}" required>
            </div>
            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="phone" class="form-control" value="{{ $user['phone'] ?? '' }}" placeholder="0812...">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="address" class="form-control" rows="3" placeholder="Alamat lengkap...">{{ $user['address'] ?? '' }}</textarea>
            </div>
            <button type="submit" class="btn-primary">
                <span class="material-icons-outlined">save</span> Simpan Perubahan
            </button>
        </form>
    </div>

    <!-- Ubah Password -->
    <div class="card">
        <h3 style="margin-bottom: 16px; font-size: 18px; padding-bottom: 16px; border-bottom: 1px solid var(--border);">Ubah Kata Sandi</h3>
        <form action="/profile/password" method="POST">
            @csrf
            <div class="form-group">
                <label>Kata Sandi Saat Ini</label>
                <input type="password" name="currentPassword" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Kata Sandi Baru</label>
                <input type="password" name="newPassword" class="form-control" required minlength="6">
            </div>
            <button type="submit" class="btn-primary" style="background: var(--text-main);">
                <span class="material-icons-outlined">lock_reset</span> Perbarui Kata Sandi
            </button>
        </form>

        @if(($user['role'] ?? '') === 'member')
            <div style="margin-top: 40px; padding-top: 24px; border-top: 1px solid var(--border);">
                <h3 style="margin-bottom: 16px; font-size: 18px;">Statistik Keanggotaan</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div style="padding: 16px; background: #f8fafc; border-radius: 12px; border: 1px solid var(--border);">
                        <div style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Total Pinjam</div>
                        <div style="font-size: 24px; font-weight: 700; font-family: 'Outfit'; color: var(--primary);">{{ $user['totalBorrowed'] ?? 0 }} <span style="font-size: 14px; color: var(--text-muted); font-weight: 500;">Buku</span></div>
                    </div>
                    <div style="padding: 16px; background: #f8fafc; border-radius: 12px; border: 1px solid var(--border);">
                        <div style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Limit Pinjam</div>
                        <div style="font-size: 24px; font-weight: 700; font-family: 'Outfit'; color: var(--secondary);">{{ $user['maxBorrowLimit'] ?? 3 }} <span style="font-size: 14px; color: var(--text-muted); font-weight: 500;">Buku</span></div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
