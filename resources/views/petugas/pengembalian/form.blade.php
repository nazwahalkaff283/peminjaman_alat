<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengembalian - Premium Maroon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-maroon: #800000;
            --dark-maroon: #4a0000;
            --accent-gold: #d4af37;
            --maroon-gradient: linear-gradient(135deg, #800000 0%, #4a0000 100%);
            --bg-body: #f4eeee;
            --danger-red: #e74c3c;
            --success-green: #27ae60;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            background-image: radial-gradient(at 0% 0%, rgba(128, 0, 0, 0.05) 0px, transparent 50%);
            color: #333;
            min-height: 100vh;
        }



        .logout-btn {
            background: rgba(255, 255, 255, 0.1);
            color: var(--accent-gold);
            border: 1px solid var(--accent-gold);
            padding: 8px 20px;
            border-radius: 50px;
            cursor: pointer;
            transition: 0.4s;
            font-size: 13px;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .back-btn {
            color: var(--primary-maroon);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .back-btn:hover { transform: translateX(-5px); color: var(--accent-gold); }

        .page-title { font-size: 28px; color: var(--dark-maroon); font-weight: 800; margin-bottom: 5px; }

        /* CARD STYLE */
        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
            padding: 30px;
            margin-bottom: 25px;
            border: 1px solid rgba(128, 0, 0, 0.05);
        }

        .card-title {
            font-size: 17px;
            color: var(--dark-maroon);
            margin-bottom: 25px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 2px solid var(--bg-body);
            padding-bottom: 12px;
        }

        /* INFO GRID */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .info-label { font-size: 11px; text-transform: uppercase; color: #999; font-weight: 700; letter-spacing: 1px; display: block; }
        .info-value { font-size: 15px; color: var(--dark-maroon); font-weight: 600; }

        /* PENALTY SECTION */
        .penalty-card {
            background: #fff9e6;
            border: 2px dashed #f1c40f;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .penalty-card h4 { color: #917608; margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
        .penalty-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; }
        .total-fine { font-size: 18px; font-weight: 800; color: var(--danger-red); border-top: 1px solid #f1c40f; padding-top: 10px; margin-top: 10px; }

        /* FORM ELEMENTS */
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; margin-bottom: 8px; font-weight: 700; font-size: 14px; color: var(--dark-maroon); }
        .form-label.required::after { content: " *"; color: var(--danger-red); }

        input[type="date"] {
            width: 100%; padding: 12px 15px; border-radius: 12px; border: 2px solid #eee;
            font-size: 14px; transition: 0.3s; outline: none;
        }
        input[type="date"]:focus { border-color: var(--accent-gold); box-shadow: 0 0 10px rgba(212, 175, 55, 0.2); }

        /* CUSTOM RADIO CONDITION */
        .condition-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
        .condition-item input { display: none; }
        .condition-item label {
            display: flex; flex-direction: column; align-items: center; padding: 15px;
            background: #fdfdfd; border: 2px solid #eee; border-radius: 15px;
            cursor: pointer; transition: 0.3s; text-align: center; gap: 8px;
        }
        .condition-item i { font-size: 20px; }
        .condition-item input:checked + label {
            border-color: var(--primary-maroon); background: #fff5f5; transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(128, 0, 0, 0.1);
        }
        .condition-item input:checked + label i { color: var(--primary-maroon); }

        /* BUTTONS */
        .btn-actions { display: flex; gap: 15px; margin-top: 20px; }
        .btn {
            flex: 1; padding: 15px; border-radius: 12px; border: none; font-weight: 700;
            cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 10px;
        }
        .btn-cancel { background: #eee; color: #666; text-decoration: none; }
        .btn-submit { background: var(--maroon-gradient); color: var(--accent-gold); border: 1px solid var(--accent-gold); }
        .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(128, 0, 0, 0.2); }

        .alert-ontime {
            background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 15px;
            margin-bottom: 25px; border-left: 5px solid #2e7d32; font-size: 14px;
        }
    </style>
</head>
<body>

        /* Navbar diatur oleh layout */

    <div class="container">
        <a href="{{ route('petugas.pengembalian.index') }}" class="back-btn">
            <i class="fas fa-chevron-left"></i> Kembali ke Antrean
        </a>

        <div style="margin-bottom: 30px;">
            <h1 class="page-title">Finalisasi Pengembalian</h1>
            <p style="color: #888; font-size: 14px;">Pastikan Anda telah memeriksa fisik alat sebelum melakukan submit.</p>
        </div>

        <div class="card">
            <div class="card-title"><i class="fas fa-info-circle"></i> Data Transaksi</div>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Peminjam</span>
                    <span class="info-value">{{ $peminjaman->pengguna->nama_pengguna }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Nama Unit</span>
                    <span class="info-value">{{ $peminjaman->alat->nama_alat }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tgl Pinjam</span>
                    <span class="info-value">{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Batas Kembali</span>
                    <span class="info-value" style="color: var(--primary-maroon);">{{ $peminjaman->tanggal_kembali->format('d M Y') }}</span>
                </div>
            </div>
        </div>

        @php
            $keterlambatan = $peminjaman->calculateKeterlambatan();
            $denda = $denda ?? 0;
        @endphp

        @if ($keterlambatan > 0)
            <div class="penalty-card">
                <h4><i class="fas fa-hand-holding-dollar"></i> Rincian Keterlambatan</h4>
                <div class="penalty-row">
                    <span>Durasi Terlambat</span>
                    <span style="font-weight: 700; color: var(--danger-red);">{{ $keterlambatan }} Hari</span>
                </div>
                <div class="penalty-row">
                    <span>Tarif Denda / Hari</span>
                    <span>Rp {{ number_format($tarifPerHari, 0, ',', '.') }}</span>
                </div>
                <div class="total-fine">
                    <span>Total Tagihan Denda</span>
                    <span>Rp {{ number_format($denda, 0, ',', '.') }}</span>
                </div>
            </div>
        @else
            <div class="alert-ontime">
                <i class="fas fa-check-circle"></i> <strong>Aman!</strong> Alat dikembalikan tepat waktu. Tidak ada tagihan denda.
            </div>
        @endif

        <div class="card">
            <div class="card-title"><i class="fas fa-edit"></i> Konfirmasi Alat</div>
            <form action="{{ route('petugas.pengembalian.process', $peminjaman->id) }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="tanggal_dikembalikan" class="form-label required">Tanggal Fisik Diterima</label>
                    <input type="date" id="tanggal_dikembalikan" name="tanggal_dikembalikan" 
                           value="{{ now()->format('Y-m-d') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label required">Kondisi Alat Saat Ini</label>
                    <div class="condition-grid">
                        <div class="condition-item">
                            <input type="radio" id="baik" name="kondisi_alat" value="baik" checked>
                            <label for="baik">
                                <i class="fas fa-shield-heart" style="color: var(--success-green);"></i>
                                <span>Kondisi Baik</span>
                            </label>
                        </div>
                        <div class="condition-item">
                            <input type="radio" id="rusak" name="kondisi_alat" value="rusak">
                            <label for="rusak">
                                <i class="fas fa-dumpster-fire" style="color: #f39c12;"></i>
                                <span>Rusak</span>
                            </label>
                        </div>
                        <div class="condition-item">
                            <input type="radio" id="hilang" name="kondisi_alat" value="hilang">
                            <label for="hilang">
                                <i class="fas fa-circle-question" style="color: var(--danger-red);"></i>
                                <span>Hilang</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="btn-actions">
                    <a href="{{ route('petugas.pengembalian.index') }}" class="btn btn-cancel">Batal</a>
                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-file-export"></i> Submit Pengembalian
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>