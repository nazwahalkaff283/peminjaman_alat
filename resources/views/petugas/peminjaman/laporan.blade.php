@extends('petugas.layout')

@section('content')
    <style>
        .container { max-width: 1000px; margin: 20px auto; padding: 20px; }
        .report-header { display:flex; justify-content:space-between; align-items:center; gap:15px; }
        .report-title { font-size: 20px; color:#4a0000; font-weight:700; }
        table { width:100%; border-collapse: collapse; margin-top:15px; }
        th, td { border:1px solid #eaeaea; padding:8px 10px; font-size:13px; }
        thead th { background:#f7f7f7; color:#333; text-align:left; }
        .actions { margin-left:auto; display:flex; gap:10px; }
        .btn-print, .btn-back { background:#800000; color:white; padding:8px 12px; border-radius:8px; text-decoration:none; font-weight:600; }
        .btn-print:hover, .btn-back:hover { background:#4a0000; }

        @media print {
            .no-print { display:none !important; }
            body { background: white; }
        }
    </style>

    <div class="container">
        <div class="report-header">
            <div>
                <div class="report-title">Laporan Peminjaman</div>
                <div style="color:#666; font-size:13px; margin-top:6px;">Status: {{ $status ? ucfirst($status) : 'Semua' }}
                    @if(request()->filled('from') || request()->filled('to'))
                        | Periode: {{ request('from') ?: '-' }} s/d {{ request('to') ?: '-' }}
                    @endif
                </div>
            </div>

            <div class="actions no-print">
                <a href="#" onclick="window.print(); return false;" class="btn-print"><i class="fas fa-print"></i> Cetak</a>
                <a href="{{ url()->previous() }}" class="btn-back">Kembali</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Peminjam</th>
                    <th>Alat</th>
                    <th>Tanggal Pinjam</th>
                    <th>Estimasi Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($peminjaman as $i => $p)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $p->pengguna->nama_pengguna ?? '-' }} <br><small>ID: {{ $p->pengguna->username ?? '-' }}</small></td>
                        <td>{{ $p->alat->nama_alat ?? '-' }} <br><small>{{ $p->alat->kategori->nama_kategori ?? '' }}</small></td>
                        <td>{{ $p->tanggal_pinjam->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ $p->tanggal_kembali->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ ucfirst($p->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:#666;">Tidak ada data untuk kriteria ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:25px; font-size:12px; color:#777;">Dicetak pada: {{ now()->format('d/m/Y H:i') }}</div>
    </div>
@endsection