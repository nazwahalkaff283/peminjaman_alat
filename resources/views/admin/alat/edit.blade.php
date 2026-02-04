@extends('admin.layout')

@section('title', 'Edit Aset Alat')
@section('breadcrumb', 'Edit Alat')

@section('content')
<div class="form-container">
    {{-- Header Form --}}
    <div class="form-header-premium">
        <div class="icon-box">
            <i class="fas fa-tools"></i>
        </div>
        <div class="text-box">
            <h1 class="form-title">Edit Informasi Alat</h1>
            <p class="form-subtitle">Perbarui detail teknis, status kondisi, dan ketersediaan unit inventaris.</p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="form-card-elite">
        <form action="{{ route('admin.alat.update', $alat->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                {{-- Nama Alat --}}
                <div class="form-group-premium">
                    <label for="nama_alat">
                        <i class="fas fa-tag"></i> Nama Identitas Alat
                    </label>
                    <input type="text" id="nama_alat" name="nama_alat" 
                           placeholder="Contoh: Proyektor Epson EB-X400" 
                           value="{{ old('nama_alat', $alat->nama_alat) }}" required>
                    @error('nama_alat')
                        <div class="error-text"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="form-group-premium">
                    <label for="kategori_id">
                        <i class="fas fa-layer-group"></i> Klasifikasi Kategori
                    </label>
                    <div class="select-wrapper">
                        <select id="kategori_id" name="kategori_id" required>
                            <option value="" disabled>-- Pilih Kategori Aset --</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id }}" @if(old('kategori_id', $alat->kategori_id) == $kat->id) selected @endif>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('kategori_id')
                        <div class="error-text"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                {{-- Kondisi --}}
                <div class="form-group-premium">
                    <label for="kondisi">
                        <i class="fas fa-heartbeat"></i> Status Fisik/Kondisi
                    </label>
                    <div class="select-wrapper">
                        <select id="kondisi" name="kondisi" required>
                            <option value="baik" @if(old('kondisi', $alat->kondisi) === 'baik') selected @endif>Kondisi Baik (Prima)</option>
                            <option value="rusak" @if(old('kondisi', $alat->kondisi) === 'rusak') selected @endif>Rusak (Tidak Layak)</option>
                            <option value="diperbaiki" @if(old('kondisi', $alat->kondisi) === 'diperbaiki') selected @endif>Dalam Perbaikan</option>
                        </select>
                    </div>
                    @error('kondisi')
                        <div class="error-text"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                {{-- Stok --}}
                <div class="form-group-premium">
                    <label for="stok">
                        <i class="fas fa-boxes"></i> Kuantitas Stok (Unit)
                    </label>
                    <input type="number" id="stok" name="stok" 
                           placeholder="0" value="{{ old('stok', $alat->stok) }}" 
                           min="0" required>
                    @error('stok')
                        <div class="error-text"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="form-footer-actions">
                <a href="{{ route('admin.alat.index') }}" class="btn-cancel-elite">
                    <i class="fas fa-times"></i> Batalkan
                </a>
                <button type="submit" class="btn-submit-elite">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Layout */
    .form-container { max-width: 900px; margin: 0 auto; animation: fadeInUp 0.4s ease; }
    
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Header */
    .form-header-premium { display: flex; align-items: center; gap: 20px; margin-bottom: 30px; }
    .icon-box { 
        width: 60px; height: 60px; background: #800000; color: #d4af37; 
        border-radius: 15px; display: grid; place-items: center; font-size: 24px;
        box-shadow: 0 10px 20px rgba(128, 0, 0, 0.2); border: 2px solid #d4af37;
    }
    .form-title { font-size: 24px; font-weight: 800; color: #4a0000; margin: 0; }
    .form-subtitle { color: #888; font-size: 14px; margin: 5px 0 0; }

    /* Card */
    .form-card-elite { 
        background: #fff; padding: 40px; border-radius: 20px; 
        box-shadow: 0 15px 35px rgba(0,0,0,0.05); border: 1px solid #eee;
    }

    /* Grid System */
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }

    /* Input Groups */
    .form-group-premium { display: flex; flex-direction: column; gap: 8px; }
    .form-group-premium label { font-size: 13px; font-weight: 700; color: #800000; display: flex; align-items: center; gap: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
    .form-group-premium label i { color: #d4af37; font-size: 14px; }

    .form-group-premium input, 
    .form-group-premium select {
        padding: 14px 18px; border-radius: 12px; border: 1.5px solid #f0f0f0;
        background: #fcfcfc; font-size: 14px; transition: all 0.3s ease; outline: none;
    }

    .form-group-premium input:focus, 
    .form-group-premium select:focus {
        border-color: #d4af37; background: #fff; box-shadow: 0 5px 15px rgba(212, 175, 55, 0.1);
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
        padding: 14px 30px; border-radius: 12px; border: 1px solid #d4af37;
        font-weight: 700; font-size: 14px; cursor: pointer; transition: 0.3s;
        display: flex; align-items: center; gap: 10px;
        box-shadow: 0 8px 15px rgba(128, 0, 0, 0.2);
    }

    .btn-submit-elite:hover { transform: translateY(-3px); box-shadow: 0 12px 25px rgba(128, 0, 0, 0.3); filter: brightness(1.1); }

    .btn-cancel-elite {
        background: #fff; color: #888; padding: 14px 30px; border-radius: 12px;
        border: 1px solid #eee; font-weight: 600; font-size: 14px; text-decoration: none;
        transition: 0.3s; display: flex; align-items: center; gap: 10px;
    }

    .btn-cancel-elite:hover { background: #f5f5f5; color: #4a0000; }

    /* Responsive */
    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; }
        .form-card-elite { padding: 25px; }
    }
</style>
@endsection