@extends('petugas.layout')

@section('content')
    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .user-info {
            font-size: 14px;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid white;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 8px 15px;
            background: #666;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            transition: background 0.3s;
        }

        .back-btn:hover {
            background: #555;
        }

        .page-title {
            font-size: 28px;
            color: #333;
            margin-bottom: 10px;
        }

        .page-subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }

        .card-title {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
            font-weight: 600;
            border-bottom: 2px solid #f093fb;
            padding-bottom: 10px;
        }

        .info-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 15px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            color: #666;
            font-size: 13px;
            margin-bottom: 5px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .info-value {
            color: #333;
            font-size: 16px;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            display: none;
        }

        .alert.show {
            display: block;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .close-alert {
            float: right;
            cursor: pointer;
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }

        .form-label.required::after {
            content: " *";
            color: #dc3545;
        }

        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 14px;
            resize: vertical;
            min-height: 100px;
        }

        textarea:focus {
            outline: none;
            border-color: #f093fb;
            box-shadow: 0 0 5px rgba(240, 147, 251, 0.3);
        }

        .error-message {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }

        .error-message.show {
            display: block;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-success {
            background: #28a745;
            color: white;
            flex: 1;
        }

        .btn-success:hover {
            background: #218838;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
            flex: 1;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
            flex: 1;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .stok-info {
            display: inline-block;
            background: #e7f3ff;
            color: #004085;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 14px;
            margin-left: 10px;
        }

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal {
            background: white;
            border-radius: 10px;
            padding: 30px;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.3);
        }

        .modal-title {
            font-size: 20px;
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .modal-text {
            color: #666;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
        }

        .modal-actions button {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }

        .modal-btn-cancel {
            background: #6c757d;
            color: white;
        }

        .modal-btn-confirm {
            background: #dc3545;
            color: white;
        }

    </style>

    <div class="container">
        <a href="{{ route('petugas.peminjaman.menunggu') }}" class="back-btn">← Kembali</a>

        <h1 class="page-title">Persetujuan Peminjaman</h1>
        <p class="page-subtitle">Setujui atau tolak permintaan peminjaman alat</p>

        @if ($errors->any())
            <div class="alert alert-error show">
                <span class="close-alert" onclick="this.parentElement.style.display='none';">&times;</span>
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Informasi Peminjaman -->
        <div class="card">
            <div class="card-title">📋 Informasi Peminjaman</div>

            <div class="info-row">
                <div class="info-item">
                    <span class="info-label">Nama Peminjam</span>
                    <span class="info-value">{{ $peminjaman->pengguna->nama_pengguna }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Username (Akun)</span>
                    <span class="info-value">{{ $peminjaman->pengguna->username }}</span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-item">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ $peminjaman->pengguna->email }}</span>
                </div>
                <div class="info-item">
                </div>
            </div>

            <div class="info-row">
                <div class="info-item">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ $peminjaman->pengguna->email }}</span>
                </div>

            <div class="info-row">
                <div class="info-item">
                    <span class="info-label">Nama Alat</span>
                    <span class="info-value">{{ $peminjaman->alat->nama_alat }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Kategori</span>
                    <span class="info-value">{{ $peminjaman->alat->kategori->nama_kategori }}</span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-item">
                    <span class="info-label">Stok Tersedia</span>
                    <span class="info-value">
                        {{ $peminjaman->alat->stok }} unit
                        @if ($peminjaman->alat->stok < 1)
                            <span class="stok-info">❌ Stok Habis</span>
                        @else
                            <span class="stok-info">✓ Stok Cukup</span>
                        @endif
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Kondisi Alat</span>
                    <span class="info-value">{{ ucfirst($peminjaman->alat->kondisi) }}</span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-item">
                    <span class="info-label">Tanggal Peminjaman</span>
                    <span class="info-value">{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tanggal Pengembalian</span>
                    <span class="info-value">{{ $peminjaman->tanggal_kembali->format('d/m/Y') }}</span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-item">
                    <span class="info-label">Durasi Peminjaman</span>
                    <span class="info-value">
                        {{ $peminjaman->tanggal_pinjam->diffInDays($peminjaman->tanggal_kembali) + 1 }} hari
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status</span>
                    <span class="info-value">
                        <span style="display: inline-block; background: #ffc107; color: #000; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                            {{ ucfirst($peminjaman->status) }}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        @if ($peminjaman->alat->stok < 1)
            <div class="alert-warning">
                ⚠️ <strong>Perhatian:</strong> Stok alat ini sudah habis. Anda tidak dapat menyetujui peminjaman ini.
            </div>
        @endif

        <!-- Form Persetujuan -->
        <div class="card">
            <div class="card-title">✓ Keputusan Persetujuan</div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <!-- Tombol Setujui -->
                <form action="{{ route('petugas.peminjaman.approve', $peminjaman->id) }}" method="POST">
                    @csrf
                    @if ($peminjaman->alat->stok >= 1)
                        <button type="submit" class="btn btn-success" style="width: 100%;">
                            ✓ Setujui Peminjaman
                        </button>
                    @else
                        <button type="button" class="btn btn-success" style="width: 100%; opacity: 0.5; cursor: not-allowed;" disabled>
                            ✓ Setujui (Stok Habis)
                        </button>
                    @endif
                </form>

                <!-- Tombol Tolak -->
                <button type="button" class="btn btn-danger" onclick="showRejectModal()" style="width: 100%;">
                    ✗ Tolak Peminjaman
                </button>
            </div>
        </div>

        <!-- Form Tolak (Modal) -->
        <div class="modal-overlay" id="rejectModal">
            <div class="modal">
                <div class="modal-title">✗ Tolak Peminjaman</div>
                <form method="POST" action="{{ route('petugas.peminjaman.reject', $peminjaman->id) }}" id="rejectForm">
                    @csrf
                    <div class="form-group">
                        <label for="alasan" class="form-label required">Alasan Penolakan</label>
                        <textarea name="alasan" id="alasan" placeholder="Masukkan alasan penolakan peminjaman..." required></textarea>
                        <span class="error-message" id="alasanError"></span>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="button" class="btn btn-secondary" onclick="closeRejectModal()" style="flex: 1;">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-danger" style="flex: 1;">
                            ✗ Tolak Peminjaman
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        function showRejectModal() {
            document.getElementById('rejectModal').classList.add('show');
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.remove('show');
            document.getElementById('rejectForm').reset();
        }

        // Close modal when clicking outside
        document.getElementById('rejectModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeRejectModal();
            }
        });

        // Validate form before submit
        document.getElementById('rejectForm').addEventListener('submit', function (e) {
            const alasan = document.getElementById('alasan').value.trim();
            const alasanError = document.getElementById('alasanError');

            if (!alasan) {
                e.preventDefault();
                alasanError.textContent = 'Alasan penolakan wajib diisi.';
                alasanError.classList.add('show');
            } else if (alasan.length < 10) {
                e.preventDefault();
                alasanError.textContent = 'Alasan penolakan minimal 10 karakter.';
                alasanError.classList.add('show');
            } else {
                alasanError.classList.remove('show');
            }
        });
    </script>
@endsection
