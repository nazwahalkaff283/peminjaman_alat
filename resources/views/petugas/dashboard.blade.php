@extends('petugas.layout')

@section('content')
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard Petugas - Sistem Peminjaman Alat</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <style>
            :root {
                --primary-maroon: #800000;
                --dark-maroon: #4a0000;
                --accent-gold: #d4af37;
                --soft-white: #f8f9fa;
                --glass: rgba(255, 255, 255, 0.9);
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Poppins', 'Segoe UI', sans-serif;
            }

            body {
                background-color: #f4eeee;
                background-image: radial-gradient(#d1b2b2 0.5px, transparent 0.5px);
                background-size: 20px 20px; /* Pattern titik halus agar tidak polos */
                color: #333;
                min-height: 100vh;
            }

            /* Navbar Modern dengan Glass Effect */


            .user-info {
                text-align: right;
                font-size: 13px;
            }

            .logout-btn {
                background: rgba(255, 255, 255, 0.1);
                color: white;
                border: 1px solid var(--accent-gold);
                padding: 8px 20px;
                border-radius: 50px;
                cursor: pointer;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .logout-btn:hover {
                background: var(--accent-gold);
                color: var(--dark-maroon);
                transform: scale(1.05);
            }

            .container {
                max-width: 1200px;
                margin: 30px auto;
                padding: 0 20px;
            }

            /* Welcome Card Premium */
            .welcome-card {
                background: var(--glass);
                backdrop-filter: blur(10px);
                border-radius: 20px;
                padding: 40px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
                margin-bottom: 40px;
                position: relative;
                overflow: hidden;
                border: 1px solid rgba(128, 0, 0, 0.1);
            }

            .welcome-card::after {
                content: '\f0ad'; /* Icon Tools Background */
                font-family: 'Font Awesome 6 Free';
                font-weight: 900;
                position: absolute;
                right: -20px;
                bottom: -30px;
                font-size: 150px;
                color: rgba(128, 0, 0, 0.03);
                transform: rotate(-15deg);
            }

            .welcome-card h2 {
                color: var(--dark-maroon);
                font-size: 30px;
                margin-bottom: 10px;
            }

            .badge {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                background: var(--primary-maroon);
                color: var(--accent-gold);
                padding: 5px 15px;
                border-radius: 50px;
                font-size: 12px;
                font-weight: bold;
                margin: 15px 0;
                border: 1px solid var(--accent-gold);
            }

            /* Grid System */
            .dashboard-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
                gap: 25px;
            }

            .card-link {
                text-decoration: none;
                color: inherit;
            }

            .dashboard-card {
                background: white;
                border-radius: 20px;
                padding: 30px;
                text-align: center;
                transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                border: 1px solid transparent;
                position: relative;
                display: flex;
                flex-direction: column;
                align-items: center;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            }

            .dashboard-card:hover {
                transform: translateY(-12px);
                border-color: var(--accent-gold);
                box-shadow: 0 20px 40px rgba(128, 0, 0, 0.1);
            }

            .icon-box {
                width: 70px;
                height: 70px;
                background: #fff5f5;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 20px;
                font-size: 28px;
                transition: 0.3s;
            }

            .dashboard-card:hover .icon-box {
                background: var(--primary-maroon);
                color: white;
            }

            /* Variasi Warna Card */
            .pending .icon-box { color: #d4a017; }
            .approved .icon-box { color: #2d5a27; }
            .rejected .icon-box { color: #e74c3c; }
            .returned .icon-box { color: var(--primary-maroon); }

            .dashboard-card h3 {
                font-size: 16px;
                color: #666;
                font-weight: 500;
                margin-bottom: 10px;
            }

            .dashboard-card .number {
                font-size: 42px;
                font-weight: 800;
                color: var(--dark-maroon);
                margin-bottom: 5px;
            }

            .status-label {
                font-size: 12px;
                color: #999;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .navbar { padding: 15px 20px; }
                .navbar h1 span { display: none; }
            }
        </style>
    </head>
    <body>
        <!-- Navbar diatur oleh layout -->

        <div class="container">

            <div class="welcome-card">
                <span class="badge"><i class="fas fa-shield-halved"></i> Dashboard Kontrol</span>
                <h2>Sistem Inventaris Alat</h2>
                <p>Monitor semua aktivitas peminjaman dan pengembalian unit secara <strong>real-time</strong>. Pastikan setiap permintaan diverifikasi dengan teliti.</p>
             
            </div>

            <div class="dashboard-grid">
                <a href="{{ route('petugas.peminjaman.menunggu') }}" class="card-link">
                    <div class="dashboard-card pending">
                        <div class="icon-box">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <h3>Antrean Masuk</h3>
                        <div class="number">{{ $peminjamanMenunggu }}</div>
                        <div class="status-label">Menunggu Review</div>
                    </div>
                </a>

                <a href="{{ route('petugas.peminjaman.index', ['status' => 'disetujui']) }}" class="card-link">
                    <div class="dashboard-card approved">
                        <div class="icon-box">
                            <i class="fas fa-file-circle-check"></i>
                        </div>
                        <h3>Persetujuan</h3>
                        <div class="number">{{ $peminjamanDisetujui }}</div>
                        <div class="status-label">Telah Disetujui</div>
                    </div>
                </a>

                <a href="{{ route('petugas.peminjaman.index', ['status' => 'ditolak']) }}" class="card-link">
                    <div class="dashboard-card rejected">
                        <div class="icon-box">
                            <i class="fas fa-file-circle-xmark"></i>
                        </div>
                        <h3>Daftar Tolak</h3>
                        <div class="number">{{ $peminjamanDitolak }}</div>
                        <div class="status-label">Tidak Disetujui</div>
                    </div>
                </a>

                <a href="{{ route('petugas.pengembalian.index') }}" class="card-link">
                    <div class="dashboard-card returned">
                        <div class="icon-box">
                            <i class="fas fa-boxes-packing"></i>
                        </div>
                        <h3>Manajemen Stok</h3>
                        <div class="number">{{ $peminjamanDisetujui }}</div>
                        <div class="status-label">Proses Kembali</div>
                    </div>
                </a>
            </div>
        </div>

        <script>
            // Efek interaktif tambahan jika diperlukan
            document.querySelectorAll('.dashboard-card').forEach(card => {
                card.addEventListener('mouseenter', () => {
                    console.log('User sedang memantau data...');
                });
            });
        </script>
    </body>
    </html>
@endsection