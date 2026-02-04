@extends('admin.layout')

@section('title', 'Data Peminjaman')
@section('breadcrumb', 'Peminjaman')

@section('content')
<div class="data-container">
    <div class="header-flex">
        <div class="text-group">
            <h1 class="page-title">Database Transaksi</h1>
            <p class="page-subtitle">Pantau dan kelola seluruh alur peminjaman alat secara komprehensif.</p>
        </div>
    </div>

    <div class="filter-card">
        <form action="{{ route('admin.peminjaman.index') }}" method="GET" class="search-form">
            <div class="input-group">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Cari nama peminjam, username atau alat..." value="{{ $search ?? '' }}" autocomplete="off">
            </div>
            <button type="submit" class="btn-search">Cari</button>
            @if(!empty($search))
                <a href="{{ route('admin.peminjaman.index') }}" class="btn-reset">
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
                        <th>Peminjam</th>
                        <th>Aset Alat</th>
                        <th>Waktu Pinjam</th>
                        <th>Estimasi Kembali</th>
                        <th>Kondisi Status</th>
                      
                </thead>
                <tbody>
                    @forelse($peminjaman as $item)
                        <tr>
                            <td class="id-column">#{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="user-profile-flex">
                                    <div class="avatar-squircle">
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
                                    <strong>{{ $item->alat->nama_alat ?? '-' }}</strong>
                                    <span class="category-tag">{{ $item->alat->kategori->nama_kategori ?? 'Umum' }}</span>
                                </div>
                            </td>
                            <td class="date-cell">
                                <i class="far fa-calendar-check text-gold"></i> 
                                {{ date('d M Y', strtotime($item->tanggal_pinjam)) }}
                            </td>
                            <td class="date-cell">
                                <i class="far fa-calendar-times text-maroon"></i> 
                                {{ date('d M Y', strtotime($item->tanggal_kembali)) }}
                            </td>
                            <td>
                                @php
                                    $status = strtolower($item->status);
                                    $badgeClass = match($status) {
                                        'menunggu' => 'status-waiting',
                                        'disetujui' => 'status-approved',
                                        'ditolak' => 'status-rejected',
                                        'dikembalikan' => 'status-returned',
                                        default => 'status-default'
                                    };
                                @endphp
                                <span class="badge-premium {{ $badgeClass }}">
                                    <i class="fas fa-circle"></i> {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>
                               
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-row">
                                <i class="fas fa-receipt"></i>
                                <p>Belum ada data peminjaman yang tercatat dalam sistem.</p>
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

    .btn-create-premium {
        background: linear-gradient(135deg, var(--maroon-main), var(--maroon-dark));
        color: var(--gold-soft); padding: 12px 25px; border-radius: 12px;
        text-decoration: none; font-weight: 700; font-size: 13px;
        border: 1px solid var(--gold); transition: 0.3s;
        display: flex; align-items: center; gap: 10px;
        box-shadow: 0 4px 15px rgba(128, 0, 0, 0.2);
    }
    .btn-create-premium:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(128, 0, 0, 0.3); filter: brightness(1.1); }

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
        font-size: 11px; text-transform: uppercase; letter-spacing: 1.2px; color: #999;
        font-weight: 700; border-bottom: 2px solid #f1f1f1;
    }
    td { padding: 18px 20px; border-bottom: 1px solid #f8f8f8; vertical-align: middle; font-size: 14px; }
    tr:hover { background: rgba(212, 175, 55, 0.04); }

    /* Borrower Profile */
    .user-profile-flex { display: flex; align-items: center; gap: 15px; }
    .avatar-squircle {
        width: 40px; height: 40px; background: var(--maroon-main); color: var(--gold);
        border-radius: 12px; display: flex; align-items: center; justify-content: center;
        font-weight: 700; border: 1.5px solid var(--gold); box-shadow: 0 4px 10px rgba(128,0,0,0.15);
    }
    .user-detail strong { display: block; color: var(--maroon-dark); line-height: 1.2; }
    .user-detail small { color: #999; font-size: 11px; }

    /* Asset Info */
    .asset-info strong { display: block; color: #444; }
    .category-tag { font-size: 10px; color: var(--maroon-main); font-weight: 700; text-transform: uppercase; }

    /* Dates */
    .date-cell { font-size: 13px; color: #666; white-space: nowrap; }
    .text-gold { color: var(--gold); margin-right: 5px; }
    .text-maroon { color: var(--maroon-main); margin-right: 5px; }

    /* Badges */
    .badge-premium {
        padding: 6px 14px; border-radius: 50px; font-size: 10px; font-weight: 800;
        text-transform: uppercase; display: inline-flex; align-items: center; gap: 6px;
    }
    .badge-premium i { font-size: 6px; }
    .status-waiting { background: #fff8e1; color: #ffa000; border: 1px solid #ffecb3; }
    .status-approved { background: #fff0f0; color: var(--maroon-main); border: 1px solid #ffcccc; }
    .status-returned { background: #f0f7ff; color: #0056b3; border: 1px solid #cce5ff; }
    .status-rejected { background: #333; color: #eee; }

    /* Actions */
    .action-flex { display: flex; gap: 8px; justify-content: center; }
    .btn-action-premium {
        width: 36px; height: 36px; border-radius: 10px; border: none;
        display: flex; align-items: center; justify-content: center;
        transition: 0.3s; cursor: pointer; text-decoration: none;
    }
    .btn-action-premium.edit { background: #fff; border: 1px solid var(--maroon-main); color: var(--maroon-main); }
    .btn-action-premium.edit:hover { background: var(--maroon-main); color: var(--gold-soft); }
    .btn-action-premium.delete { background: #fff5f5; border: 1px solid #feb2b2; color: #c53030; }
    .btn-action-premium.delete:hover { background: #c53030; color: white; }

    .pagination-premium { padding: 25px; display: flex; justify-content: center; }
    .empty-row { text-align: center; padding: 100px 0 !important; color: #bbb; }
    .empty-row i { font-size: 50px; margin-bottom: 20px; opacity: 0.3; }
</style>
@endsection