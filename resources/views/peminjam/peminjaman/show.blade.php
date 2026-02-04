@extends('peminjam.layout')

@section('content')
<div class="container-premium">
    <div class="page-header-flex">
        <a href="{{ route('peminjam.peminjaman.index') }}" class="back-link-premium">
            <i class="fas fa-chevron-left"></i> Kembali ke Riwayat
        </a>
        <h2 class="page-title">Detail Transaksi</h2>
    </div>

    {{-- Alert Messages --}}
    @if (session('error'))
        <div class="alert-error-premium">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <div class="detail-glass-wrapper">
        {{-- Status Header Card --}}
        <div class="status-header-card {{ $peminjaman->status }}">
            <div class="status-icon-box">
                @php
                    $icon = match($peminjaman->status) {
                        'menunggu' => 'fa-hourglass-half',
                        'disetujui' => 'fa-check-double',
                        'ditolak' => 'fa-times-circle',
                        'dikembalikan' => 'fa-box-archive',
                        default => 'fa-info-circle'
                    };
                @endphp
                <i class="fas {{ $icon }}"></i>
            </div>
            <div class="status-info-text">
                <span class="status-label">Kondisi Permohonan</span>
                <h3 class="status-title">
                    {{ ucfirst(match($peminjaman->status) {
                        'menunggu' => 'Menunggu Persetujuan',
                        'disetujui' => 'Permohonan Disetujui',
                        'ditolak' => 'Permohonan Ditolak',
                        'dikembalikan' => 'Sudah Dikembalikan',
                        default => $peminjaman->status
                    }) }}
                </h3>
            </div>
        </div>

        <div class="info-grid">
            {{-- Alat Information --}}
            <div class="info-card">
                <h4 class="card-subtitle"><i class="fas fa-toolbox"></i> Inventaris Alat</h4>
                <div class="info-row">
                    <label>Nama Unit</label>
                    <span class="highlight">{{ $peminjaman->alat->nama_alat }}</span>
                </div>
                <div class="info-row">
                    <label>Kategori</label>
                    <span>{{ $peminjaman->alat->kategori->nama_kategori }}</span>
                </div>
                <div class="info-row">
                    <label>Kondisi Fisik</label>
                    <span class="badge-premium {{ $peminjaman->alat->kondisi === 'baik' ? 'success' : 'warning' }}">
                        {{ ucfirst($peminjaman->alat->kondisi) }}
                    </span>
                </div>
            </div>

            {{-- Peminjaman Details --}}
            <div class="info-card">
                <h4 class="card-subtitle"><i class="fas fa-calendar-alt"></i> Periode Pinjam</h4>
                <div class="info-row">
                    <label>Mulai Pinjam</label>
                    <span>{{ $peminjaman->tanggal_pinjam->format('d F Y') }}</span>
                </div>
                <div class="info-row">
                    <label>Batas Kembali</label>
                    <span class="text-maroon">{{ $peminjaman->tanggal_kembali->format('d F Y') }}</span>
                </div>
                <div class="info-row">
                    <label>Durasi</label>
                    <span class="durasi-pill">
                        @php $durasi = $peminjaman->tanggal_kembali->diffInDays($peminjaman->tanggal_pinjam) + 1; @endphp
                        {{ $durasi }} Hari
                    </span>
                </div>
            </div>
        </div>

        {{-- Meta Data --}}
        <div class="meta-section">
            <div class="meta-item">
                <i class="fas fa-clock"></i>
                <span>Diajukan pada {{ $peminjaman->created_at->format('d M Y, H:i') }}</span>
            </div>
            <div class="meta-item">
                <i class="fas fa-fingerprint"></i>
                <span>ID Transaksi: #{{ str_pad($peminjaman->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>

        {{-- Actions --}}
        <div class="action-footer">
            @if ($peminjaman->status === 'menunggu')
                <form action="{{ route('peminjam.peminjaman.cancel', $peminjaman->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan permohonan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-cancel-action">
                        <i class="fas fa-trash-alt"></i> Batalkan Permohonan
                    </button>
                </form>
            @endif
            <a href="{{ route('peminjam.peminjaman.index') }}" class="btn-back-action">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
</div>

