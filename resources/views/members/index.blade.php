@extends('layouts.app')

@section('title', 'Kelola Anggota')

@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>Kelola Anggota</h1>
        <p style="color: var(--text-muted);">Manajemen pengguna terdaftar di perpustakaan.</p>
    </div>
</div>

<form method="GET" action="/members" class="card" style="margin-bottom: 24px; display: flex; gap: 16px; align-items: flex-end; padding: 20px;">
    <div class="form-group" style="flex: 2; margin-bottom: 0;">
        <label>Cari Nama / Email / Kode</label>
        <input type="text" name="search" class="form-control" placeholder="Ketik kata kunci..." value="{{ request()->search }}">
    </div>
    <div class="form-group" style="flex: 1; margin-bottom: 0;">
        <label>Status Akun</label>
        <select name="isActive" class="form-control">
            <option value="">Semua Status</option>
            <option value="true" {{ request()->isActive == 'true' ? 'selected' : '' }}>Aktif</option>
            <option value="false" {{ request()->isActive == 'false' ? 'selected' : '' }}>Nonaktif</option>
        </select>
    </div>
    <button type="submit" class="btn-primary" style="height: 44px; padding: 0 24px;">Filter</button>
</form>

<div class="card" style="padding: 0; overflow-x: auto;">
    <table>
        <thead>
            <tr>
                <th>Member</th>
                <th>Kode</th>
                <th>Kontak</th>
                <th>Status</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $member)
            <tr>
                <td>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 700;">
                            {{ strtoupper(substr($member['name'] ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight: 600;">{{ $member['name'] ?? 'Unknown' }}</div>
                            <div style="font-size: 12px; color: var(--primary); font-weight: 600; text-transform: uppercase;">{{ $member['role'] ?? 'member' }}</div>
                        </div>
                    </div>
                </td>
                <td><span style="font-family: monospace; font-size: 13px; font-weight: 600; color: var(--text-muted);">{{ $member['memberCode'] ?? '-' }}</span></td>
                <td>
                    <div style="font-size: 13px;">{{ $member['email'] ?? '-' }}</div>
                    <div style="font-size: 12px; color: var(--text-muted);">{{ $member['phone'] ?? '-' }}</div>
                </td>
                <td>
                    @if($member['isActive'] ?? true)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Nonaktif</span>
                    @endif
                </td>
                <td style="text-align: right;">
                    <a href="/members/{{ $member['_id'] ?? $member['id'] }}" class="btn-primary" style="padding: 6px 12px; font-size: 12px;">
                        Detail & Kelola
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">Tidak ada data anggota.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
