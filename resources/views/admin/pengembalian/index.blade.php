@extends('admin.layout')

@section('title', 'Riwayat Pengembalian')
@section('breadcrumb', 'Pengembalian')

@section('content')
<div class="data-container">
    <div class="header-flex">
        <div class="text-group">
            <h1 class="page-title">Arsip Pengembalian</h1>
            <p class="page-subtitle">Rekam jejak kepatuhan peminjaman dan finalisasi administrasi aset.</p>
        </div>
        <div class="summary-badge-gold">
            <i class="fas fa-file-invoice-dollar"></i>
            <span>Total Transaksi Selesai: <strong>{{ $peminjaman->total() }}</strong></span>
        </div>
    </div>

    <div class="filter-card">
        <form action="{{ route('admin.pengembalian.index') }}" method="GET" class="search-form">
            <div class="input-group">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Cari nama peminjam, username atau alat..." value="{{ $search ?? '' }}" autocomplete="off">
            </div>
            <button type="submit" class="btn-search">Cari</button>
            @if(!empty($search))
                <a href="{{ route('admin.pengembalian.index') }}" class="btn-reset">
                    <i class="fas fa-sync"></i> Reset
                </a>
            @endif
        </form>
    </div>
    <div class="table-glass-card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Profil Peminjam</th>
                        <th>Aset Alat</th>
                        <th>Jadwal Sitem</th>
                        <th>Fisik Kembali</th>
                        <th>Finansial (Denda)</th>
                       
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $item)
                        <tr>
                            <td class="id-column">#{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="user-profile-flex">
                                    <div class="avatar-squircle-maroon">
                                        {{ strtoupper(substr($item->pengguna->nama ?? 'U', 0, 1)) }}
                                    </div>
                                    <div class="user-detail">
                                        <strong>{{ $item->pengguna->nama ?? 'Unknown' }}</strong>
                                        <small>@ {{ $item->pengguna->username ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="asset-info">
                                    <strong>{{ $item->alat->nama_alat ?? $item->alat->nama ?? '-' }}</strong>
                                    <span class="category-pill">{{ $item->alat->kategori->nama_kategori ?? 'Aset' }}</span>
                                </div>
                            </td>
                            <td class="date-cell">
                                <div class="date-stack">
                                    <span><i class="fas fa-calendar-check text-gold"></i> {{ date('d/m/Y', strtotime($item->tanggal_pinjam)) }}</span>
                                    <span class="due-date"><i class="fas fa-calendar-times"></i> {{ date('d/m/Y', strtotime($item->tanggal_kembali)) }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="return-status-box">
                                    <i class="fas fa-undo-alt"></i>
                                    <strong>{{ date('d M Y', strtotime($item->tanggal_dikembalikan)) }}</strong>
                                </div>
                            </td>
                            <td>
                                @if($item->denda > 0)
                                    <span class="fine-badge">
                                        Rp {{ number_format($item->denda, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="no-fine">
                                        <i class="fas fa-check-circle"></i> Bersih
                                    </span>
                                @endif
                            </td>
                            <td>
                              
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="fas fa-archive"></i>
                                <p>Belum ada rekaman data pengembalian yang tersedia.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-premium">
            {{ $peminjaman->appends(request()->query())->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

<style>
    :root {
        --maroon-dark: #4a0000;
        --maroon-main: #800000;
        --gold: #d4af37;
        --gold-soft: #f1d592;
        --white: #ffffff;
    }

    /* Page Header */
    .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .page-title { font-size: 28px; font-weight: 800; color: var(--maroon-dark); margin: 0; }
    .page-subtitle { color: #888; font-size: 14px; }

    .summary-badge-gold {
        background: var(--white); border: 2px solid var(--gold); padding: 10px 20px; border-radius: 50px;
        color: var(--maroon-main); font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 10px;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.15);
    }

    /* Filter Card (match Kategori design) */
    .filter-card {
        background: var(--white);
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.03);
        margin-bottom: 25px;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .search-form { display: flex; gap: 15px; align-items: center; }
    .input-group {
        flex: 1;
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-group i {
        position: absolute;
        left: 15px;
        color: #bbb;
    }

    .input-group input {
        width: 100%;
        padding: 12px 15px 12px 45px;
        border-radius: 10px;
        border: 2px solid #f1f1f1;
        font-size: 14px;
        transition: 0.3s;
        outline: none;
    }

    .input-group input:focus { border-color: var(--gold); background: #fffafa; }

    .btn-search {
        background: var(--maroon-main);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-reset {
        text-decoration: none;
        color: #999;
        font-size: 13px;
        font-weight: 600;
    }

    /* Table Design */
    .table-glass-card {
        background: var(--white); border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05); overflow: hidden;
        border: 1px solid rgba(128, 0, 0, 0.08);
    }
    table { width: 100%; border-collapse: collapse; }
    th {
        background: rgba(128, 0, 0, 0.03); padding: 20px; text-align: left;
        font-size: 10px; text-transform: uppercase; letter-spacing: 1.2px; color: #999;
        font-weight: 700; border-bottom: 2px solid #f1f1f1;
    }
    td { padding: 15px 20px; border-bottom: 1px solid #f8f8f8; vertical-align: middle; font-size: 14px; }
    tr:hover { background: rgba(212, 175, 55, 0.04); }

    /* Borrower Profile */
    .user-profile-flex { display: flex; align-items: center; gap: 12px; }
    .avatar-squircle-maroon {
        width: 40px; height: 40px; background: linear-gradient(135deg, var(--maroon-main), var(--maroon-dark));
        color: var(--gold); border-radius: 12px; display: flex; align-items: center; justify-content: center;
        font-weight: 800; border: 1.5px solid var(--gold);
    }
    .user-detail strong { display: block; color: var(--maroon-dark); line-height: 1.2; }
    .user-detail small { color: #aaa; font-size: 11px; }

    /* Asset Info */
    .asset-info strong { display: block; color: #444; font-weight: 700; }
    .category-pill {
        display: inline-block; padding: 2px 8px; background: #fff0f0;
        color: var(--maroon-main); border-radius: 6px; font-size: 10px; font-weight: 800;
        text-transform: uppercase; border: 1px solid #ffcccc; margin-top: 4px;
    }

    /* Date Visuals */
    .date-stack { display: flex; flex-direction: column; gap: 4px; font-size: 12px; color: #666; }
    .due-date { color: #bbb; }
    .text-gold { color: var(--gold); }
    
    .return-status-box {
        background: #f0f7ff; color: #0056b3; padding: 8px 12px; border-radius: 10px;
        display: inline-flex; align-items: center; gap: 8px; font-size: 13px; border: 1px solid #cce5ff;
    }

    /* Financial Badges */
    .fine-badge {
        background: #fff5f5; color: #c53030; padding: 6px 12px; border-radius: 8px;
        font-weight: 800; font-size: 12px; border: 1.5px solid #feb2b2;
    }
    .no-fine { color: #27ae60; font-weight: 700; font-size: 12px; display: flex; align-items: center; gap: 5px; }

    /* Actions */
    .action-flex-premium { display: flex; gap: 8px; justify-content: center; }
    .btn-action-premium {
        width: 36px; height: 36px; border-radius: 10px; border: none;
        display: flex; align-items: center; justify-content: center;
        transition: 0.3s; cursor: pointer; text-decoration: none;
    }
    .btn-action-premium.detail { background: #fff; border: 1px solid var(--maroon-main); color: var(--maroon-main); }
    .btn-action-premium.detail:hover { background: var(--maroon-main); color: var(--gold-soft); }
    .btn-action-premium.delete { background: #fff5f5; border: 1px solid #feb2b2; color: #c53030; }
    .btn-action-premium.delete:hover { background: #c53030; color: white; }

    .pagination-premium { padding: 25px; display: flex; justify-content: center; }
    .empty-state { text-align: center; padding: 80px 0 !important; color: #ccc; }
    .empty-state i { font-size: 50px; margin-bottom: 15px; opacity: 0.3; }
</style>
@endsection