<style>
    :root {
        --primary-maroon: #800000;
        --dark-maroon: #4a0000;
        --accent-gold: #d4af37;
        --bg-soft: #f8f4f4;
        --white: #ffffff;
    }

    .container-premium {
        max-width: 800px;
        margin: 30px auto;
        padding: 0 20px;
        animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

    .page-header-flex { margin-bottom: 25px; }
    .back-link-premium { text-decoration: none; color: var(--primary-maroon); font-size: 13px; font-weight: 700; display: flex; align-items: center; gap: 8px; margin-bottom: 10px; transition: 0.3s; }
    .back-link-premium:hover { color: var(--accent-gold); transform: translateX(-5px); }
    .page-title { font-size: 28px; font-weight: 800; color: var(--dark-maroon); }

    .detail-glass-wrapper {
        background: var(--white);
        border-radius: 24px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        border: 1px solid rgba(128, 0, 0, 0.08);
        overflow: hidden;
    }

    /* Status Header - DIUBAH MENJADI MAROON UNTUK DISETUJUI & DITOLAK */
    .status-header-card {
        padding: 30px;
        display: flex;
        align-items: center;
        gap: 20px;
        color: white;
    }
    
    /* Permohonan Disetujui sekarang pakai Gradasi Maroon */
    .status-header-card.disetujui { 
        background: linear-gradient(135deg, var(--primary-maroon) 0%, var(--dark-maroon) 100%); 
        border-bottom: 3px solid var(--accent-gold);
    }
    
    .status-header-card.menunggu { background: linear-gradient(135deg, #f39c12, #e67e22); }
    .status-header-card.ditolak { background: linear-gradient(135deg, #333, #000); }
    .status-header-card.dikembalikan { background: linear-gradient(135deg, #2980b9, #3498db); }

    .status-icon-box {
        width: 60px; height: 60px; background: rgba(255,255,255,0.2);
        border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 28px;
    }

    .status-label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8; font-weight: 600; }
    .status-title { font-size: 22px; font-weight: 800; margin: 0; }

    /* Info Content */
    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1px; background: #eee; }
    .info-card { background: white; padding: 30px; }
    
    .card-subtitle { font-size: 14px; color: var(--primary-maroon); margin-bottom: 20px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display: flex; align-items: center; gap: 8px; }
    
    .info-row { margin-bottom: 15px; display: flex; flex-direction: column; }
    .info-row label { font-size: 11px; color: #999; font-weight: 600; text-transform: uppercase; margin-bottom: 4px; }
    .info-row span { font-size: 15px; font-weight: 600; color: #333; }
    .highlight { color: var(--dark-maroon) !important; font-size: 17px !important; }

    .badge-premium { padding: 4px 12px; border-radius: 50px; font-size: 11px; font-weight: 700; width: fit-content; }
    .badge-premium.success { background: #e8f5e9; color: #2e7d32; }
    .badge-premium.warning { background: #fff3e0; color: #e65100; }

    .text-maroon { color: var(--primary-maroon) !important; font-weight: 700; }
    .durasi-pill { background: var(--bg-soft); color: var(--primary-maroon); padding: 4px 10px; border-radius: 8px; font-size: 12px; border: 1px solid #ffcccc; }

    /* Meta & Footer */
    .meta-section { padding: 20px 30px; background: #fafafa; border-top: 1px solid #eee; display: flex; justify-content: space-between; }
    .meta-item { display: flex; align-items: center; gap: 8px; font-size: 12px; color: #aaa; }
    .meta-item i { color: var(--accent-gold); }

    .action-footer { padding: 30px; display: flex; gap: 15px; }
    
    .btn-cancel-action, .btn-back-action {
        flex: 1; padding: 14px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s;
        display: flex; align-items: center; justify-content: center; gap: 10px; font-size: 14px; text-decoration: none; border: none;
    }

    .btn-cancel-action { background: #fff5f5; color: #e74c3c; border: 1px solid #feb2b2; }
    .btn-cancel-action:hover { background: #e74c3c; color: white; }

    .btn-back-action { 
        background: linear-gradient(135deg, var(--primary-maroon), var(--dark-maroon)); 
        color: var(--accent-gold); 
        border: 1px solid var(--accent-gold); 
    }
    .btn-back-action:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(128, 0, 0, 0.2); }

    @media (max-width: 600px) {
        .info-grid { grid-template-columns: 1fr; }
        .action-footer { flex-direction: column; }
    }
</style>
@endsection