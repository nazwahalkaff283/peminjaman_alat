@extends('peminjam.layout')

@section('content')
<div class="dashboard-clean animate__animated animate__fadeIn">
    {{-- Header Section --}}
    <div class="welcome-section mb-5">
        <div class="text-content">
            <h1 class="main-title">Form <span class="maroon-text">Peminjaman</span></h1>
            <p class="subtitle">Silakan tentukan jadwal peminjaman alat laboratorium Anda.</p>
        </div>
        <div class="action-content">
            <a href="{{ route('peminjam.alat.index') }}" class="btn-back-minimal">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Katalog
            </a>
        </div>
    </div>

    {{-- Alert Messages --}}
    @if ($errors->any())
        <div class="soft-alert-container mb-4">
            <div class="soft-alert alert-danger shadow-sm">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong class="text-uppercase small ls-1">Terjadi kesalahan input:</strong>
                </div>
                <ul class="mb-0 small ps-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="main-layout">
        {{-- Detail Alat (Sisi Kiri) --}}
        <div class="menu-column">
            <div class="glass-card info-card h-100 shadow-sm">
                <div class="card-accent-top"></div>
                <div class="p-4">
                    <h6 class="fw-bold mb-4 maroon-text text-uppercase small ls-2">Spesifikasi Alat</h6>
                    <div class="tool-preview text-center mb-4">
                        <div class="avatar-circle-maroon">
                            <i class="fas fa-microscope"></i>
                        </div>
                        <h5 class="fw-bold mt-3 mb-1 text-dark">{{ $alat->nama_alat }}</h5>
                        <span class="category-badge">{{ $alat->kategori->nama_kategori }}</span>
                    </div>

                    <div class="info-details-list">
                        <div class="detail-item">
                            <span class="label">Kondisi Fisik</span>
                            <span class="badge-status {{ $alat->kondisi === 'baik' ? 'bg-soft-success' : 'bg-soft-warning' }}">
                                {{ ucfirst($alat->kondisi) }}
                            </span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Ketersediaan</span>
                            <span class="fw-bold text-dark">{{ $alat->stok }} <small class="text-muted">Unit</small></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Peminjaman (Sisi Kanan) --}}
        <div class="activity-column">
            <div class="glass-card form-card p-5 shadow-sm">
                <form action="{{ route('peminjam.alat.store', $alat->id) }}" method="POST" id="peminjamanForm">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label-maroon">Tanggal Mulai Pinjam</label>
                            <div class="input-group-custom">
                                <i class="far fa-calendar-plus icon-maroon"></i>
                                <input 
                                    type="date" 
                                    id="tanggal_pinjam" 
                                    name="tanggal_pinjam"
                                    value="{{ old('tanggal_pinjam') }}"
                                    min="{{ now()->format('Y-m-d') }}"
                                    class="input-maroon @error('tanggal_pinjam') is-invalid @enderror"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-maroon">Tanggal Pengembalian</label>
                            <div class="input-group-custom">
                                <i class="far fa-calendar-check icon-maroon"></i>
                                <input 
                                    type="date" 
                                    id="tanggal_kembali" 
                                    name="tanggal_kembali"
                                    value="{{ old('tanggal_kembali') }}"
                                    class="input-maroon @error('tanggal_kembali') is-invalid @enderror"
                                    required
                                >
                            </div>
                        </div>
                    </div>

                    {{-- Banner Durasi Otomatis --}}
                    <div id="duration-banner" class="duration-highlight-box mt-4 d-none">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <div class="icon-pulse">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                                <div class="ms-3">
                                    <p class="m-0 text-white-50 small text-uppercase fw-bold ls-1">Estimasi Durasi</p>
                                    <h4 class="m-0 fw-800 text-white" id="duration-text">0 Hari</h4>
                                </div>
                            </div>
                            <i class="fas fa-info-circle text-white-50"></i>
                        </div>
                    </div>

                    <div class="form-footer-action mt-5">
                        <button type="submit" class="btn-maroon-submit w-100">
                            Konfirmasi & Ajukan Peminjaman
                        </button>
                        <div class="text-center mt-3">
                            <p class="text-muted small">
                                <i class="fas fa-shield-alt me-1"></i> Data Anda akan diverifikasi oleh petugas laboratorium.
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Global Background & Variables */
    body { background-color: #f4f7fa !important; color: #444; font-family: 'Inter', system-ui, sans-serif; }
    :root { --maroon: #800000; --maroon-light: #a52a2a; --abu-muda: #f8fafc; }
    
    .dashboard-clean { max-width: 1100px; margin: 50px auto; padding: 0 20px; }
    .ls-1 { letter-spacing: 1px; }
    .ls-2 { letter-spacing: 2px; }
    .fw-800 { font-weight: 800; }

    /* Header Styling */
    .welcome-section { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e2e8f0; padding-bottom: 20px; }
    .main-title { font-size: 32px; font-weight: 800; color: #1e293b; margin: 0; letter-spacing: -1px; }
    .maroon-text { color: var(--maroon); }
    .subtitle { color: #64748b; font-size: 15px; margin: 5px 0 0; }
    .btn-back-minimal { text-decoration: none; color: #64748b; font-weight: 600; font-size: 14px; transition: 0.3s; padding: 8px 16px; border-radius: 8px; background: #fff; border: 1px solid #e2e8f0; }
    .btn-back-minimal:hover { color: var(--maroon); border-color: var(--maroon); transform: translateX(-5px); }

    /* Layout Split */
    .main-layout { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; align-items: start; }
    .glass-card { background: #ffffff; border-radius: 24px; border: 1px solid rgba(255,255,255,0.8); position: relative; overflow: hidden; }
    .card-accent-top { height: 6px; background: linear-gradient(90deg, var(--maroon), #333); width: 100%; }

    /* Tool Detail Info */
    .avatar-circle-maroon { width: 80px; height: 80px; background: #fff5f5; border: 2px solid var(--maroon); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; font-size: 32px; color: var(--maroon); box-shadow: 0 10px 20px rgba(128,0,0,0.1); }
    .category-badge { background: #f1f5f9; color: #475569; font-size: 11px; font-weight: 700; padding: 5px 12px; border-radius: 20px; text-transform: uppercase; }
    .info-details-list { margin-top: 30px; }
    .detail-item { display: flex; justify-content: space-between; align-items: center; padding: 15px 0; border-bottom: 1px dashed #e2e8f0; }
    .detail-item:last-child { border-bottom: none; }
    .detail-item .label { color: #94a3b8; font-size: 13px; font-weight: 500; }

    /* Form Design */
    .form-label-maroon { display: block; font-size: 12px; font-weight: 800; color: #1e293b; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }
    .input-group-custom { position: relative; }
    .icon-maroon { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: var(--maroon); font-size: 16px; pointer-events: none; }
    .input-maroon { width: 100%; padding: 14px 20px 14px 50px; background: var(--abu-muda); border: 2px solid #e2e8f0; border-radius: 15px; font-size: 15px; font-weight: 500; transition: 0.3s; }
    .input-maroon:focus { outline: none; border-color: var(--maroon); background: #fff; box-shadow: 0 0 0 5px rgba(128,0,0,0.05); }

    /* Duration Box */
    .duration-highlight-box { background: linear-gradient(135deg, var(--maroon) 0%, #4a0000 100%); padding: 25px; border-radius: 20px; box-shadow: 0 15px 30px rgba(128,0,0,0.2); }
    .icon-pulse { width: 45px; height: 45px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px; }

    /* Action Button */
    .btn-maroon-submit { background: var(--maroon); color: #fff; border: none; padding: 18px; border-radius: 18px; font-weight: 700; font-size: 16px; transition: 0.4s; box-shadow: 0 10px 25px rgba(128,0,0,0.2); }
    .btn-maroon-submit:hover { background: #600000; transform: translateY(-3px); box-shadow: 0 15px 35px rgba(128,0,0,0.3); }

    /* Status Badges */
    .badge-status { font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; }
    .bg-soft-success { background: #dcfce7; color: #15803d; }
    .bg-soft-warning { background: #fef9c3; color: #a16207; }

    /* Alert Styling */
    .soft-alert { padding: 18px; border-radius: 15px; border: none; }
    .alert-danger { background: #fff1f2; color: #be123c; border-left: 5px solid #be123c; }

    @media (max-width: 991px) { .main-layout { grid-template-columns: 1fr; } }
</style>

<script>
    // FUNGSI ASLI TETAP DIPERTAHANKAN SESUAI PERMINTAAN
    document.addEventListener('DOMContentLoaded', function() {
        const tanggalPinjam = document.getElementById('tanggal_pinjam');
        const tanggalKembali = document.getElementById('tanggal_kembali');
        const durationText = document.getElementById('duration-text');
        const durationBanner = document.getElementById('duration-banner');

        function updateDuration() {
            if (tanggalPinjam.value && tanggalKembali.value) {
                const pinjam = new Date(tanggalPinjam.value);
                const kembali = new Date(tanggalKembali.value);
                
                // Set ke tengah malam untuk akurasi hari
                pinjam.setHours(0,0,0,0);
                kembali.setHours(0,0,0,0);

                if (kembali >= pinjam) {
                    const diffTime = Math.abs(kembali - pinjam);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    
                    durationBanner.classList.remove('d-none');
                    // Tambahkan transisi halus jika menggunakan pustaka animasi, atau biarkan standar
                    durationText.textContent = `${diffDays} Hari`;
                } else {
                    durationBanner.classList.add('d-none');
                }
            }
        }

        tanggalPinjam.addEventListener('change', updateDuration);
        tanggalKembali.addEventListener('change', updateDuration);
    });
</script>
@endsection