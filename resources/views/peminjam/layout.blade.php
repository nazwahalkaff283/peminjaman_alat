<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Peminjam - Sistem Peminjaman Alat')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    @stack('styles')

    <style>
        /* Keep box-sizing but avoid resetting default margins/padding so Bootstrap spacing works */
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: white; /* dark slate */
            color: #e6eef8;
        }

        .navbar {
            background: linear-gradient(90deg, #111827 0%, #1f2937 100%);
            color: #e5e7eb;
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 700;
            color: #e6eef8;
        }

        .brand .bi {
            font-size: 22px;
            color: #9ca3af;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .user-info {
            font-size: 13px;
            text-align: right;
            color: #cbd5e1;
        }

        .user-info .username {
            font-weight: 700;
            display: block;
            color: #f8fafc;
        }

        .user-info .role {
            font-size: 12px;
            opacity: 0.8;
            display: block;
            color: #9ca3af;
        }

        .logout-form { display: inline; }

        .logout-btn { /* Bootstrap btn used instead; no custom styling needed */ }

        .main-container {
            min-height: calc(100vh - 70px);
            padding: 20px;
            display: block;
            background: transparent;
        }

        .content {
            max-width: 1100px;
            margin: 0 auto;
            padding: 30px;
            background: transparent;
            border-radius: 6px;
            color: #e6eef8;
        }

        @media (max-width: 768px) {
            .main-container {
                padding: 15px;
            }

            .navbar {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

            .navbar h1 {
                font-size: 20px;
            }

            .navbar-right {
                width: 100%;
                justify-content: center;
            }

            .content {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar">
        <h1 class="brand"><i class="bi bi-box-seam"></i> <span class="brand-text">Sistem Peminjaman Alat</span></h1>
        <div class="navbar-right">
            <div class="user-info">
                <span class="username">{{ session('pengguna_nama') }}</span>
                <span class="role">Peminjam</span>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </nav>

    <div class="main-container">
        {{-- Content (full width) --}}
        <main class="content">
            @yield('content')
        </main>
    </div>
    <!-- Bootstrap JS (bundle includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
