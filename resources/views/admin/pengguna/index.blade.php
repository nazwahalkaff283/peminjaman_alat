@extends('admin.layout')

@section('title', 'Manajemen Pengguna')
@section('breadcrumb', 'Pengguna')

@section('content')
<div class="data-container">
    <div class="header-flex">
        <div class="text-group">
            <h1 class="page-title">Direktori Pengguna</h1>
            <p class="page-subtitle">Kelola hak akses dan status keanggotaan seluruh entitas sistem.</p>
        </div>
        <a href="{{ route('admin.pengguna.create') }}" class="btn-create-premium">
            <i class="fas fa-user-plus"></i> Registrasi Pengguna
        </a>
    </div>

    <div class="filter-card">
        <form action="{{ route('admin.pengguna.index') }}" method="GET" class="search-form">
            <div class="input-group-premium">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Cari berdasarkan nama atau username..." value="{{ $search }}" autocomplete="off">
            </div>
            <button type="submit" class="btn-search">Filter Data</button>
            @if($search)
                <a href="{{ route('admin.pengguna.index') }}" class="btn-reset">
                    <i class="fas fa-undo"></i> Reset
                </a>
            @endif
        </form>
    </div>

    <div class="table-glass-card">
        @if($pengguna->count() > 0)
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Ref. ID</th>
                            <th>Profil Pengguna</th>
                            <th>Username</th>
                            <th>Otoritas Role</th>
                            <th>Status Akun</th>
                            <th>Terdaftar</th>
                            <th style="text-align: center;">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengguna as $item)
                            <tr>
                                <td class="id-column">#{{ $item->id }}</td>
                                <td>
                                    <div class="user-info-box">
                                        <div class="avatar-circle-sm">
                                            {{ strtoupper(substr($item->nama, 0, 1)) }}
                                        </div>
                                        <div class="user-text">
                                            <strong>{{ $item->nama }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td class="username-column">@ {{ $item->username }}</td>
                                <td>
                                    @php
                                        $roleClass = [
                                            'admin' => 'role-admin',
                                            'petugas' => 'role-petugas',
                                            'peminjam' => 'role-peminjam'
                                        ][$item->role] ?? 'role-default';
                                    @endphp
                                    <span class="badge-role {{ $roleClass }}">
                                        <i class="fas @if($item->role == 'admin') fa-shield-halved @elseif($item->role == 'petugas') fa-user-tie @else fa-user-graduate @endif"></i>
                                        {{ ucfirst($item->role) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-indicator {{ $item->status ? 'status-active' : 'status-disabled' }}">
                                        <span class="dot"></span>
                                        {{ $item->status ? 'Verified' : 'Suspended' }}
                                    </span>
                                </td>
                                <td class="date-column">{{ $item->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="action-flex">
                                        <a href="{{ route('admin.pengguna.edit', $item->id) }}" class="btn-edit-premium" title="Ubah Data">
                                            <i class="fas fa-user-pen"></i>
                                        </a>
                                        <form action="{{ route('admin.pengguna.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengguna ini? Tindakan ini bersifat permanen.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete-premium" title="Hapus Akun">
                                                <i class="fas fa-user-minus"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination-premium">
                {{ $pengguna->appends(['search' => $search])->links('pagination::bootstrap-4') }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-users-slash"></i>
                <h3>Pengguna Tidak Ditemukan</h3>
                <p>Database tidak mencatat entitas dengan identitas tersebut.</p>
                <a href="{{ route('admin.pengguna.index') }}" class="btn-back">Lihat Seluruh Database</a>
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

    /* Header Styling */
    .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .page-title { font-size: 28px; font-weight: 800; color: var(--maroon-dark); margin: 0; }
    .page-subtitle { color: #888; font-size: 14px; }

    .btn-create-premium {
        background: linear-gradient(135deg, var(--maroon-main), var(--maroon-dark));
        color: var(--gold-soft);
        padding: 12px 25px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        font-size: 13px;
        border: 1px solid var(--gold);
        transition: 0.3s;
        display: flex; align-items: center; gap: 10px;
        box-shadow: 0 4px 15px rgba(128, 0, 0, 0.2);
    }

    .btn-create-premium:hover { transform: translateY(-3px); filter: brightness(1.1); box-shadow: 0 8px 20px rgba(128, 0, 0, 0.3); }

    /* Filter Card */
    .filter-card {
        background: var(--white);
        padding: 18px; border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.02);
        margin-bottom: 25px; border: 1px solid rgba(0,0,0,0.05);
    }
    .search-form { display: flex; gap: 12px; align-items: center; }
    .input-group-premium { flex: 1; position: relative; display: flex; align-items: center; }
    .input-group-premium i { position: absolute; left: 15px; color: var(--gold); }
    .input-group-premium input {
        width: 100%; padding: 12px 15px 12px 45px;
        border-radius: 10px; border: 2px solid #f1f1f1;
        font-size: 14px; transition: 0.3s; outline: none;
    }
    .input-group-premium input:focus { border-color: var(--maroon-main); background: #fffafa; }

    .btn-search { background: var(--maroon-main); color: white; border: none; padding: 12px 20px; border-radius: 10px; font-weight: 600; cursor: pointer; }

    /* Table Styling */
    .table-glass-card { background: var(--white); border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid rgba(128, 0, 0, 0.08); }
    table { width: 100%; border-collapse: collapse; }
    th { background: rgba(128, 0, 0, 0.03); padding: 18px 20px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #888; font-weight: 700; border-bottom: 2px solid #f1f1f1; }
    td { padding: 15px 20px; border-bottom: 1px solid #f8f8f8; vertical-align: middle; }
    tr:hover { background: rgba(212, 175, 55, 0.03); }

    .id-column { font-weight: 800; color: #ccc; }
    .username-column { color: var(--gold); font-weight: 600; font-size: 13px; }

    /* User Profile Info */
    .user-info-box { display: flex; align-items: center; gap: 12px; }
    .avatar-circle-sm {
        width: 35px; height: 35px;
        background: linear-gradient(135deg, var(--maroon-main), var(--maroon-dark));
        color: var(--gold); border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; border: 1px solid var(--gold); font-size: 14px;
    }
    .user-text strong { color: var(--maroon-dark); font-size: 14px; }

    /* Badges Role */
    .badge-role { padding: 6px 12px; border-radius: 50px; font-size: 10px; font-weight: 800; text-transform: uppercase; display: inline-flex; align-items: center; gap: 6px; }
    .role-admin { background: #fff0f0; color: var(--maroon-main); border: 1px solid #ffcccc; }
    .role-petugas { background: #fff8e1; color: #b7791f; border: 1px solid #fef3c7; }
    .role-peminjam { background: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; }

    /* Status Indicator */
    .status-indicator { display: inline-flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 600; }
    .status-indicator .dot { width: 8px; height: 8px; border-radius: 50%; }
    .status-active { color: #2e7d32; }
    .status-active .dot { background: #2e7d32; box-shadow: 0 0 10px #2e7d32; }
    .status-disabled { color: #c62828; }
    .status-disabled .dot { background: #c62828; }

    /* Action Buttons */
    .action-flex { display: flex; gap: 8px; justify-content: center; }
    .btn-edit-premium, .btn-delete-premium {
        width: 35px; height: 35px; border-radius: 8px; border: none;
        display: flex; align-items: center; justify-content: center;
        transition: 0.3s; cursor: pointer; text-decoration: none;
    }
    .btn-edit-premium { background: var(--white); border: 1px solid var(--maroon-main); color: var(--maroon-main); }
    .btn-edit-premium:hover { background: var(--maroon-main); color: var(--gold-soft); }
    .btn-delete-premium { background: #fff5f5; border: 1px solid #feb2b2; color: #c53030; }
    .btn-delete-premium:hover { background: #c53030; color: white; }

    .pagination-premium { padding: 25px; display: flex; justify-content: center; }
</style>
@endsection