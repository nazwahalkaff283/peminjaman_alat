@extends('admin.layout')

@section('title', 'Tambah Kategori')
@section('breadcrumb', 'Kategori / Tambah')

@section('content')
<div class="form-container">
    <div class="header-flex">
        <div class="text-group">
            <h1 class="page-title">Tambah Kategori Baru</h1>
            <p class="page-subtitle">Definisikan kelompok inventaris baru untuk sistem klasifikasi alat.</p>
        </div>
        <a href="{{ route('admin.kategori.index') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="form-glass-card">
        <div class="card-accent-bar"></div>
        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf

            <div class="form-section">
                <div class="form-group">
                    <label for="nama_kategori">
                        <i class="fas fa-tag"></i> Identitas Kategori
                    </label>
                    <input type="text" 
                           id="nama_kategori" 
                           name="nama_kategori" 
                           placeholder="Contoh: Alat Konstruksi, Media Elektronik, dll." 
                           value="{{ old('nama_kategori') }}" 
                           required 
                           autocomplete="off">
                    
                    @error('nama_kategori')
                        <div class="error-box">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                    <small class="helper-text">Pastikan nama kategori belum terdaftar sebelumnya.</small>
                </div>
            </div>

            <div class="form-actions-premium">
                <button type="reset" class="btn-reset">
                    <i class="fas fa-undo"></i> Reset Form
                </button>
                <div class="right-actions">
                    <a href="{{ route('admin.kategori.index') }}" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-save-premium">
                        <i class="fas fa-check-circle"></i> Konfirmasi & Simpan
                    </button>
                </div>
            </div>
        </form>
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

    .form-container {
        max-width: 800px;
        margin: 0 auto;
    }

    /* Header Section */
    .header-flex {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 25px;
    }

    .page-title {
        font-size: 26px;
        font-weight: 800;
        color: var(--maroon-dark);
        margin: 0;
    }

    .page-subtitle {
        color: #888;
        font-size: 14px;
        margin-top: 5px;
    }

    .back-link {
        text-decoration: none;
        color: var(--maroon-main);
        font-size: 13px;
        font-weight: 600;
        transition: 0.3s;
    }

    .back-link:hover {
        color: var(--gold);
        transform: translateX(-5px);
    }

    /* Form Glass Card */
    .form-glass-card {
        background: var(--white);
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(128, 0, 0, 0.1);
        overflow: hidden;
        position: relative;
    }

    .card-accent-bar {
        height: 6px;
        background: linear-gradient(90deg, var(--maroon-main), var(--gold));
    }

    form {
        padding: 40px;
    }

    .form-group {
        margin-bottom: 10px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: var(--maroon-dark);
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-group label i {
        margin-right: 8px;
        color: var(--gold);
    }

    .form-group input {
        width: 100%;
        padding: 15px 20px;
        border-radius: 12px;
        border: 2px solid #f1f1f1;
        font-family: inherit;
        font-size: 15px;
        transition: all 0.3s ease;
        color: var(--maroon-dark);
    }

    .form-group input:focus {
        outline: none;
        border-color: var(--maroon-main);
        box-shadow: 0 0 15px rgba(128, 0, 0, 0.05);
        background: #fffafa;
    }

    .helper-text {
        display: block;
        margin-top: 10px;
        font-size: 11px;
        color: #999;
        font-style: italic;
    }

    /* Error Handling */
    .error-box {
        background: #fff0f0;
        color: #d32f2f;
        padding: 10px 15px;
        border-radius: 8px;
        font-size: 12px;
        margin-top: 10px;
        border-left: 4px solid #d32f2f;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Form Actions */
    .form-actions-premium {
        margin-top: 40px;
        padding-top: 25px;
        border-top: 1px solid #f1f1f1;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .right-actions {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .btn-save-premium {
        background: linear-gradient(135deg, var(--maroon-main) 0%, var(--maroon-dark) 100%);
        color: var(--gold-soft);
        border: 1px solid var(--gold);
        padding: 12px 30px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-save-premium:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(128, 0, 0, 0.2);
        filter: brightness(1.2);
    }

    .btn-cancel {
        text-decoration: none;
        color: #888;
        font-size: 14px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-cancel:hover {
        color: var(--maroon-main);
    }

    .btn-reset {
        background: transparent;
        border: none;
        color: #bbb;
        font-size: 13px;
        cursor: pointer;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-reset:hover {
        color: #666;
    }

    /* Responsive */
    @media (max-width: 600px) {
        form { padding: 25px; }
        .form-actions-premium { flex-direction: column-reverse; gap: 20px; }
        .right-actions { width: 100%; flex-direction: column-reverse; }
        .btn-save-premium { width: 100%; justify-content: center; }
    }
</style>
@endsection