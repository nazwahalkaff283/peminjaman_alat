@extends('admin.layout')

@section('title', 'Inventaris Alat')
@section('breadcrumb', 'Alat')

@section('content')
<div class="data-container">
    {{-- Header Section --}}
    <div class="header-flex">
        <div class="text-group">
            <h1 class="page-title">Inventaris Alat</h1>
            <p class="page-subtitle">Kelola aset fisik, pantau kondisi, dan ketersediaan stok secara akurat.</p>
        </div>
        <a href="{{ route('admin.alat.create') }}" class="btn-create-premium">
            <i class="fas fa-plus-circle"></i> Tambah Alat Baru
        </a>
    </div>

    {{-- Filter & Search Section (Wide Layout) --}}
    <div class="filter-card-wide">
        <form action="{{ route('admin.alat.index') }}" method="GET" class="filter-form-premium">
            <div class="input-group-premium search-main">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Cari nama alat atau spesifikasi..." value="{{ $search }}" autocomplete="off">
            </div>
            
            <div class="input-group-premium filter-select">
                <i class="fas fa-layer-group"></i>
                <select name="kategori">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id }}" @if($kategoriFilter == $kat->id) selected @endif>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-search-premium">
                    <i class="fas fa-filter"></i> Filter
                </button>
                @if($search || $kategoriFilter)
                    <a href="{{ route('admin.alat.index') }}" class="btn-reset-premium" title="Reset Filter">
                        <i class="fas fa-sync-alt"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Table Section --}}
    <div class="table-glass-card">
        @if($alat->count() > 0)
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th width="80">ID</th>
                            <th>Detail Alat</th>
                            <th>Kategori</th>
                            <th>Kondisi</th>
                            <th>Stok Aset</th>
                            <th>Terdaftar</th>
                            <th class="text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alat as $item)
                            <tr>
                                <td class="id-column">#{{ $item->id }}</td>
                                <td>
                                    <div class="asset-identity">
                                        <strong>{{ $item->nama_alat }}</strong>
                                        <small>Aset Manajemen Sistem</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="category-pill">{{ $item->kategori->nama_kategori }}</span>
                                </td>
                                <td>
                                    @php
                                        $kondisi = strtolower($item->kondisi);
                                        $badgeClass = match($kondisi) {
                                            'baik' => 'cond-good',
                                            'rusak' => 'cond-bad',
                                            default => 'cond-warning'
                                        };
                                    @endphp
                                    <span class="badge-status {{ $badgeClass }}">
                                        <i class="fas fa-circle"></i> {{ ucfirst($item->kondisi) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="stock-display">
                                        <strong>{{ $item->stok }}</strong> <small>Unit</small>
                                    </div>
                                </td>
                                <td class="date-column">
                                    <i class="far fa-calendar-alt text-gold"></i> {{ $item->created_at->format('d M Y') }}
                                </td>
                                <td>
                                    <div class="action-flex-premium">
                                        <a href="{{ route('admin.alat.edit', $item->id) }}" class="btn-action-premium edit" title="Ubah Data">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>
                                        <form action="{{ route('admin.alat.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus alat ini dari inventaris?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action-premium delete" title="Hapus Permanen">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination Premium --}}
            <div class="pagination-premium">
                {{ $alat->appends(['search' => $search, 'kategori' => $kategoriFilter])->links('pagination::bootstrap-4') }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-box-open"></i></div>
                <h3>Inventaris Kosong</h3>
                <p>Tidak ada data alat yang sesuai dengan kriteria pencarian Anda.</p>
                <a href="{{ route('admin.alat.index') }}" class="btn-reset-link">Tampilkan Semua Alat</a>
            </div>
        @endif
    </div>
</div>

<style>
    /* --- Page Header --- */
    .header-flex { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px; }
    .page-title { font-size: 24px; font-weight: 800; color: #4a0000; margin-bottom: 5px; }
    .page-subtitle { color: #888; font-size: 13px; }

    .btn-create-premium {
        background: linear-gradient(135deg, #800000, #4a0000);
        color: #f1d592; padding: 12px 24px; border-radius: 12px;
        text-decoration: none; font-weight: 700; font-size: 13px;
        border: 1px solid #d4af37; transition: 0.3s;
        display: flex; align-items: center; gap: 10px;
        box-shadow: 0 4px 15px rgba(128, 0, 0, 0.15);
    }
    .btn-create-premium:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(128, 0, 0, 0.25); filter: brightness(1.1); }

    /* --- Filter Card Wide --- */
    .filter-card-wide {
        background: #fff; padding: 15px; border-radius: 16px;
        margin-bottom: 25px; border: 1px solid #eee;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }
    .filter-form-premium { display: flex; gap: 15px; width: 100%; align-items: center; }
    
    .input-group-premium { position: relative; display: flex; align-items: center; }
    .search-main { flex: 2; }
    .filter-select { flex: 1; }
    
    .input-group-premium i {
        position: absolute; left: 15px; color: #800000; opacity: 0.5; font-size: 14px;
    }
    .input-group-premium input, .input-group-premium select {
        width: 100%; padding: 12px 15px 12px 42px;
        border-radius: 10px; border: 1px solid #f0f0f0;
        font-size: 13px; background: #fafafa; transition: 0.3s;
        outline: none; -webkit-appearance: none; appearance: none;
    }
    .input-group-premium input:focus, .input-group-premium select:focus {
        border-color: #d4af37; background: #fff; box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
    }

    .btn-search-premium {
        background: #800000; color: #fff; border: none; padding: 0 25px;
        border-radius: 10px; font-weight: 600; height: 45px; cursor: pointer;
        transition: 0.3s; display: flex; align-items: center; gap: 8px;
    }
    .btn-reset-premium {
        width: 45px; height: 45px; background: #f5f5f5; color: #888;
        border-radius: 10px; display: grid; place-items: center; text-decoration: none; transition: 0.3s;
    }
    .btn-reset-premium:hover { background: #eee; color: #800000; }

    /* --- Table Design --- */
    .table-glass-card { background: #fff; border-radius: 16px; border: 1px solid #eee; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
    table { width: 100%; border-collapse: collapse; }
    th { padding: 18px 20px; background: #fafafa; text-align: left; font-size: 11px; text-transform: uppercase; color: #bbb; border-bottom: 1px solid #eee; letter-spacing: 1px; }
    td { padding: 15px 20px; border-bottom: 1px solid #f9f9f9; vertical-align: middle; font-size: 14px; }
    
    .asset-identity strong { display: block; color: #333; font-size: 14px; }
    .asset-identity small { color: #aaa; font-size: 11px; }

    .category-pill {
        font-size: 10px; font-weight: 700; color: #800000;
        background: rgba(128, 0, 0, 0.05); padding: 4px 10px;
        border-radius: 6px; text-transform: uppercase;
    }

    /* Condition Badges */
    .badge-status { padding: 5px 12px; border-radius: 50px; font-size: 10px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; }
    .badge-status i { font-size: 6px; }
    .cond-good { background: #ebfbee; color: #2b8a3e; }
    .cond-bad { background: #fff5f5; color: #c92a2a; }
    .cond-warning { background: #fff9db; color: #f08c00; }

    .stock-display strong { color: #800000; font-size: 16px; }
    .stock-display small { color: #999; font-weight: 600; }

    .text-gold { color: #d4af37; }
    .date-column { color: #888; font-size: 13px; }

    /* Actions */
    .action-flex-premium { display: flex; gap: 8px; justify-content: center; }
    .btn-action-premium { width: 34px; height: 34px; border-radius: 8px; display: grid; place-items: center; transition: 0.3s; text-decoration: none; border: none; cursor: pointer; }
    .btn-action-premium.edit { background: #f8f9fa; color: #800000; border: 1px solid #eee; }
    .btn-action-premium.delete { background: #fff5f5; color: #fa5252; }
    .btn-action-premium:hover { transform: translateY(-3px); filter: brightness(0.95); box-shadow: 0 4px 8px rgba(0,0,0,0.1); }

    .pagination-premium { padding: 20px; display: flex; justify-content: center; border-top: 1px solid #f9f9f9; }
    
    /* Empty State */
    .empty-state { text-align: center; padding: 60px; color: #ccc; }
    .empty-icon { font-size: 50px; margin-bottom: 15px; opacity: 0.3; }
    .empty-state h3 { color: #4a0000; margin-bottom: 8px; }
    .btn-reset-link { color: #800000; font-weight: 700; text-decoration: none; font-size: 13px; }

    @media (max-width: 992px) {
        .filter-form-premium { flex-direction: column; align-items: stretch; }
        .header-flex { flex-direction: column; align-items: flex-start; gap: 15px; }
    }
</style>
@endsection