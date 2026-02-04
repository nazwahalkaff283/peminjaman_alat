@extends('petugas.layout')

@section('content')
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Daftar Peminjaman - Sistem Peminjaman Alat</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <style>
            :root {
                --primary-maroon: #800000;
                --dark-maroon: #4a0000;
                --accent-gold: #d4af37;
                --bg-body: #f4eeee;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Poppins', 'Segoe UI', sans-serif;
            }

            body {
                background-color: var(--bg-body);
                background-image: radial-gradient(#d1b2b2 0.5px, transparent 0.5px);
                background-size: 20px 20px;

            }
            .logout-btn {
                background: rgba(255, 255, 255, 0.1);
                color: white;
                border: 1px solid var(--accent-gold);
                padding: 8px 18px;
                border-radius: 50px;
                cursor: pointer;
                font-size: 13px;
                transition: 0.3s;
            }

            .logout-btn:hover { background: var(--accent-gold); color: var(--dark-maroon); }

            .container {
                max-width: 1250px;
                margin: 30px auto;
                padding: 0 20px;
            }

            .back-btn {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                color: var(--primary-maroon);
                text-decoration: none;
                font-weight: 600;
                margin-bottom: 20px;
                font-size: 14px;
            }

            .page-title { font-size: 28px; color: var(--dark-maroon); font-weight: 700; }

            /* Filter Tabs */
            .filter-tabs { display: flex; gap: 10px; margin-bottom: 30px; flex-wrap: wrap; }
            .filter-tab {
                padding: 10px 20px;
                background: white;
                border: 1px solid #ddd;
                border-radius: 10px;
                text-decoration: none;
                color: #666;
                font-weight: 600;
                font-size: 13px;
                transition: 0.3s;
            }
            .filter-tab.active { background: var(--primary-maroon); color: var(--accent-gold); border-color: var(--primary-maroon); }

            /* Table Styling */
            .table-container {
                background: white;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
                overflow: hidden;
            }

            table { width: 100%; border-collapse: collapse; }
            thead { background: #fcfcfc; border-bottom: 2px solid #eee; }
            th { padding: 15px; text-align: left; font-size: 12px; text-transform: uppercase; color: #888; }
            td { padding: 15px; border-bottom: 1px solid #f9f9f9; font-size: 14px; }

            /* PEMINJAM COLUMN - Menampilkan Nama dengan Ikon */
            .peminjam-wrapper {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .peminjam-avatar {
                width: 40px;
                height: 40px;
                background: linear-gradient(135deg, var(--primary-maroon), var(--dark-maroon));
                color: var(--accent-gold);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                font-size: 14px;
                border: 1px solid var(--accent-gold);
            }

            .peminjam-detail strong {
                display: block;
                color: var(--dark-maroon);
                font-size: 14px;
            }

            .peminjam-detail small {
                color: #999;
                font-size: 11px;
            }

            /* Badge Status */
            .badge {
                padding: 5px 12px;
                border-radius: 50px;
                font-size: 11px;
                font-weight: 700;
                display: inline-block;
            }
            .badge-warning { background: #fff8e1; color: #ffa000; }
            .badge-success { background: #e8f5e9; color: #2e7d32; }
            .badge-danger { background: #ffebee; color: #c62828; }
            .badge-info { background: #e3f2fd; color: #1976d2; }

            .btn-view {
                background: var(--primary-maroon);
                color: white;
                padding: 8px 15px;
                border-radius: 8px;
                text-decoration: none;
                font-size: 12px;
                font-weight: 600;
                transition: 0.3s;
            }
            .btn-view:hover { background: var(--dark-maroon); transform: scale(1.05); }

            /* Pagination */
            .pagination { display: flex; justify-content: center; padding: 25px; gap: 5px; }
            .pagination a, .pagination span {
                padding: 8px 15px; border-radius: 8px; border: 1px solid #eee;
                text-decoration: none; color: var(--primary-maroon); font-size: 13px;
            }
            .pagination .active { background: var(--primary-maroon); color: white; }
        </style>
    </head>
    <body>
 

        <div class="container">
            <a href="{{ route('petugas.dashboard') }}" class="back-btn">
                <i class="fas fa-chevron-left"></i> Kembali ke Dashboard
            </a>

            <h1 class="page-title">Database Peminjaman</h1>
            <p style="color: #888; margin-bottom: 25px; font-size: 14px;">Monitor aktivitas penggunaan alat oleh pengguna secara real-time.</p>
            <div style="margin-bottom: 15px;">
                <a href="{{ route('petugas.peminjaman.laporan', ['status' => $status]) }}" class="btn-view" target="_blank"><i class="fas fa-print"></i> Cetak Laporan</a>
            </div>

            <div class="filter-tabs">
                @foreach ($validStatuses as $s)
                    <a href="{{ route('petugas.peminjaman.index', ['status' => $s]) }}" 
                       class="filter-tab {{ $status === $s ? 'active' : '' }}">
                       {{ ucfirst($s) }}
                    </a>
                @endforeach
            </div>

            @if ($peminjaman->count() > 0)
                <div class="table-container">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Informasi Peminjam</th> <th>Alat & Kategori</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Estimasi Kembali</th>
                                    <th>Status</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($peminjaman as $index => $p)
                                    <tr>
                                        <td style="color: #ccc; font-weight: bold;">{{ ($peminjaman->currentPage() - 1) * $peminjaman->perPage() + $loop->iteration }}</td>
                                        <td>
                                            <div class="peminjam-wrapper">
                                                <div class="peminjam-avatar">
                                                    {{ strtoupper(substr($p->pengguna->nama_pengguna, 0, 1)) }}
                                                </div>
                                                <div class="peminjam-detail">
                                                    <strong>{{ $p->pengguna->nama_pengguna }}</strong>
                                                    <small><i class="fas fa-id-badge"></i> {{ $p->pengguna->username }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 600;">{{ $p->alat->nama_alat }}</div>
                                            <small style="color: var(--primary-maroon);">{{ $p->alat->kategori->nama_kategori }}</small>
                                        </td>
                                        <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                                        <td>{{ $p->tanggal_kembali->format('d/m/Y') }}</td>
                                        <td>
                                            @php
                                                $badgeClass = [
                                                    'menunggu' => 'badge-warning',
                                                    'disetujui' => 'badge-success',
                                                    'ditolak' => 'badge-danger',
                                                    'dikembalikan' => 'badge-info'
                                                ][$p->status] ?? 'badge-secondary';
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">{{ ucfirst($p->status) }}</span>
                                        </td>
                                        
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($peminjaman->hasPages())
                        <div class="pagination">
                            @foreach ($peminjaman->getUrlRange(1, $peminjaman->lastPage()) as $page => $url)
                                <a href="{{ $url }}" class="{{ $page == $peminjaman->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="table-container" style="text-align: center; padding: 50px;">
                    <i class="fas fa-inbox" style="font-size: 40px; color: #ddd; margin-bottom: 15px;"></i>
                    <p style="color: #999;">Belum ada data peminjaman untuk status ini.</p>
                </div>
            @endif
        </div>
    </body>
    </html>
@endsection