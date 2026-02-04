@extends('admin.layout')

@section('title', 'Audit Log Aktivitas')
@section('breadcrumb', 'Log Aktivitas')

@section('content')
<div class="log-container">
    {{-- HEADER SECTION --}}
    <div class="header-flex">
        <div class="text-group">
            <h1 class="page-title">Monitor Aktivitas</h1>
            <p class="page-subtitle">Jejak audit seluruh tindakan Admin dan Petugas secara real-time.</p>
        </div>
        <div class="log-stats">
            <div class="summary-card-elite">
                <div class="badge-icon-elite"><i class="fas fa-fingerprint"></i></div>
                <div class="badge-content-elite">
                    <small>Total Jejak Log</small>
                    <strong>{{ number_format($logs->total(), 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER SECTION --}}
    <div class="filter-card-premium">
        <form action="{{ route('admin.log_aktivitas.index') }}" method="GET" class="filter-grid">
            <div class="input-group-premium" style="flex: 1.5;">
                <label><i class="far fa-calendar-alt"></i> Rentang Waktu</label>
                <div class="date-range-flex">
                    <input type="date" name="date_from" value="{{ $dateFrom ?? '' }}">
                    <span class="range-sep"><i class="fas fa-arrow-right"></i></span>
                    <input type="date" name="date_to" value="{{ $dateTo ?? '' }}">
                </div>
            </div>

            <div class="input-group-premium" style="flex: 1;">
                <label><i class="far fa-user"></i> Pelaksana</label>
                <input type="text" name="name" placeholder="Nama / Username..." value="{{ $name ?? '' }}">
            </div>

            <div class="input-group-premium" style="flex: 1;">
                <label><i class="fas fa-stream"></i> Deskripsi</label>
                <select name="desc">
                    <option value="">Semua Aktivitas</option>
                    @foreach(($descriptions ?? []) as $d)
                        <option value="{{ $d }}" {{ (isset($desc) && $desc == $d) ? 'selected' : '' }}>
                            {{ \Illuminate\Support\Str::limit($d, 40) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-primary-gold">
                    <i class="fas fa-filter"></i> <span>Terapkan</span>
                </button>
                @if(request()->query())
                    <div class="action-divider"></div>
                    <a href="{{ route('admin.log_aktivitas.index') }}" class="btn-reset-circle" title="Reset Filter">
                        <i class="fas fa-sync-alt"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- TABLE SECTION --}}
    <div class="table-glass-card">
        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th width="60" class="text-center">#</th>
                        <th>User Executive</th>
                        <th class="text-center">Level Akses</th>
                        <th>Deskripsi Aktivitas</th>
                        <th class="text-right">Stempel Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="text-center row-num">{{ $loop->iteration + (($logs->currentPage() - 1) * $logs->perPage()) }}</td>
                            <td>
                                <div class="user-profile">
                                    <div class="avatar-sm-premium">
                                        {{ strtoupper(substr($log->pengguna->nama ?? 'U', 0, 1)) }}
                                    </div>
                                    <div class="user-detail">
                                        <strong>{{ $log->pengguna->nama ?? 'Unknown User' }}</strong>
                                        <small>@ {{ $log->pengguna->username ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                @php
                                    $role = strtolower($log->pengguna->role ?? 'none');
                                    $roleClass = $role == 'admin' ? 'role-admin' : 'role-petugas';
                                @endphp
                                <span class="badge-premium {{ $roleClass }}">
                                    <i class="fas {{ $role == 'admin' ? 'fa-user-shield' : 'fa-user-gear' }}"></i>
                                    {{ ucfirst($role) }}
                                </span>
                            </td>
                            <td>
                                <div class="activity-text">
                                    <span class="activity-indicator"></span>
                                    <span>{{ $log->aktivitas }}</span>
                                </div>
                            </td>
                            <td class="text-right">
                                <div class="time-stamp-elite">
                                    <div class="date-text">{{ $log->waktu ? date('d M Y', strtotime($log->waktu)) : '-' }}</div>
                                    <div class="time-text">{{ $log->waktu ? date('H:i:s', strtotime($log->waktu)) : '' }}</div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="fas fa-shield-halved"></i>
                                <h4>Data Tidak Ditemukan</h4>
                                <p>Sistem belum mendeteksi aktivitas pada periode ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="pagination-premium-footer">
            <div class="pagination-info">
                Menampilkan <b>{{ $logs->firstItem() ?? 0 }}</b> - <b>{{ $logs->lastItem() ?? 0 }}</b> dari <b>{{ $logs->total() }}</b> aktivitas
            </div>
            <div class="pagination-nav">
                {{ $logs->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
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
        --gray-light: #f8f9fa;
    }

    /* Header Styling */
    .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .page-title { font-size: 26px; font-weight: 800; color: var(--maroon-dark); margin: 0; }
    .page-subtitle { color: #888; font-size: 14px; margin-top: 4px; }

    /* Summary Card */
    .summary-card-elite {
        background: linear-gradient(135deg, var(--maroon-main), var(--maroon-dark));
        color: var(--gold-soft); padding: 10px 20px; border-radius: 14px;
        display: flex; align-items: center; gap: 15px; border-bottom: 3px solid var(--gold);
        box-shadow: 0 8px 20px rgba(128, 0, 0, 0.15);
    }
    .badge-icon-elite { font-size: 20px; color: var(--gold); }
    .badge-content-elite strong { display: block; font-size: 20px; color: #fff; }
    .badge-content-elite small { font-size: 10px; text-transform: uppercase; opacity: 0.7; letter-spacing: 0.5px; }

    /* Filter Section */
    .filter-card-premium {
        background: var(--white); border-radius: 16px; padding: 22px; margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #eee;
    }
    .filter-grid { display: flex; align-items: flex-end; gap: 18px; flex-wrap: wrap; }
    
    .input-group-premium { display: flex; flex-direction: column; gap: 8px; }
    .input-group-premium label { font-size: 12px; font-weight: 700; color: #666; display: flex; align-items: center; gap: 6px; }
    .input-group-premium label i { color: var(--maroon-main); opacity: 0.7; }
    
    .date-range-flex { display: flex; align-items: center; gap: 8px; }
    .range-sep { color: #ccc; font-size: 10px; }

    .filter-grid input, .filter-grid select {
        padding: 10px 14px; border-radius: 10px; border: 1px solid #e2e8f0;
        background: #fdfdfd; font-size: 13.5px; width: 100%; transition: 0.3s;
    }
    .filter-grid input:focus, .filter-grid select:focus { border-color: var(--maroon-main); outline: none; box-shadow: 0 0 0 3px rgba(128,0,0,0.05); }

    /* Buttons Actions */
    .filter-actions { display: flex; align-items: center; gap: 12px; }
    .action-divider { width: 1px; height: 30px; background: #eee; margin: 0 4px; }

    .btn-primary-gold {
        background: var(--maroon-main); color: #fff; border: none; padding: 11px 24px;
        border-radius: 10px; font-weight: 600; font-size: 13px; cursor: pointer;
        display: flex; align-items: center; gap: 8px; transition: 0.3s;
    }
    .btn-primary-gold:hover { background: var(--maroon-dark); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(128, 0, 0, 0.2); }

    .btn-reset-circle {
        width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;
        background: #fff; color: #aaa; border: 1.5px solid #eee; border-radius: 50%;
        transition: 0.3s; text-decoration: none;
    }
    .btn-reset-circle:hover { color: var(--maroon-main); border-color: var(--maroon-main); background: #fff5f5; transform: rotate(-45deg); }

    /* Table Design */
    .table-glass-card { background: #fff; border-radius: 18px; border: 1px solid #eee; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
    .premium-table { width: 100%; border-collapse: collapse; }
    .premium-table th { 
        padding: 18px 20px; background: #fafafa; text-align: left; font-size: 11px; 
        text-transform: uppercase; color: #aaa; border-bottom: 2px solid #f0f0f0; letter-spacing: 1px; 
    }
    .premium-table td { padding: 16px 20px; border-bottom: 1px solid #f8f8f8; vertical-align: middle; }
    .premium-table tr:hover { background: #fffcf7; }

    /* User Profile */
    .user-profile { display: flex; align-items: center; gap: 12px; }
    .avatar-sm-premium {
        width: 38px; height: 38px; background: var(--maroon-main); color: var(--gold);
        border-radius: 10px; display: grid; place-items: center; font-weight: 800; border: 1.5px solid var(--gold);
    }
    .user-detail strong { display: block; color: #333; font-size: 14px; }
    .user-detail small { color: #aaa; font-size: 11px; }

    /* Badges & Activity */
    .badge-premium { padding: 5px 12px; border-radius: 6px; font-size: 10px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; text-transform: uppercase; }
    .role-admin { background: #fff0f0; color: var(--maroon-main); }
    .role-petugas { background: #e7f5ff; color: #1971c2; }

    .activity-text { display: flex; align-items: center; gap: 10px; font-size: 13.5px; color: #555; }
    .activity-indicator { width: 7px; height: 7px; background: var(--gold); border-radius: 50%; flex-shrink: 0; }

    /* Time Stamp */
    .time-stamp-elite { text-align: right; }
    .date-text { font-size: 13px; font-weight: 600; color: #444; }
    .time-text { font-size: 11px; color: #aaa; }

    /* Pagination */
    .pagination-premium-footer {
        padding: 20px 25px; background: #fafafa; border-top: 1px solid #eee;
        display: flex; justify-content: space-between; align-items: center;
    }
    .pagination-info { font-size: 13px; color: #999; }
    .pagination-nav .pagination { margin: 0; display: flex; gap: 5px; list-style: none; }
    .pagination-nav .page-link {
        border: 1px solid #eee !important; border-radius: 8px !important; padding: 6px 12px;
        color: #666; font-size: 13px; font-weight: 600; text-decoration: none;
    }
    .pagination-nav .page-item.active .page-link {
        background: var(--maroon-main) !important; color: var(--gold) !important; border-color: var(--maroon-main) !important;
    }

    /* Empty State */
    .empty-state { text-align: center; padding: 60px 0; color: #ccc; }
    .empty-state i { font-size: 40px; margin-bottom: 15px; opacity: 0.3; }
    .empty-state h4 { color: #888; margin: 0; }

    /* Helper Classes */
    .text-center { text-align: center; }
    .text-right { text-align: right; }

    @media (max-width: 992px) {
        .filter-grid { flex-direction: column; align-items: stretch; }
        .header-flex { flex-direction: column; align-items: flex-start; gap: 15px; }
    }
</style>
@endsection