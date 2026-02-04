
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { margin: 0; font-family: 'Poppins', 'Segoe UI', sans-serif; background: #f4eeee; }
        .navbar {
            background: linear-gradient(135deg, #4a0000 0%, #800000 100%);
            color: white;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar h1 { font-size: 20px; text-transform: uppercase; letter-spacing: 2px; display: flex; align-items: center; gap: 10px; }
        .navbar-right { display: flex; align-items: center; gap: 20px; }
        .navbar-right a { color: white; text-decoration: none; padding: 8px 16px; border-radius: 20px; transition: background 0.2s; }
        .navbar-right a:hover, .navbar-right .logout-link:hover { background: #d4af37; color: #4a0000; }
        .logout-link { border: 1px solid #d4af37; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
    </style>
</head>
<body>
    <div class="navbar">
        <h1><i class="fas fa-toolbox"></i> Sistem Peminjaman Alat</h1>
        <div class="navbar-right">
            <a href="{{ route('petugas.dashboard') }}">Dashboard</a>
            <a href="{{ route('petugas.peminjaman.index') }}">Peminjaman</a>
            <a href="{{ route('petugas.pengembalian.index') }}">Pengembalian</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline; margin:0;">
                @csrf
                <button type="submit" class="logout-link" style="background:none; border:none; color:inherit; font:inherit; cursor:pointer; padding:8px 16px; border-radius:20px; display:inline-flex; align-items:center; gap:8px;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>
    </div>
</body>
</html>
