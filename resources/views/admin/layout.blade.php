<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Elite</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --primary-maroon: #800000;
            --dark-maroon: #4a0000;
            --accent-gold: #d4af37;
            --soft-gold: #f1d592;
            --bg-light: #fdf8f8;
            --white: #fff;
            --sidebar-width: 260px;
            --transition: all .25s ease-in-out;
        }

        body.sidebar-collapsed { --sidebar-width: 85px; }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body {
            background: var(--bg-light);
            min-height: 100vh;
            color: #333;
        }

        /* NAVBAR */
        .navbar {
            height: 75px;
            background: var(--white);
            border-bottom: 3px solid var(--accent-gold);
            position: fixed;
            inset: 0 0 auto 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .nav-left { display: flex; align-items: center; gap: 15px; }

        .toggle-btn {
            background: #f7f7f7;
            border: 1px solid #eee;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            cursor: pointer;
            color: var(--primary-maroon);
            display: grid;
            place-items: center;
            transition: var(--transition);
        }
        .toggle-btn:hover { background: var(--primary-maroon); color: white; }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--dark-maroon), var(--primary-maroon));
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            padding: 95px 0 20px;
            z-index: 900;
            transition: var(--transition);
            box-shadow: 4px 0 20px rgba(0,0,0,.15);
            display: flex;
            flex-direction: column;
        }

        .sidebar-menu { list-style: none; padding: 0 12px; flex-grow: 1; }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 18px;
            color: rgba(255,255,255,.6);
            text-decoration: none;
            border-radius: 10px; /* Radius lebih kecil agar tidak terlalu bulat */
            margin-bottom: 5px;
            transition: var(--transition);
            white-space: nowrap;
            font-size: 0.95rem;
        }

        .sidebar-menu a i { width: 22px; text-align: center; font-size: 1.1rem; }

        /* REVISI HOVER: Lembut, Kuning Transparan, Tidak merubah bentuk */
        .sidebar-menu a:not(.active):hover {
            background: rgba(212, 175, 55, 0.15); /* Kuning emas tipis */
            color: var(--white);
            padding-left: 22px; /* Geser sedikit untuk kesan dinamis */
        }

        /* Active: Tetap menonjol namun serasi */
        .sidebar-menu a.active {
            background: var(--accent-gold);
            color: var(--dark-maroon);
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        /* LOGOUT */
        .logout-box {
            padding: 20px 12px 0;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        .logout-btn {
            width: 100%;
            background: rgba(255,255,255,0.05);
            color: #ffd1d1;
            border: 1px solid rgba(255,255,255,0.1);
            padding: 12px;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: var(--transition);
        }
        .logout-btn:hover { background: #ef4444; color: white; border-color: #ef4444; }

        /* MAIN */
        .main {
            margin-left: var(--sidebar-width);
            margin-top: 75px;
            padding: 2rem;
            transition: var(--transition);
        }

        /* MOBILE */
        @media(max-width:768px){
            .sidebar { transform: translateX(-100%); }
            body.sidebar-open .sidebar { transform: translateX(0); }
            .main { margin-left: 0; padding: 1.2rem; }
        }

        body.sidebar-collapsed .sidebar-menu span { display: none; }
        body.sidebar-collapsed .sidebar-menu a { justify-content: center; padding: 12px 0; }
    </style>
</head>

<body id="body">

<nav class="navbar">
    <div class="nav-left">
        <button class="toggle-btn" onclick="toggleSidebar()">
            <i class="fa-solid fa-bars"></i>
        </button>
        <strong style="color:var(--dark-maroon); font-size: 1.1rem;">
            ADMIN<span style="color:var(--accent-gold)">PEMINJAMAN</span>
        </strong>
    </div>

    <div style="display:flex;align-items:center;gap:12px">
        <div style="text-align: right; line-height: 1.2" class="d-none d-sm-block">
            <small style="color: #999; display: block; font-size: 0.75rem;">Logged in as</small>
            <strong style="font-size: 0.9rem;">{{ session('pengguna_nama') }}</strong>
        </div>
        <div style="
            width:40px; height:40px;
            background: var(--primary-maroon);
            color: var(--accent-gold);
            border-radius: 8px;
            display: grid; place-items: center;
            font-weight: 700;
            border: 2px solid var(--accent-gold)">
            {{ strtoupper(substr(session('pengguna_nama'),0,1)) }}
        </div>
    </div>
</nav>

<aside class="sidebar">
    <nav class="sidebar-menu">
        <a href="{{ route('admin.dashboard') }}" class="{{ Route::is('admin.dashboard')?'active':'' }}">
            <i class="fa-solid fa-chart-pie"></i> <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.peminjaman.index') }}" class="{{ Route::is('admin.peminjaman.*')?'active':'' }}">
            <i class="fa-solid fa-file-invoice"></i> <span>Peminjaman</span>
        </a>
        <a href="{{ route('admin.pengembalian.index') }}" class="{{ Route::is('admin.pengembalian.*')?'active':'' }}">
            <i class="fa-solid fa-box-archive"></i> <span>Pengembalian</span>
        </a>
        <a href="{{ route('admin.pengguna.index') }}" class="{{ Route::is('admin.pengguna.*')?'active':'' }}">
            <i class="fa-solid fa-user-group"></i> <span>Data Pengguna</span>
        </a>
        <a href="{{ route('admin.kategori.index') }}" class="{{ Route::is('admin.kategori.*')?'active':'' }}">
            <i class="fa-solid fa-tags"></i> <span>Kategori Alat</span>
        </a>
        <a href="{{ route('admin.alat.index') }}" class="{{ Route::is('admin.alat.*')?'active':'' }}">
            <i class="fa-solid fa-screwdriver-wrench"></i> <span>Inventaris</span>
        </a>
        <a href="{{ route('admin.log_aktivitas.index') }}" class="{{ Route::is('admin.log_aktivitas.*')?'active':'' }}">
            <i class="fa-solid fa-clock-rotate-left"></i> <span>Log Aktivitas</span>
        </a>
    </nav>

    <div class="logout-box">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="logout-btn">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>

<main class="main">
    @if(session('success'))
        <div style="background:#e8f5e9; color:#2e7d32; padding:15px; border-radius:10px; margin-bottom:20px; border-left:5px solid #2e7d32; display:flex; align-items:center; gap:10px;">
            <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @yield('content')
</main>

<script>
function toggleSidebar(){
    const body=document.getElementById('body');
    if(window.innerWidth<=768){
        body.classList.toggle('sidebar-open');
    }else{
        body.classList.toggle('sidebar-collapsed');
        localStorage.setItem('sidebar',body.classList.contains('sidebar-collapsed'));
    }
}
window.onload=()=>{
    if(localStorage.getItem('sidebar')==='true' && window.innerWidth>768){
        document.getElementById('body').classList.add('sidebar-collapsed');
    }
}
</script>

</body>
</html>