@extends('petugas.layout')

@section('content')
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pengembalian Alat - Premium Maroon</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <style>
            :root {
                --primary-maroon: #800000;
                --dark-maroon: #4a0000;
                --accent-gold: #d4af37;
                --maroon-gradient: linear-gradient(135deg, #800000 0%, #4a0000 100%);
                --bg-soft: #fdf8f8;
                --danger-red: #e74c3c;
                --success-green: #27ae60;
            }

            * {
                margin: 0;
                /* Navbar diatur oleh layout */
            }

            /* HEADER */
            .page-header { margin-bottom: 35px; }
            .back-btn {
                color: var(--primary-maroon);
                text-decoration: none;
                font-weight: 600;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                margin-bottom: 10px;
                transition: 0.3s;
            }
            .back-btn:hover { transform: translateX(-5px); color: var(--accent-gold); }
            .page-title { font-size: 30px; color: var(--dark-maroon); font-weight: 800; }
            .page-subtitle { color: #888; font-size: 14px; }

            /* TABLE GLASS CARD */
            .table-glass-card {
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(10px);
                border-radius: 20px;
                box-shadow: 0 20px 50px rgba(0,0,0,0.05);
                overflow: hidden;
                border: 1px solid rgba(128, 0, 0, 0.1);
            }

            table { width: 100%; border-collapse: collapse; }
            th { 
                padding: 20px; 
                text-align: left; 
                font-size: 11px; 
                text-transform: uppercase; 
                color: #888; 
                letter-spacing: 1px;
                background: rgba(0,0,0,0.02);
                border-bottom: 1px solid #eee;
            }
            td { padding: 20px; border-bottom: 1px solid #f2f2f2; font-size: 14px; vertical-align: middle; }
            tr:hover { background: rgba(212, 175, 55, 0.05); }

            /* BORROWER INFO */
            .borrower-info { display: flex; align-items: center; gap: 15px; }
            .avatar {
                width: 45px;
                height: 45px;
                background: var(--maroon-gradient);
                color: var(--accent-gold);
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                border: 2px solid var(--accent-gold);
                box-shadow: 0 4px 10px rgba(128,0,0,0.1);
            }

            /* LATE BADGE */
            .late-notice {
                display: block;
                margin-top: 5px;
                color: var(--danger-red);
                font-size: 11px;
                font-weight: 700;
                background: #fff0f0;
                padding: 2px 8px;
                border-radius: 4px;
                width: fit-content;
            }

            /* STATUS TAGS */
            .badge {
                padding: 6px 14px;
                border-radius: 10px;
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
            }
            .badge-success { background: #e8f5e9; color: var(--success-green); border: 1px solid #c8e6c9; }
            .badge-danger { background: #ffebee; color: var(--danger-red); border: 1px solid #ffcdd2; }

            /* BUTTON PROCESS */
            .btn-process {
                background: var(--maroon-gradient);
                color: var(--accent-gold);
                padding: 10px 20px;
                border-radius: 12px;
                text-decoration: none;
                font-weight: 700;
                font-size: 12px;
                transition: 0.3s;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                border: 1px solid var(--accent-gold);
            }

            .btn-process:hover {
                transform: translateY(-3px);
                box-shadow: 0 5px 15px rgba(128, 0, 0, 0.3);
                filter: brightness(1.2);
            }

            /* PAGINATION */
            .pagination { display: flex; justify-content: center; padding: 30px; gap: 8px; }
            .pagination a, .pagination span {
                padding: 8px 16px; border-radius: 10px; border: 1px solid #eee;
                background: white; color: var(--dark-maroon); text-decoration: none; font-size: 13px;
            }
            .pagination .active { background: var(--maroon-gradient); color: var(--accent-gold); border-color: var(--accent-gold); }

            .alert-success {
                background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 12px;
                margin-bottom: 25px; border-left: 5px solid #2e7d32; display: flex; align-items: center; gap: 10px;
            }
        </style>
    </head>
    <body>

       
            <!-- Navbar diatur oleh layout -->

        <div class="container">
            <div class="page-header">
                <a href="{{ route('petugas.dashboard') }}" class="back-btn">
                    <i class="fas fa-chevron-left"></i> Panel Utama
                </a>
                <h1 class="page-title">Proses Pengembalian</h1>
                <p class="page-subtitle">Verifikasi kondisi alat dan perbarui ketersediaan stok inventaris.</p>
            </div>

            @if ($message = Session::get('success'))
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i> {{ $message }}
                </div>
            @endif

            <div class="table-glass-card">
                @if ($peminjaman->count() > 0)
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Peminjam</th>
                                    <th>Unit Alat</th>
                                    <th>Jadwal Pinjam</th>
                                    <th>Batas Kembali</th>
                                    <th>Status</th>
                                    <th style="text-align: center;">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($peminjaman as $index => $p)
                                    @php
                                        $hari_keterlambatan = $p->calculateKeterlambatan();
                                        $isLate = $hari_keterlambatan > 0;
                                    @endphp
                                    <tr>
                                        <td style="color: #bbb; font-weight: bold;">{{ ($peminjaman->currentPage() - 1) * $peminjaman->perPage() + $loop->iteration }}</td>
                                        <td>
                                            <div class="borrower-info">
                                                <div class="avatar">{{ strtoupper(substr($p->pengguna->nama_pengguna, 0, 1)) }}</div>
                                                <div class="borrower-text">
                                                    <strong>{{ $p->pengguna->nama_pengguna }}</strong>
                                                    <span><i class="fas fa-user-tag"></i> {{ $p->pengguna->username }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 600; color: var(--dark-maroon);">{{ $p->alat->nama_alat }}</div>
                                            <div style="font-size: 11px; color: #888;">{{ $p->alat->kategori->nama_kategori }}</div>
                                        </td>
                                        <td>
                                            <div style="font-size: 12px;"><i class="far fa-calendar-check"></i> {{ $p->tanggal_pinjam->format('d/m/Y') }}</div>
                                        </td>
                                        <td>
                                            <div style="font-size: 12px; font-weight: 600;">{{ $p->tanggal_kembali->format('d/m/Y') }}</div>
                                            @if ($isLate)
                                                <span class="late-notice"><i class="fas fa-exclamation-triangle"></i> Terlambat {{ $hari_keterlambatan }} Hari</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($isLate)
                                                <span class="badge badge-danger">Penalty</span>
                                            @else
                                                <span class="badge badge-success">On-Time</span>
                                            @endif
                                        </td>
                                        <td style="text-align: center;">
                                            <a href="{{ route('petugas.pengembalian.form', $p->id) }}" class="btn-process">
                                                <i class="fas fa-clipboard-check"></i> Proses Kembali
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
                    <div style="text-align: center; padding: 100px 20px;">
                        <i class="fas fa-boxes" style="font-size: 60px; color: #ddd; margin-bottom: 20px; display: block;"></i>
                        <p style="color: #999; font-weight: 500;">Semua alat telah dikembalikan. Tidak ada antrean pengembalian.</p>
                    </div>
                @endif
            </div>
        </div>
    </body>
    </html>
@endsection