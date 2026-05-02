<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Manajemen Perpustakaan</title>

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            background: #0f172a;
            color: #333;
        }

        .split-screen {
            display: flex;
            width: 100%;
            height: 100%;
        }

        /* LEFT SIDE - VISUALS */
        .left-side {
            flex: 1.2;
            position: relative;
            background: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80') center/cover no-repeat;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
        }

        .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
            z-index: 1;
        }

        .left-content {
            position: relative;
            z-index: 2;
            color: white;
            max-width: 600px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: auto;
            position: absolute;
            top: 40px;
            left: 60px;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            background: white;
            color: #4f46e5;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }

        .left-content h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 56px;
            line-height: 1.1;
            margin-bottom: 24px;
            font-weight: 700;
        }

        .left-content p {
            font-size: 18px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.8);
        }

        /* RIGHT SIDE - FORM */
        .right-side {
            flex: 1;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            position: relative;
        }

        .auth-container {
            width: 100%;
            max-width: 420px;
        }

        .auth-header {
            margin-bottom: 40px;
        }

        .auth-header h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .auth-header p {
            color: #64748b;
            font-size: 15px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #334155;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper .material-icons-outlined {
            position: absolute;
            left: 16px;
            color: #94a3b8;
            font-size: 20px;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 15px;
            background: #f8fafc;
            transition: all 0.2s;
            outline: none;
            color: #0f172a;
        }

        .form-control:focus {
            background: white;
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: #4338ca;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px rgba(79, 70, 229, 0.5);
        }

        .alert {
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }

        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }

        .footer-link {
            text-align: center;
            margin-top: 32px;
            font-size: 14px;
            color: #64748b;
        }

        .footer-link a {
            color: #4f46e5;
            font-weight: 600;
            text-decoration: none;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 900px) {
            .left-side { display: none; }
        }
    </style>
</head>
<body>

<div class="split-screen">
    <!-- LEFT SIDE -->
    <div class="left-side">
        <div class="overlay"></div>
        <div class="brand">
            <div class="brand-icon">
                <span class="material-icons-outlined">local_library</span>
            </div>
            Perpustakaan
        </div>
        <div class="left-content">
            <h1>Eksplorasi Dunia Tanpa Batas</h1>
            <p>Manajemen perpustakaan yang efisien, mudah digunakan, dan dirancang khusus untuk kenyamanan membaca Anda.</p>
        </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="right-side">
        <div class="auth-container">
            <div class="auth-header">
                <h2>Selamat Datang Kembali</h2>
                <p>Silakan masuk ke akun Anda untuk melanjutkan</p>
            </div>

            @if(session('error'))
                <div class="alert alert-error">
                    <span class="material-icons-outlined">error_outline</span>
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    <span class="material-icons-outlined">check_circle</span>
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="/login">
                @csrf
                <div class="form-group">
                    <label>Alamat Email</label>
                    <div class="input-wrapper">
                        <span class="material-icons-outlined">email</span>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required autocomplete="email" autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label>Kata Sandi</label>
                    <div class="input-wrapper">
                        <span class="material-icons-outlined">lock</span>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    Masuk Sekarang
                    <span class="material-icons-outlined">arrow_forward</span>
                </button>
            </form>

            <div class="footer-link">
                Belum memiliki akun? <a href="/register">Buat Akun Baru</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>