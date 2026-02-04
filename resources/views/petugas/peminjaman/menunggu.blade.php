@extends('petugas.layout')

@section('content')
    <style>
        :root {
            --primary-maroon: #800000;
            --dark-maroon: #4a0000;
            --accent-gold: #d4af37;
            --soft-white: #f8f9fa;
            --bg-body: #f4eeee;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            background-image: radial-gradient(#d1b2b2 0.5px, transparent 0.5px);
            background-size: 20px 20px;
            color: #333;
            min-height: 100vh;
        }

     

        .user-info {
            text-align: right;
            font-size: 13px;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid var(--accent-gold);
            padding: 8px 20px;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .logout-btn:hover {
            background: var(--accent-gold);
            color: var(--dark-maroon);
            transform: scale(1.05);
        }
       
                /* Navbar diatur oleh layout */

        .page-title {
            font-size: 28px;
            color: var(--dark-maroon);
            font-weight: 700;
        }

        /* TABLE STYLING */
        .card-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid rgba(128, 0, 0, 0.1);
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: rgba(128, 0, 0, 0.03);
            border-bottom: 2px solid #eee;
        }

        th {
            padding: 18px 20px;
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
            font-weight: 600;
        }

        td {
            padding: 20px;
            font-size: 14px;
            border-bottom: 1px solid #f2f2f2;
            vertical-align: middle;
        }

        tr:hover {
            background-color: rgba(212, 175, 55, 0.05); /* Soft Gold hover */
        }

        /* USER PROFILE CELL */
        .user-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--primary-maroon), var(--dark-maroon));
            color: var(--accent-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            border: 1px solid var(--accent-gold);
        }

        /* BADGES */
        .badge-status {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            background: #fff8e1;
            color: #ffa000;
            border: 1px solid #ffecb3;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* BUTTON PROCESS */
        .btn-process {
            background: var(--primary-maroon);
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
            border: 1px solid transparent;
        }

        .btn-process:hover {
            background: var(--dark-maroon);
            border-color: var(--accent-gold);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(128, 0, 0, 0.2);
        }

        /* PAGINATION */
        .pagination {
            display: flex;
            justify-content: center;
            padding: 25px;
            gap: 5px;
        }

        .pagination a, .pagination span {
            padding: 8px 15px;
            border-radius: 10px;
            text-decoration: none;
            color: var(--dark-maroon);
            background: white;
            border: 1px solid #eee;
            font-size: 13px;
            transition: 0.3s;
        }

        .pagination .active {
            background: var(--primary-maroon);
            color: var(--accent-gold);
            border-color: var(--accent-gold);
        }

        /* ALERTS */
        .alert {
            padding: 15px 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 5px solid;
        }

        .alert-success { background: #e8f5e9; color: #2e7d32; border-color: #2e7d32; }
    </style>
    </style>
    <div class="container">
        <div class="header-section">
          
            <h1 class="page-title">Persetujuan Antrean</h1>
            <p style="color: #666; font-size: 14px;">Review dokumen dan kelayakan peminjaman alat.</p>
            <div style="text-align: right; margin-top: 10px;">
                <a href="{{ route('petugas.peminjaman.laporan', ['status' => 'menunggu']) }}" class="btn-process" target="_blank"><i class="fas fa-print"></i> Cetak Laporan</a>
            </div>
        </div>

        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ $message }}
            </div>
        @endif

        <div class="card-container">
            @if ($peminjaman->count() > 0)
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Peminjam</th>
                                <th>Spesifikasi Alat</th>
                                <th>Jadwal</th>
                                <th>Status</th>
                                <th style="text-align: center;">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($peminjaman as $index => $p)
                                <tr>
                                    <td style="color: #999; font-weight: bold;">{{ ($peminjaman->currentPage() - 1) * $peminjaman->perPage() + $loop->iteration }}</td>
                                    <td>
                                        <div class="user-cell">
                                            <div class="avatar">{{ strtoupper(substr($p->pengguna->nama_pengguna, 0, 1)) }}</div>
                                            <div>
                                                <div style="font-weight: 600; color: var(--dark-maroon);">{{ $p->pengguna->nama_pengguna }}</div>
                                                <div style="font-size: 11px; color: #888;">ID: #{{ $p->pengguna->username }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-weight: 500;">{{ $p->alat->nama_alat }}</div>
                                        <small style="color: var(--primary-maroon); font-size: 11px;">{{ $p->alat->kategori->nama_kategori }}</small>
                                    </td>
                                    <td>
                                        <div style="font-size: 12px;">
                                            <i class="far fa-calendar-alt"></i> {{ $p->tanggal_pinjam->format('d/m/Y') }}<br>
                                            <i class="fas fa-arrow-right" style="font-size: 10px; color: #ccc;"></i> {{ $p->tanggal_kembali->format('d/m/Y') }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge-status">
                                            <i class="fas fa-clock"></i> {{ $p->status }}
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="{{ route('petugas.peminjaman.approval', $p->id) }}" class="btn-process">
                                            <i class="fas fa-user-check"></i> Review
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($peminjaman->hasPages())
                    <div class="pagination">
                        @if (!$peminjaman->onFirstPage())
                            <a href="{{ $peminjaman->previousPageUrl() }}"><i class="fas fa-angle-left"></i></a>
                        @endif

                        @foreach ($peminjaman->getUrlRange(1, $peminjaman->lastPage()) as $page => $url)
                            <a href="{{ $url }}" class="{{ $page == $peminjaman->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                        @endforeach

                        @if ($peminjaman->hasMorePages())
                            <a href="{{ $peminjaman->nextPageUrl() }}"><i class="fas fa-angle-right"></i></a>
                        @endif
                    </div>
                @endif
            @else
                <div style="text-align: center; padding: 60px 20px;">
                    <i class="fas fa-clipboard-list" style="font-size: 50px; color: #ddd; margin-bottom: 20px;"></i>
                    <p style="color: #999;">Tidak ada peminjaman yang perlu diproses saat ini.</p>
                </div>
            @endif
        </div>
    </div>
@endsection