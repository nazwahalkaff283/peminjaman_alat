@extends('peminjam.layout')

@section('content')
<div class="dashboard-clean animate__animated animate__fadeIn">
    {{-- Header Section --}}
    <div class="welcome-section mb-5">
        <div class="text-content">
            <h1 class="main-title">Katalog <span class="maroon-text">Alat</span></h1>
            <p class="subtitle">Cari dan temukan peralatan laboratorium yang Anda butuhkan.</p>
        </div>
        
        <div class="action-content">
            <form method="GET" action="{{ route('peminjam.alat.index') }}" class="search-form-minimal">
                <div class="search-input-group">
                    <i class="fas fa-search search-icon"></i>
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Cari nama alat..." 
                        value="{{ $search }}"
                        class="search-field"
                    >
                </div>
                <button type="submit" class="btn-primary-maroon ms-2">Cari</button>
            </form>
        </div>
    </div>

    {{-- Alert Messages --}}
    @if ($errors->any() || session('success') || session('error'))
        <div class="alert-container mb-4">
            @if (session('success'))
                <div class="soft-alert alert-success">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif
            @if (session('error') || $errors->any())
                <div class="soft-alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i> 
                    {{ session('error') ?? 'Terjadi kesalahan pada input Anda.' }}
                </div>
            @endif
        </div>
    @endif

    {{-- Daftar Alat Grid --}}
    <div class="row g-4">
        @forelse ($alat as $item)
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="glass-card h-100 tool-hover-card">
                    <div class="p-4 d-flex flex-column h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="category-pill">{{ $item->kategori->nama_kategori }}</span>
                            <span class="status-indicator {{ $item->kondisi === 'baik' ? 'status-good' : 'status-warning' }}">
                                {{ ucfirst($item->kondisi) }}
                            </span>
                        </div>
                        
                        <h5 class="tool-title mb-3">{{ $item->nama_alat }}</h5>
                        
                        <div class="tool-specs mb-4">
                            <div class="spec-item">
                                <i class="fas fa-layer-group me-2 text-maroon"></i>
                                <span>Stok tersedia: <strong>{{ $item->stok }} unit</strong></span>
                            </div>
                        </div>

                        <div class="mt-auto">
                            @if ($item->stok > 0)
                                <a href="{{ route('peminjam.alat.form', $item->id) }}" class="btn-action-maroon w-100">
                                    Ajukan Pinjam
                                </a>
                            @else
                                <button class="btn-disabled w-100" disabled>Stok Habis</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="empty-state-box">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Alat tidak ditemukan</h5>
                    <p class="small text-muted">Gunakan kata kunci lain atau cek katalog kembali nanti.</p>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Footer Actions: Pagination & Back Button --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-5">
        <a href="{{ route('peminjam.dashboard') }}" class="btn-back-minimal">
            <i class="fas fa-chevron-left me-2"></i> Kembali
        </a>

        <div class="pagination-wrapper-clean">
            {{ $alat->links() }}
        </div>
    </div>
</div>

<style>
    /* Reset & Base */
    body {
        background-color: #f8fafc !important;
        color: #334155;
        font-family: 'Inter', sans-serif;
    }

    .dashboard-clean {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 25px;
    }

    /* Header & Search */
    .welcome-section { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; }
    .main-title { font-size: 28px; font-weight: 800; color: #1e293b; margin: 0; }
    .maroon-text { color: #800000; }
    .subtitle { color: #64748b; margin-top: 5px; font-size: 15px; }

    .search-form-minimal { display: flex; align-items: center; background: white; padding: 6px; border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.03); }
    .search-input-group { display: flex; align-items: center; padding-left: 12px; }
    .search-icon { color: #94a3b8; font-size: 14px; }
    .search-field { border: none; padding: 8px 12px; font-size: 14px; color: #475569; outline: none; width: 200px; }

    /* Buttons */
    .btn-primary-maroon {
        background: #800000; color: white; padding: 10px 20px; border-radius: 10px;
        text-decoration: none; font-weight: 600; border: none; font-size: 14px; transition: 0.3s;
    }
    .btn-primary-maroon:hover { background: #600000; transform: translateY(-1px); }

    .btn-action-maroon {
        display: block; text-align: center; background: white; color: #800000;
        border: 2px solid #800000; padding: 10px; border-radius: 12px;
        font-weight: 700; font-size: 13px; text-decoration: none; transition: 0.3s;
    }
    .btn-action-maroon:hover { background: #800000; color: white; }

    /* Tombol Kembali (Bawah) */
    .btn-back-minimal { 
        text-decoration: none; color: #475569; font-weight: 700; font-size: 14px; 
        transition: 0.2s; padding: 10px 20px; border-radius: 12px; 
        background: #fff; border: 1px solid #e2e8f0; display: inline-flex; align-items: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .btn-back-minimal:hover { color: #800000; border-color: #800000; background: #fff5f5; transform: translateX(-3px); }

    .btn-disabled {
        background: #f1f5f9; color: #94a3b8; border: 1px solid #e2e8f0;
        padding: 10px; border-radius: 12px; font-weight: 600; font-size: 13px; cursor: not-allowed;
    }

    /* Cards */
    .glass-card {
        background: white; border-radius: 24px; border: 1px solid #e2e8f0;
        overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    .tool-hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 20px rgba(0,0,0,0.08);
        border-color: #800000;
    }

    .tool-title { font-size: 18px; font-weight: 800; color: #1e293b; }

    /* Pills & Status */
    .category-pill {
        background: #f0f4ff; color: #4f46e5; font-size: 10px;
        font-weight: 800; text-transform: uppercase; padding: 4px 10px;
        border-radius: 8px; letter-spacing: 0.5px;
    }
    .status-indicator { font-size: 10px; font-weight: 800; text-transform: uppercase; padding: 4px 10px; border-radius: 8px; }
    .status-good { background: #f0fdf4; color: #16a34a; }
    .status-warning { background: #fffbeb; color: #d97706; }
    .text-maroon { color: #800000; }

    .tool-specs { font-size: 13px; color: #64748b; }

    /* Alerts */
    .soft-alert {
        padding: 14px 20px; border-radius: 14px; font-size: 14px; font-weight: 600; border: 1px solid;
    }
    .alert-success { background: #f0fdf4; color: #16a34a; border-color: #dcfce7; }
    .alert-danger { background: #fef2f2; color: #dc2626; border-color: #fee2e2; }

    /* Pagination Styling */
    .pagination-wrapper-clean .pagination { margin-bottom: 0; }
    .pagination .page-item .page-link { border: none; color: #475569; margin: 0 3px; border-radius: 8px; font-weight: 600; }
    .pagination .page-item.active .page-link { background-color: #800000; color: white; }
</style>
@endsection