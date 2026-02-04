@extends('peminjam.layout')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="dashboard-clean animate__animated animate__fadeIn">
    {{-- Header Section --}}
    <div class="welcome-section mb-4">
        <div class="text-content">
            <h1 class="main-title">Riwayat <span class="maroon-text">Peminjaman</span></h1>
            <p class="subtitle">Pantau status dan kelola seluruh permohonan peminjaman Anda.</p>
        </div>
        
        <div class="action-content">
            <div class="filter-box-clean">
                <form method="GET" action="{{ route('peminjam.peminjaman.index') }}" class="d-flex align-items-center">
                    <label class="me-2 small fw-bold text-muted text-uppercase ls-1">Filter:</label>
                    <select name="status" class="form-select-minimal" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $key => $value)
                            <option value="{{ $key }}" @if($status === $key) selected @endif>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
    </div>

    {{-- Data Table --}}
    <div class="glass-card shadow-sm mb-4">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th class="text-center" width="60">No.</th>
                        <th>Informasi Alat</th>
                        <th>Kategori</th>
                        <th>Periode Pinjam</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peminjaman as $index => $item)
                        <tr>
                            <td class="text-center text-muted fw-bold">
                                {{ ($peminjaman->currentPage() - 1) * $peminjaman->perPage() + $loop->iteration }}
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $item->alat->nama_alat }}</div>
                                <small class="text-muted text-uppercase" style="font-size: 10px;">ID: #INV-{{ $item->id }}</small>
                                @if($item->status === 'ditolak' && !empty($item->catatan))
                                    <div class="mt-2" style="color: #dc3545; font-size: 12px;">
                                        <i class="fas fa-circle-info"></i> <b>Ditolak:</b> {{ $item->catatan }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="category-pill">{{ $item->alat->kategori->nama_kategori }}</span>
                            </td>
                            <td>
                                <div class="small fw-semibold text-dark mb-1">
                                    <i class="far fa-calendar-alt text-maroon me-2"></i>{{ $item->tanggal_pinjam->format('d M Y') }}
                                </div>
                                <div class="small text-muted">
                                    <i class="fas fa-undo-alt me-2" style="font-size: 11px;"></i>{{ $item->tanggal_kembali->format('d M Y') }}
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge-status status-{{ $item->status }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    <a href="{{ route('peminjam.peminjaman.show', $item->id) }}" class="btn-icon-action btn-view" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if ($item->status === 'menunggu')
                                        <form action="{{ route('peminjam.peminjaman.cancel', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan peminjaman ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon-action btn-cancel" title="Batalkan">
                                                <i class="fas fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fas fa-inbox fa-3x text-light mb-3"></i>
                                    <p class="text-muted small">Belum ada riwayat peminjaman.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Footer Actions: Pagination & Back Button --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <a href="{{ route('peminjam.dashboard') }}" class="btn-back-minimal">
            <i class="fas fa-chevron-left me-2"></i> Kembali
        </a>

        <div class="pagination-wrapper-clean">
            {{ $peminjaman->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<style>
    /* Global Background */
    body { background-color: #f8fafc !important; font-family: 'Inter', sans-serif; color: #334155; }
    .dashboard-clean { max-width: 1100px; margin: 40px auto; padding: 0 25px; }
    .maroon-text { color: #800000; }
    .text-maroon { color: #800000; }

    /* Header & Filter */
    .welcome-section { display: flex; justify-content: space-between; align-items: center; }
    .main-title { font-size: 26px; font-weight: 800; color: #1e293b; margin: 0; }
    .subtitle { color: #64748b; font-size: 14px; }
    .form-select-minimal { padding: 8px 15px; border-radius: 10px; border: 1px solid #e2e8f0; font-size: 13px; font-weight: 600; color: #475569; outline: none; }

    /* Table Design */
    .glass-card { background: white; border-radius: 18px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }
    .table-custom { width: 100%; border-collapse: collapse; }
    .table-custom th { background: #fcfcfd; padding: 18px 20px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; font-weight: 700; border-bottom: 1px solid #e2e8f0; }
    .table-custom td { padding: 16px 20px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }

    /* Status Badges */
    .badge-status { font-size: 10px; font-weight: 800; padding: 5px 12px; border-radius: 8px; text-transform: uppercase; display: inline-block; }
    .status-menunggu { background: #fffbeb; color: #d97706; }
    .status-disetujui { background: #f0fdf4; color: #16a34a; }
    .status-ditolak { background: #fef2f2; color: #dc2626; }
    .status-dikembalikan { background: #f0f9ff; color: #0284c7; }

    /* Action Buttons */
    .btn-icon-action { width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; border: 1px solid #e2e8f0; transition: all 0.2s; text-decoration: none; cursor: pointer; }
    .btn-view { color: #64748b; background: white; }
    .btn-view:hover { border-color: #800000; color: #800000; background: #fff5f5; }
    .btn-cancel { color: #dc2626; background: #fff1f2; border-color: #fee2e2; }
    .btn-cancel:hover { background: #dc2626; color: white; border-color: #dc2626; }

    /* Tombol Kembali (Di Bawah) */
    .btn-back-minimal { 
        text-decoration: none; color: #475569; font-weight: 700; font-size: 14px; 
        transition: 0.2s; padding: 10px 20px; border-radius: 12px; 
        background: #fff; border: 1px solid #e2e8f0; display: inline-flex; align-items: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .btn-back-minimal:hover { color: #800000; border-color: #800000; background: #fff5f5; transform: translateX(-3px); }

    .category-pill { background: #f1f5f9; color: #64748b; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px; }

    /* Pagination */
    .pagination-wrapper-clean .pagination { margin-bottom: 0; }
    .pagination-wrapper-clean .page-link { border: none; color: #64748b; font-weight: 600; border-radius: 10px; margin: 0 2px; }
    .pagination-wrapper-clean .page-item.active .page-link { background: #800000; color: white; }
</style>
@endsection