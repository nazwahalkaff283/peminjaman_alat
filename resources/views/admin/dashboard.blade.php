@extends('admin.layout')

@section('title', 'Dashboard Admin')

@section('content')
<div class="dashboard-container">
    <div class="header-section">
        <div class="header-text">
            <h2><i class="fas fa-chart-line"></i> Ringkasan Eksekutif</h2>
            <p>Selamat datang, Administrator. Pantau performa dan aset sistem dalam satu kendali.</p>
        </div>
        <div class="current-date">
            <i class="far fa-calendar-alt"></i> {{ date('d F Y') }}
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-info">
                    <span class="stat-label">Total Pengguna</span>
                    <h3 class="stat-value" data-count>{{ \App\Models\Pengguna::count() }}</h3>
                </div>
                <div class="stat-icon-wrapper maroon-bg">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="stat-footer">
                <a href="{{ route('admin.pengguna.index') }}">
                    Manajemen Pengguna <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-info">
                    <span class="stat-label">Total Kategori</span>
                    <h3 class="stat-value" data-count>{{ \App\Models\Kategori::count() }}</h3>
                </div>
                <div class="stat-icon-wrapper gold-bg">
                    <i class="fas fa-tags"></i>
                </div>
            </div>
            <div class="stat-footer">
                <a href="{{ route('admin.kategori.index') }}">
                    Kelola Kategori <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-info">
                    <span class="stat-label">Total Alat</span>
                    <h3 class="stat-value" data-count>{{ \App\Models\Alat::count() }}</h3>
                </div>
                <div class="stat-icon-wrapper dark-maroon-bg">
                    <i class="fas fa-tools"></i>
                </div>
            </div>
            <div class="stat-footer">
                <a href="{{ route('admin.alat.index') }}">
                    Inventaris Alat <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </div>

        <div class="stat-card accent-border">
            <div class="stat-content">
                <div class="stat-info">
                    <span class="stat-label">Unit Tersedia</span>
                    <h3 class="stat-value" data-count>{{ \App\Models\Alat::sum('stok') }}</h3>
                </div>
                <div class="stat-icon-wrapper white-bg">
                    <i class="fas fa-box-open"></i>
                </div>
            </div>
            <div class="stat-footer no-link">
                <span><i class="fas fa-sync fa-spin"></i> Real-time Stok</span>
            </div>
        </div>

        <!-- New Statistic Cards -->
        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-info">
                    <span class="stat-label">Total Peminjaman</span>
                    <h3 class="stat-value" data-count>{{ \App\Models\Peminjaman::count() }}</h3>
                </div>
                <div class="stat-icon-wrapper gold-bg">
                    <i class="fas fa-file-invoice"></i>
                </div>
            </div>
            <div class="stat-footer">
                <a href="{{ route('admin.peminjaman.index') }}">Lihat Peminjaman <i class="fas fa-chevron-right"></i></a>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-info">
                    <span class="stat-label">Pengembalian</span>
                    <h3 class="stat-value" data-count>{{ \App\Models\Peminjaman::where('status','dikembalikan')->count() }}</h3>
                </div>
                <div class="stat-icon-wrapper maroon-bg">
                    <i class="fas fa-undo-alt"></i>
                </div>
            </div>
            <div class="stat-footer">
                <a href="{{ route('admin.pengembalian.index') }}">Manajemen Pengembalian <i class="fas fa-chevron-right"></i></a>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-content">
                <div class="stat-info">
                    <span class="stat-label">Menunggu Approval</span>
                    <h3 class="stat-value" data-count>{{ \App\Models\Peminjaman::where('status','menunggu')->count() }}</h3>
                </div>
                <div class="stat-icon-wrapper dark-maroon-bg">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
            <div class="stat-footer">
                <a href="{{ route('petugas.peminjaman.menunggu') }}">Lihat Antrian <i class="fas fa-chevron-right"></i></a>
            </div>
        </div>

        <div class="stat-card accent-border">
            <div class="stat-content">
                <div class="stat-info">
                    <span class="stat-label">Denda Terkumpul (Rp)</span>
                    <h3 class="stat-value" data-count>{{ number_format( \App\Models\Peminjaman::sum('denda') ?? 0, 0, ',', '.' ) }}</h3>
                </div>
                <div class="stat-icon-wrapper white-bg">
                    <i class="fas fa-coins"></i>
                </div>
            </div>
            <div class="stat-footer no-link">
                <span>Ringkasan keuangan</span>
            </div>
        </div>

    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

    :root {
        --primary-maroon: #800000;
        --dark-maroon: #4a0000;
        --accent-gold: #d4af37;
        --soft-maroon: #600000;
        --bg-body: #f8f4f4;
    }

    body {
        background-color: var(--bg-body);
        font-family: 'Poppins', sans-serif;
    }

    .dashboard-container {
        padding: 30px;
    }

    /* Header Styling */
    .header-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 35px;
        padding-bottom: 20px;
        border-bottom: 2px solid rgba(128, 0, 0, 0.1);
    }

    .header-text h2 {
        font-weight: 700;
        font-size: 1.8rem;
        color: var(--dark-maroon);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .header-text p {
        color: #777;
        margin-top: 5px;
        font-size: 0.95rem;
    }

    .current-date {
        background: white;
        padding: 10px 20px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--primary-maroon);
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        border: 1px solid var(--accent-gold);
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 25px;
    }

    /* Card Styling Premium */
    .stat-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid rgba(128, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        position: relative;
    }

    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(128, 0, 0, 0.12);
        border-color: var(--accent-gold);
    }

    /* Accent border for the last card */
    .accent-border {
        background: linear-gradient(135deg, var(--primary-maroon) 0%, var(--dark-maroon) 100%);
    }
    .accent-border .stat-label, .accent-border .stat-value {
        color: white !important;
    }

    .stat-content {
        padding: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-info .stat-label {
        display: block;
        color: #888;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 10px;
    }

    .stat-info .stat-value {
        font-size: 2.2rem;
        font-weight: 800;
        margin: 0;
        color: var(--dark-maroon);
    }

    /* Icon Wrappers */
    .stat-icon-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }

    .maroon-bg { background: var(--primary-maroon); color: var(--accent-gold); }
    .gold-bg { background: var(--accent-gold); color: white; }
    .dark-maroon-bg { background: var(--dark-maroon); color: var(--accent-gold); }
    .white-bg { background: rgba(255, 255, 255, 0.2); color: white; border: 1px solid rgba(255, 255, 255, 0.3); }

    /* Footer Card */
    .stat-footer {
        padding: 15px 30px;
        background-color: rgba(128, 0, 0, 0.03);
        border-top: 1px solid rgba(128, 0, 0, 0.05);
    }

    .stat-footer a {
        text-decoration: none;
        color: var(--soft-maroon);
        font-size: 0.85rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .stat-footer a:hover {
        color: var(--accent-gold);
        gap: 15px;
    }

    .accent-border .stat-footer {
        background-color: rgba(0, 0, 0, 0.1);
        border-top: none;
    }

    .stat-footer.no-link span {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.8rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .dashboard-container { padding: 15px; }
        .header-section { flex-direction: column; align-items: flex-start; gap: 15px; }
        .stat-value { font-size: 1.8rem; }
    }

    /* Small details */
    .stat-label { letter-spacing: 0.8px; }
    .stat-value[data-count]{ transition: all 0.6s ease; }
</style>

<script>
    // Simple count-up animation for numbers with attribute data-count
    document.addEventListener('DOMContentLoaded', function(){
        const els = document.querySelectorAll('[data-count]');
        els.forEach(el => {
            const text = el.textContent.replace(/[^0-9]/g,'');
            const target = parseInt(text || '0', 10);
            if (isNaN(target) || target <= 0) return;
            let start = 0;
            const duration = 900;
            const step = () => {
                start += Math.ceil((target - start) / 6);
                el.textContent = start.toLocaleString('id-ID');
                if (start < target) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        });
    });
</script>
@endsection