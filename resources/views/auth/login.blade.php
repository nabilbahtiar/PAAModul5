@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-container">
    <div class="auth-form-section">
        <div class="auth-header">
            <h1>Selamat Datang Kembali</h1>
            <p>Silakan masuk ke akun Anda untuk melanjutkan.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <span class="material-icons-outlined">check_circle</span>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <span class="material-icons-outlined">error</span>
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan Alamat Email yang Terdaftar" required value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
            </div>

            <button type="submit" class="btn-primary">
                Masuk Sekarang
            </button>
        </form>

        <div class="auth-footer">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </div>
    </div>

    <div class="auth-image-section">
        <!-- Optional Background Image or Pattern -->
        <div style="position: absolute; inset: 0; background-image: url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'); background-size: cover; background-position: center; opacity: 0.25;"></div>
        
        <div class="auth-image-content">
            <div class="glass-panel">
                <h2>Ayo Eksplorasi Perpustakaan Digital Dari Mana Saja</h2>
                <p>Temukan ribuan koleksi buku terbaik kami. Jadikan membaca sebagai kebiasaan baik untuk generasi masa depan.</p>
            </div>
        </div>
    </div>
</div>
@endsection
