@extends('admin.layout')

@section('title', 'Data Kategori')
@section('breadcrumb', 'Kategori Alat')

@section('content')
<div class="data-container">
    <div class="header-flex">
        <div class="text-group">
            <h1 class="page-title">Manajemen Kategori</h1>
            <p class="page-subtitle">Kelola klasifikasi alat untuk mempermudah inventarisasi.</p>
        </div>
        <a href="{{ route('admin.kategori.create') }}" class="btn-create-premium">
            <i class="fas fa-plus-circle"></i> Tambah Kategori
        </a>
    </div>

    <div class="filter-card">
        <form action="{{ route('admin.kategori.index') }}" method="GET" class="search-form">
            <div class="input-group">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Cari nama kategori..." value="{{ $search }}" autocomplete="off">
            </div>
            <button type="submit" class="btn-search">Cari Data</button>
            @if($search)
                <a href="{{ route('admin.kategori.index') }}" class="btn-reset">
                    <i class="fas fa-sync"></i> Reset
                </a>
            @endif
        </form>
    </div>

    <div class="table-glass-card">
        @if($kategori->count() > 0)
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Ref. ID</th>
                            <th>Nama Kategori</th>
                            <th>Populasi Alat</th>
                            <th>Tanggal Registrasi</th>
                            <th style="text-align: center;">Tindakan Pengelolaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kategori as $item)
                            <tr>
                                <td class="id-column">#{{ $item->id }}</td>
                                <td class="name-column">{{ $item->nama_kategori }}</td>
                                <td>
                                    <span class="count-badge">
                                        <i class="fas fa-toolbox"></i> {{ $item->alats()->count() }} Unit
                                    </span>
                                </td>
                                <td class="date-column">
                                    <i class="far fa-calendar-alt"></i> {{ $item->created_at->format('d M Y') }}
                                </td>
                                <td>
                                    <div class="action-flex">
                                        <a href="{{ route('admin.kategori.edit', $item->id) }}" class="btn-edit" title="Ubah Data">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.kategori.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini? Semua alat di dalamnya mungkin terdampak.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete" title="Hapus Permanen">
                                                <i class="fas fa-trash-alt"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrapper">
                {{ $kategori->appends(['search' => $search])->links('pagination::bootstrap-4') }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <h3>Data Tidak Ditemukan</h3>
                <p>Maaf, kategori yang Anda cari tidak tersedia dalam database kami.</p>
                <a href="{{ route('admin.kategori.index') }}" class="btn-back">Kembali ke Daftar</a>
            </div>
        @endif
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

    /* Layout Header */
    .header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .page-title { font-size: 28px; font-weight: 800; color: var(--maroon-dark); margin: 0; }
    .page-subtitle { color: #888; font-size: 14px; }

    .btn-create-premium {
        background: linear-gradient(135deg, var(--maroon-main), var(--maroon-dark));
        color: var(--gold-soft);
        padding: 12px 25px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
        border: 1px solid var(--gold);
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 15px rgba(128, 0, 0, 0.2);
    }

    .btn-create-premium:hover {
        transform: translateY(-3px);
        filter: brightness(1.2);
        box-shadow: 0 8px 20px rgba(128, 0, 0, 0.3);
    }

    /* Filter Card */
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
        transition: 0.3s;
    }

    .btn-reset {
        text-decoration: none;
        color: #999;
        font-size: 13px;
        font-weight: 600;
    }

    /* Table Styling */
    .table-glass-card {
        background: var(--white);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        overflow: hidden;
        border: 1px solid rgba(128, 0, 0, 0.08);
    }

    table { width: 100%; border-collapse: collapse; }
    th {
        background: rgba(128, 0, 0, 0.03);
        padding: 18px 20px;
        text-align: left;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #888;
        font-weight: 700;
        border-bottom: 2px solid #f1f1f1;
    }

    td { padding: 20px; border-bottom: 1px solid #f8f8f8; vertical-align: middle; font-size: 14px; }
    tr:hover { background: rgba(212, 175, 55, 0.03); }

    .id-column { font-weight: 700; color: #ccc; }
    .name-column { font-weight: 600; color: var(--maroon-dark); }

    .count-badge {
        background: #fff8e1;
        color: #b7791f;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid #fef3c7;
    }

    .date-column { color: #888; font-size: 13px; }
    .date-column i { color: var(--gold); margin-right: 5px; }

    /* Action Buttons */
    .action-flex { display: flex; gap: 10px; justify-content: center; }

    .btn-edit, .btn-delete {
        padding: 8px 15px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: 0.3s;
    }

    .btn-edit { background: #fff; border: 1.5px solid var(--maroon-main); color: var(--maroon-main); }
    .btn-edit:hover { background: var(--maroon-main); color: var(--gold-soft); }

    .btn-delete { background: #fff5f5; border: 1.5px solid #feb2b2; color: #c53030; cursor: pointer; }
    .btn-delete:hover { background: #c53030; color: white; border-color: #c53030; }

    /* Empty State */
    .empty-state { text-align: center; padding: 60px 20px; }
    .empty-state i { font-size: 60px; color: #eee; margin-bottom: 20px; }
    .empty-state h3 { color: var(--maroon-dark); margin-bottom: 10px; }
    .btn-back { display: inline-block; margin-top: 15px; color: var(--maroon-main); font-weight: 700; text-decoration: none; }

    .pagination-wrapper { padding: 25px; display: flex; justify-content: center; }
</style>
@endsection