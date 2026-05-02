<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Perpustakaan Nabil</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --secondary: #0ea5e9;
            --surface: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --radius-xl: 24px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        h1, h2, h3 { font-family: 'Outfit', sans-serif; }
        a { text-decoration: none; color: var(--primary); font-weight: 500; }

        body {
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .auth-container {
            width: 100%;
            max-width: 1000px;
            background: var(--surface);
            border-radius: var(--radius-xl);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            display: flex;
            overflow: hidden;
            min-height: 600px;
        }

        .auth-form-section {
            flex: 1;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-image-section {
            flex: 1;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            position: relative;
            display: none;
        }

        @media (min-width: 768px) {
            .auth-image-section { display: block; }
        }

        .auth-image-content {
            position: absolute;
            bottom: 48px;
            left: 48px;
            right: 48px;
            color: white;
            z-index: 10;
        }

        .auth-image-content h2 { font-size: 32px; margin-bottom: 16px; line-height: 1.2; }
        .auth-image-content p { font-size: 16px; opacity: 0.9; line-height: 1.6; }

        .glass-panel {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 32px;
            border-radius: 20px;
        }

        .alert {
            padding: 16px; border-radius: 12px; margin-bottom: 24px; font-weight: 500;
            display: flex; align-items: center; gap: 10px; font-size: 14px;
        }
        .alert-success { background: #dcfce7; color: #16a34a; }
        .alert-error { background: #fef2f2; color: #dc2626; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: 600; color: var(--text-main); }
        .form-control { width: 100%; padding: 14px 16px; border: 1px solid var(--border); border-radius: 12px; font-size: 15px; background: #f8fafc; transition: 0.2s; outline: none; }
        .form-control:focus { background: white; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(79,70,229,0.1); }
        
        .btn-primary {
            width: 100%; background: var(--primary); color: white;
            border: none; padding: 14px; border-radius: 12px;
            font-weight: 600; font-size: 16px; cursor: pointer; transition: 0.2s;
        }
        .btn-primary:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 8px 16px rgba(79,70,229,0.3); }

        .auth-header { margin-bottom: 32px; text-align: center; }
        .auth-header h1 { font-size: 32px; color: var(--text-main); margin-bottom: 8px; }
        .auth-header p { color: var(--text-muted); }
        
        .auth-footer { margin-top: 32px; text-align: center; font-size: 14px; color: var(--text-muted); }
    </style>
</head>
<body>

    @yield('content')

</body>
</html>
