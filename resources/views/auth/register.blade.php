@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="auth-container">
    <div class="auth-image-section" style="background: linear-gradient(135deg, #0ea5e9, #4f46e5);">
        <div style="position: absolute; inset: 0; background-image: url('https://images.unsplash.com/photo-1519682337058-a94d519337bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'); background-size: cover; background-position: center; opacity: 0.25;"></div>
        
        <div class="auth-image-content">
            <div class="glass-panel">
                <h2>Bergabunglah Bersama Kami</h2>
                <p>Dapatkan akses ke Perpustakaan Nabil untuk mengakses Perpustakaan Digital secara mudah dan dari mana saja</p>
            </div>
        </div>
    </div>

    <div class="auth-form-section">
        <div class="auth-header" style="margin-bottom: 24px;">
            <h1>Buat Akun Baru</h1>
            <p>Isi formulir di bawah ini untuk menjadi anggota perpustakaan.</p>
        </div>

        @if(session('error'))
            <div class="alert alert-error">
                <span class="material-icons-outlined">error</span>
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Masukkan Nama Lengkap" required value="{{ old('name') }}">
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan Alamat Email" required value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label for="phone">Nomor Telepon</label>
                <input type="text" id="phone" name="phone" class="form-control" placeholder="Contoh: 08123456789" required value="{{ old('phone') }}">
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan Minimal 6 Karakter Kata Sandi" required minlength="6">
            </div>

            <button type="submit" class="btn-primary" style="margin-top: 10px;">
                Daftar Sekarang
            </button>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>
</div>
@endsection
