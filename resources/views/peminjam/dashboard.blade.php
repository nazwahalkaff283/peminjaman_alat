@extends('peminjam.layout')

@section('content')
<div class="dashboard-clean">
    {{-- Header Section --}}
    <div class="welcome-section">
        <div class="text-content">
            <h1 class="main-title">Halo, <span class="maroon-text">{{ session('pengguna_nama') }}</span></h1>
            <p class="subtitle">Aktivitas peminjaman laboratorium Anda terpantau di sini.</p>
        </div>
        <div class="action-content">
            <a href="{{ route('peminjam.alat.index') }}" class="btn-primary-maroon">
                <i class="fas fa-plus-circle me-2"></i> Ajukan Peminjaman
            </a>
        </div>
    </div>

    {{-- Info Grid --}}
    <div class="stats-row">
        <div class="stat-soft-card border-warning">
            <div class="stat-icon bg-warning-light text-warning">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Menunggu</span>
                <h2 class="stat-value">{{ \App\Models\Peminjaman::where('pengguna_id', session('pengguna_id'))->where('status', 'menunggu')->count() }}</h2>
            </div>
        </div>

        <div class="stat-soft-card border-success">
            <div class="stat-icon bg-success-light text-success">
                <i class="fas fa-check-double"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Disetujui</span>
                <h2 class="stat-value">{{ \App\Models\Peminjaman::where('pengguna_id', session('pengguna_id'))->where('status', 'disetujui')->count() }}</h2>
            </div>
        </div>

        <div class="stat-soft-card border-info">
            <div class="stat-icon bg-info-light text-info">
                <i class="fas fa-undo-alt"></i>
            </div>
            <div class="stat-body">
                <span class="stat-label">Kembali</span>
                <h2 class="stat-value">{{ \App\Models\Peminjaman::where('pengguna_id', session('pengguna_id'))->where('status', 'dikembalikan')->count() }}</h2>
            </div>
        </div>
    </div>

    <div class="main-layout">
        {{-- Activity Table --}}
        <div class="activity-column">
            <div class="glass-card">
                <div class="card-header-flex">
                    <h5 class="fw-bold m-0"><i class="fas fa-list-ul me-2 text-muted"></i> Peminjaman Terbaru</h5>
                    <a href="{{ route('peminjam.peminjaman.index') }}" class="view-all">Lihat Riwayat</a>
                </div>
                
                <div class="table-container">
                    @php
                        $recent = \App\Models\Peminjaman::with('alat')
                            ->where('pengguna_id', session('pengguna_id'))
                            ->latest()->limit(5)->get();
                    @endphp
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Alat</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recent as $item)
                            <tr>
                                <td class="fw-semibold text-dark">{{ $item->alat->nama_alat }}</td>
                                <td class="text-muted small">{{ $item->tanggal_pinjam->format('d M Y') }}</td>
                                <td>
                                    <span class="pill-status status-{{ $item->status }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 text-muted">Belum ada peminjaman terbaru.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Side Menu --}}
        <div class="menu-column">
            <div class="glass-card p-4">
                <h6 class="fw-bold mb-3">Pintasan Cepat</h6>
                <div class="shortcut-list">
                    <a href="{{ route('peminjam.alat.index') }}" class="shortcut-item">
                        <div class="shortcut-icon"><i class="fas fa-search"></i></div>
                        <span>Cari Alat</span>
                    </a>
                    <a href="{{ route('peminjam.peminjaman.index') }}" class="shortcut-item">
                        <div class="shortcut-icon"><i class="fas fa-history"></i></div>
                        <span>Riwayat Saya</span>
                    </a>
                </div>

                <div class="support-box mt-4">
                    <p class="small text-muted mb-2">Butuh bantuan teknis?</p>
                    <a href="https://wa.me/your-number" class="btn-support">Hubungi Admin</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Global Background: Ultra Light Gray */
    body {
        background-color: #f8fafc !important;
        color: #334155;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    .dashboard-clean {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 25px;
    }

    /* Header */
    .welcome-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
    .main-title { font-size: 28px; font-weight: 800; color: #1e293b; margin: 0; }
    .maroon-text { color: #800000; }
    .subtitle { color: #64748b; margin-top: 5px; font-size: 15px; }

    .btn-primary-maroon {
        background: #800000; color: white; padding: 12px 24px; border-radius: 12px;
        text-decoration: none; font-weight: 600; transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(128,0,0,0.15);
    }
    .btn-primary-maroon:hover { background: #600000; transform: translateY(-2px); color: white; }

    /* Info Row */
    .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 35px; }
    .stat-soft-card {
        background: white; padding: 25px; border-radius: 20px;
        display: flex; align-items: center; gap: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        border: 1px solid #e2e8f0;
    }
    .stat-icon { width: 55px; height: 55px; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .bg-warning-light { background: #fffbeb; }
    .bg-success-light { background: #f0fdf4; }
    .bg-info-light { background: #f0f9ff; }
    
    .stat-label { font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; }
    .stat-value { font-size: 32px; font-weight: 800; margin: 0; color: #1e293b; }

    /* Layout Content */
    .main-layout { display: grid; grid-template-columns: 2fr 1fr; gap: 30px; }
    .glass-card { background: white; border-radius: 24px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    .card-header-flex { padding: 25px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
    .view-all { font-size: 13px; font-weight: 700; color: #800000; text-decoration: none; }

    /* Table */
    .table-container { padding: 10px 25px 25px; }
    .table-custom { width: 100%; border-collapse: collapse; }
    .table-custom th { text-align: left; padding: 15px 0; color: #94a3b8; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; }
    .table-custom td { padding: 18px 0; border-bottom: 1px solid #f8fafc; }

    /* Badges */
    .pill-status { padding: 6px 14px; border-radius: 50px; font-size: 11px; font-weight: 800; }
    .status-menunggu { background: #fff3cd; color: #856404; }
    .status-disetujui { background: #d1e7dd; color: #0a58ca; }
    .status-dikembalikan { background: #e2e3e5; color: #41464b; }

    /* Shortcuts */
    .shortcut-list { display: flex; flex-direction: column; gap: 12px; }
    .shortcut-item {
        display: flex; align-items: center; gap: 15px; padding: 15px;
        background: #f8fafc; border-radius: 16px; text-decoration: none;
        color: #475569; font-weight: 600; font-size: 14px; transition: 0.2s;
    }
    .shortcut-icon { width: 35px; height: 35px; background: white; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #800000; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    .shortcut-item:hover { background: #800000; color: white; }
    .shortcut-item:hover .shortcut-icon { color: #800000; }

    .btn-support {
        display: block; text-align: center; padding: 10px; background: #f1f5f9;
        border-radius: 10px; text-decoration: none; color: #475569; font-size: 13px; font-weight: 700;
    }

    @media (max-width: 992px) {
        .main-layout, .stats-row { grid-template-columns: 1fr; }
        .welcome-section { flex-direction: column; text-align: center; gap: 20px; }
    }
</style>
@endsection