@extends('admin.layout')

@section('title', 'Edit Kategori')
@section('breadcrumb', 'Kategori / Edit')

@section('content')
<div class="form-container">
    <div class="header-flex">
        <div class="text-group">
            <h1 class="page-title">Edit Kategori</h1>
            <p class="page-subtitle">Lakukan pembaruan data klasifikasi pada sistem inventaris.</p>
        </div>
        <a href="{{ route('admin.kategori.index') }}" class="back-link">
            <i class="fas fa-chevron-left"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="form-glass-card">
        <div class="card-accent-bar"></div>
        <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-section">
                <div class="form-group">
                    <label for="nama_kategori">
                        <i class="fas fa-pen-nib"></i> Nama Kategori Saat Ini
                    </label>
                    <input type="text" 
                           id="nama_kategori" 
                           name="nama_kategori" 
                           placeholder="Ubah nama kategori..." 
                           value="{{ old('nama_kategori', $kategori->nama_kategori) }}" 
                           required 
                           autocomplete="off">
                    
                    @error('nama_kategori')
                        <div class="error-box">
                            <i class="fas fa-exclamation-triangle"></i> {{ $message }}
                        </div>
                    @enderror
                    <div class="info-tag">
                        <i class="fas fa-info-circle"></i> ID Kategori: <strong>#{{ $kategori->id }}</strong>
                    </div>
                </div>
            </div>

            <div class="form-actions-premium">
                <div class="status-info">
                    <small>Dibuat pada: {{ $kategori->created_at->format('d/m/Y') }}</small>
                </div>
                <div class="right-actions">
                    <a href="{{ route('admin.kategori.index') }}" class="btn-cancel">Batalkan</a>
                    <button type="submit" class="btn-update-premium">
                        <i class="fas fa-save"></i> Simpan Perubahan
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
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(128, 0, 0, 0.1);
        overflow: hidden;
        position: relative;
    }

    .card-accent-bar {
        height: 6px;
        background: linear-gradient(90deg, var(--gold), var(--maroon-main));
    }

    form {
        padding: 40px;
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
        font-size: 16px;
        font-weight: 500;
        transition: all 0.3s ease;
        color: var(--maroon-dark);
        background: #fdfdfd;
    }

    .form-group input:focus {
        outline: none;
        border-color: var(--gold);
        box-shadow: 0 0 20px rgba(212, 175, 55, 0.1);
        background: #fff;
    }

    .info-tag {
        margin-top: 15px;
        font-size: 12px;
        color: #999;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Error Box */
    .error-box {
        background: #fff0f0;
        color: #d32f2f;
        padding: 12px 15px;
        border-radius: 10px;
        font-size: 13px;
        margin-top: 15px;
        border-left: 4px solid #d32f2f;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Form Actions */
    .form-actions-premium {
        margin-top: 40px;
        padding-top: 25px;
        border-top: 1px solid #f8f8f8;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .status-info small {
        color: #bbb;
        font-weight: 500;
        font-style: italic;
    }

    .right-actions {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .btn-update-premium {
        background: linear-gradient(135deg, var(--maroon-main) 0%, var(--maroon-dark) 100%);
        color: var(--gold-soft);
        border: 1px solid var(--gold);
        padding: 14px 35px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 5px 15px rgba(128, 0, 0, 0.15);
    }

    .btn-update-premium:hover {
        transform: translateY(-3px);
        filter: brightness(1.1);
        box-shadow: 0 8px 25px rgba(128, 0, 0, 0.25);
    }

    .btn-cancel {
        text-decoration: none;
        color: #999;
        font-size: 14px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-cancel:hover {
        color: var(--maroon-main);
    }

    /* Mobile Responsive */
    @media (max-width: 600px) {
        form { padding: 30px 20px; }
        .form-actions-premium { flex-direction: column-reverse; gap: 20px; text-align: center; }
        .right-actions { width: 100%; flex-direction: column-reverse; }
        .btn-update-premium { width: 100%; justify-content: center; }
    }
</style>
@endsection