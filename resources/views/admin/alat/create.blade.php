@extends('admin.layout')

@section('title', 'Tambah Aset Baru')
@section('breadcrumb', 'Tambah Alat')

@section('content')
<div class="form-container">
    {{-- Header Form --}}
    <div class="form-header-premium">
        <div class="icon-box-gold">
            <i class="fas fa-plus-circle"></i>
        </div>
        <div class="text-box">
            <h1 class="form-title">Registrasi Aset Baru</h1>
            <p class="form-subtitle">Tambahkan unit alat baru ke dalam database inventaris sistem.</p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="form-card-elite">
        <form action="{{ route('admin.alat.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                {{-- Nama Alat --}}
                <div class="form-group-premium">
                    <label for="nama_alat">
                        <i class="fas fa-barcode"></i> Label / Nama Alat
                    </label>
                    <input type="text" id="nama_alat" name="nama_alat" 
                           placeholder="Masukkan nama lengkap alat..." 
                           value="{{ old('nama_alat') }}" required>
                    @error('nama_alat')
                        <div class="error-text"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="form-group-premium">
                    <label for="kategori_id">
                        <i class="fas fa-list-ul"></i> Pilih Kategori
                    </label>
                    <div class="select-wrapper">
                        <select id="kategori_id" name="kategori_id" required>
                            <option value="" selected disabled>-- Pilih Kategori Alat --</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id }}" @if(old('kategori_id') == $kat->id) selected @endif>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('kategori_id')
                        <div class="error-text"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                    @enderror
                </div>

                {{-- Kondisi --}}
                <div class="form-group-premium">
                    <label for="kondisi">
                        <i class="fas fa-shield-alt"></i> Kondisi Awal
                    </label>
                    <div class="select-wrapper">
                        <select id="kondisi" name="kondisi" required>
                            <option value="" selected disabled>-- Tentukan Kondisi --</option>
                            <option value="baik" @if(old('kondisi') === 'baik') selected @endif>Baik / Baru</option>
                            <option value="rusak" @if(old('kondisi') === 'rusak') selected @endif>Rusak / Malfungsi</option>
                            <option value="diperbaiki" @if(old('kondisi') === 'diperbaiki') selected @endif>Dalam Perbaikan</option>
                        </select>
                    </div>
                    @error('kondisi')
                        <div class="error-text"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                    @enderror
                </div>

                {{-- Stok --}}
                <div class="form-group-premium">
                    <label for="stok">
                        <i class="fas fa-cubes"></i> Kuantitas Masuk
                    </label>
                    <input type="number" id="stok" name="stok" 
                           placeholder="Jumlah unit..." value="{{ old('stok') }}" 
                           min="0" required>
                    @error('stok')
                        <div class="error-text"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="form-footer-actions">
                <a href="{{ route('admin.alat.index') }}" class="btn-cancel-elite">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn-submit-elite">
                    <i class="fas fa-check-circle"></i> Daftarkan Alat
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Layout */
    .form-container { max-width: 900px; margin: 0 auto; animation: slideDown 0.4s ease-out; }
    
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Header */
    .form-header-premium { display: flex; align-items: center; gap: 20px; margin-bottom: 30px; }
    .icon-box-gold { 
        width: 60px; height: 60px; background: #d4af37; color: #800000; 
        border-radius: 15px; display: grid; place-items: center; font-size: 24px;
        box-shadow: 0 8px 15px rgba(212, 175, 55, 0.2);
    }
    .form-title { font-size: 24px; font-weight: 800; color: #4a0000; margin: 0; }
    .form-subtitle { color: #888; font-size: 14px; margin-top: 5px; }

    /* Card */
    .form-card-elite { 
        background: #fff; padding: 40px; border-radius: 20px; 
        box-shadow: 0 15px 35px rgba(0,0,0,0.05); border: 1px solid #eee;
        position: relative; overflow: hidden;
    }

    .form-card-elite::before {
        content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 5px;
        background: linear-gradient(90deg, #800000, #d4af37);
    }

    /* Grid System */
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }

    /* Input Groups */
    .form-group-premium { display: flex; flex-direction: column; gap: 8px; }
    .form-group-premium label { font-size: 13px; font-weight: 700; color: #800000; display: flex; align-items: center; gap: 8px; text-transform: uppercase; }
    .form-group-premium label i { color: #d4af37; }

    .form-group-premium input, 
    .form-group-premium select {
        padding: 14px 18px; border-radius: 12px; border: 1.5px solid #f0f0f0;
        background: #f9f9f9; font-size: 14px; transition: 0.3s; outline: none;
    }

    .form-group-premium input:focus, 
    .form-group-premium select:focus {
        border-color: #800000; background: #fff; box-shadow: 0 5px 15px rgba(128, 0, 0, 0.05);
    }

    /* Error handling */
    .error-text { color: #e53e3e; font-size: 11px; font-weight: 600; display: flex; align-items: center; gap: 5px; margin-top: 5px; }

    /* Actions Footer */
    .form-footer-actions { 
        margin-top: 40px; padding-top: 25px; border-top: 1px solid #eee; 
        display: flex; justify-content: flex-end; gap: 15px; 
    }

    .btn-submit-elite {
        background: linear-gradient(135deg, #800000, #4a0000); color: #f1d592;
        padding: 14px 35px; border-radius: 12px; border: 1px solid #d4af37;
        font-weight: 700; font-size: 14px; cursor: pointer; transition: 0.3s;
        display: flex; align-items: center; gap: 10px;
        box-shadow: 0 8px 15px rgba(128, 0, 0, 0.2);
    }

    .btn-submit-elite:hover { transform: scale(1.02); filter: brightness(1.1); box-shadow: 0 10px 20px rgba(128, 0, 0, 0.3); }

    .btn-cancel-elite {
        background: #fcfcfc; color: #888; padding: 14px 25px; border-radius: 12px;
        border: 1px solid #eee; font-weight: 600; font-size: 14px; text-decoration: none;
        transition: 0.3s; display: flex; align-items: center; gap: 10px;
    }

    .btn-cancel-elite:hover { background: #eee; color: #4a0000; }

    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; }
        .form-card-elite { padding: 25px; }
    }
</style>
@endsection