@extends('layouts.app')

@section('title', 'Tagihan Saya')

@section('content')

{{-- Header --}}
<div style="margin-bottom: 28px;">
    <h1>Tagihan Denda Saya</h1>
    <p style="color: var(--text-muted);">Bayar dendamu sebelum batas waktu agar bisa pinjam buku lagi.</p>
</div>

{{-- Ringkasan / Summary Cards --}}
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px;">
    {{-- Total Tagihan --}}
    <div class="card" style="display: flex; align-items: center; gap: 14px; padding: 20px;">
        <div style="width: 48px; height: 48px; border-radius: 14px; background: #e0e7ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width: 22px; height: 22px;"><rect x="2" y="4" width="20" height="16" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Total Tagihan</div>
            <div style="font-size: 24px; font-weight: 700; color: var(--text-main); line-height: 1.2;">{{ $memberStats['totalCount'] ?? 0 }}</div>
            <div style="font-size: 12px; color: var(--text-muted);">tagihan</div>
        </div>
    </div>

    {{-- Total Nominal --}}
    <div class="card" style="display: flex; align-items: center; gap: 14px; padding: 20px;">
        <div style="width: 48px; height: 48px; border-radius: 14px; background: #fae8ff; color: #c026d3; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width: 22px; height: 22px;"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Total Nominal</div>
            <div style="font-size: 20px; font-weight: 700; color: var(--text-main); line-height: 1.2; white-space: nowrap;">
                <span style="font-size: 12px; color: var(--text-muted);">Rp</span> {{ number_format($memberStats['totalAmount'] ?? 0, 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- Sudah Lunas --}}
    <div class="card" style="display: flex; align-items: center; gap: 14px; padding: 20px;">
        <div style="width: 48px; height: 48px; border-radius: 14px; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width: 22px; height: 22px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Sudah Lunas</div>
            <div style="font-size: 24px; font-weight: 700; color: #16a34a; line-height: 1.2;">{{ $memberStats['paidCount'] ?? 0 }}</div>
            <div style="font-size: 12px; color: var(--text-muted);">Rp {{ number_format($memberStats['paidAmount'] ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- Belum Lunas --}}
    <div class="card" style="display: flex; align-items: center; gap: 14px; padding: 20px; {{ ($memberStats['unpaidCount'] ?? 0) > 0 ? 'border-color: #fecaca; background: #fef2f2;' : '' }}">
        <div style="width: 48px; height: 48px; border-radius: 14px; background: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width: 22px; height: 22px;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Belum Lunas</div>
            <div style="font-size: 24px; font-weight: 700; color: #dc2626; line-height: 1.2;">{{ $memberStats['unpaidCount'] ?? 0 }}</div>
            <div style="font-size: 12px; color: #dc2626; font-weight: 600;">Rp {{ number_format($memberStats['unpaidAmount'] ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

@if(($memberStats['unpaidCount'] ?? 0) > 0)
<div class="alert alert-error" style="margin-bottom: 24px;">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width: 20px; height: 20px; flex-shrink: 0;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
    Kamu masih punya <strong>{{ $memberStats['unpaidCount'] }} tagihan belum lunas</strong>. Hubungi petugas perpustakaan untuk melakukan pembayaran.
</div>
@endif

{{-- Tabel Denda --}}
<div class="card" style="padding: 0; overflow-x: auto;">
    <table>
        <thead>
            <tr>
                <th>Kode Tagihan</th>
                <th>Alasan</th>
                <th>Nominal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($fines as $fine)
            <tr>
                <td>
                    <span style="font-family: monospace; font-size: 13px; font-weight: 600; color: var(--text-muted);">{{ $fine['fineCode'] ?? '-' }}</span>
                    <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">{{ isset($fine['createdAt']) ? \Carbon\Carbon::parse($fine['createdAt'])->format('d M Y') : '' }}</div>
                </td>
                <td>
                    <div style="font-weight: 600; text-transform: capitalize;">{{ $fine['reason'] ?? 'Keterlambatan' }}</div>
                    @if(($fine['reason'] ?? '') === 'keterlambatan')
                        <div style="font-size: 12px; color: var(--text-muted);">Terlambat {{ $fine['lateDays'] ?? 0 }} hari</div>
                    @endif
                </td>
                <td>
                    <strong style="color: var(--text-main); font-size: 15px;">Rp {{ number_format($fine['amount'] ?? 0, 0, ',', '.') }}</strong>
                </td>
                <td>
                    @if(($fine['status'] ?? '') === 'unpaid')
                        <span class="badge badge-danger">Belum Lunas</span>
                    @else
                        <span class="badge badge-success">Lunas</span>
                        <div style="font-size: 11px; color: var(--text-muted); margin-top: 4px;">
                            {{ isset($fine['paidAt']) ? \Carbon\Carbon::parse($fine['paidAt'])->format('d M Y') : '' }}
                        </div>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; padding: 48px; color: var(--text-muted);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="width: 48px; height: 48px; margin: 0 auto 12px; display: block;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    Tidak ada tagihan denda. Kamu baik-baik saja! 🎉
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
