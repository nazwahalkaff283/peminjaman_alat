@extends('admin.layout')

@section('title', 'Registrasi Pengguna')
@section('breadcrumb', 'Pengguna / Registrasi')

@section('content')
<div class="form-container-premium">
    <div class="header-flex">
        <div class="text-group">
            <h1 class="page-title">Registrasi Pengguna</h1>
            <p class="page-subtitle">Daftarkan entitas baru untuk memberikan hak akses pada sistem.</p>
        </div>
        <a href="{{ route('admin.pengguna.index') }}" class="back-link-premium">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success')) 
        <div class="alert-success-premium">
            <i class="fas fa-check-double"></i> {{ session('success') }}
        </div> 
    @endif

    <div class="form-glass-card">
        <div class="card-accent-bar"></div>
        
        <form action="{{ route('admin.pengguna.store') }}" method="POST" id="userForm">
            @csrf
            
            <div class="grid-form">
                <div class="form-group-premium">
                    <label><i class="fas fa-id-card"></i> Nama Lengkap <span class="required">*</span></label>
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon-inner"></i>
                        <input type="text" id="nama" name="nama" class="form-control-premium" placeholder="Nama Lengkap User" value="{{ old('nama') }}" required autofocus>
                    </div>
                    @error('nama') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group-premium">
                    <label><i class="fas fa-at"></i> Username <span class="required">*</span></label>
                    <div class="input-wrapper">
                        <i class="fas fa-circle-user input-icon-inner"></i>
                        <input type="text" id="username" name="username" class="form-control-premium" placeholder="username.anda" value="{{ old('username') }}" required>
                    </div>
                    @error('username') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group-premium">
                    <label><i class="fas fa-key"></i> Kredensial Password <span class="required">*</span></label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon-inner"></i>
                        <input type="password" id="password" name="password" class="form-control-premium" placeholder="Minimal 8 Karakter" minlength="8" required>
                        <button type="button" class="password-toggle-premium" onclick="toggle('password')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="strength-meter">
                        <div id="strengthFill" class="strength-fill"></div>
                    </div>
                </div>

                <div class="form-group-premium">
                    <label><i class="fas fa-key"></i> Konfirmasi Password <span class="required">*</span></label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon-inner"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control-premium" placeholder="Ulangi Password" minlength="8" required>
                        <button type="button" class="password-toggle-premium" onclick="toggle('password_confirmation')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                </div>

                <div class="form-group-premium">
                    <label><i class="fas fa-shield-halved"></i> Otoritas Role <span class="required">*</span></label>
                    <div class="input-wrapper">
                        <i class="fas fa-user-shield input-icon-inner"></i>
                        <select name="role" class="form-control-premium select-premium" required>
                            <option value="" disabled selected>Pilih Role Pengguna</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin Dashboard</option>
                            <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas Lapangan</option>
                            <option value="peminjam" {{ old('role') == 'peminjam' ? 'selected' : '' }}>Member Peminjam</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-premium">
                    <label><i class="fas fa-toggle-on"></i> Status Akun <span class="required">*</span></label>
                    <div class="input-wrapper">
                        <i class="fas fa-check-circle input-icon-inner"></i>
                        <select name="status" class="form-control-premium select-premium" required>
                            <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    @error('status') <small class="error-text">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-actions-premium">
                <p class="form-note">Pastikan seluruh data dengan tanda <span class="required">*</span> telah terisi dengan benar.</p>
                <div class="btn-group-premium">
                    <a href="{{ route('admin.pengguna.index') }}" class="btn-cancel-premium">Batal</a>
                    <button type="submit" id="submitBtn" class="btn-save-premium">
                        <i class="fas fa-save"></i> Daftarkan Sekarang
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
        --bg-glass: rgba(255, 255, 255, 0.95);
    }

    .form-container-premium { max-width: 900px; margin: 0 auto; }

    /* Header */
    .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .page-title { font-size: 28px; font-weight: 800; color: var(--maroon-dark); margin: 0; }
    .page-subtitle { color: #888; font-size: 14px; }
    .back-link-premium { text-decoration: none; color: var(--maroon-main); font-weight: 700; font-size: 13px; transition: 0.3s; }
    .back-link-premium:hover { color: var(--gold); transform: translateX(-5px); }

    /* Card */
    .form-glass-card {
        background: var(--bg-glass);
        border-radius: 24px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(128, 0, 0, 0.1);
        overflow: hidden;
    }
    .card-accent-bar { height: 6px; background: linear-gradient(90deg, var(--maroon-main), var(--gold)); }
    
    form { padding: 40px; }
    .grid-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 25px; }

    /* Inputs */
    .form-group-premium { margin-bottom: 10px; }
    .form-group-premium label {
        display: block; font-size: 13px; font-weight: 700; color: var(--maroon-dark);
        margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;
    }
    .form-group-premium label i { color: var(--gold); margin-right: 5px; }
    .required { color: #ef4444; }

    .input-wrapper { position: relative; }
    .input-icon-inner { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #bbb; font-size: 14px; transition: 0.3s; }
    
    .form-control-premium {
        width: 100%; padding: 14px 15px 14px 45px; border-radius: 12px; border: 2px solid #f1f1f1;
        font-size: 14px; transition: 0.3s; color: var(--maroon-dark); background: #fdfdfd;
    }
    .form-control-premium:focus {
        outline: none; border-color: var(--maroon-main); background: #fff;
        box-shadow: 0 0 15px rgba(128, 0, 0, 0.05);
    }
    .form-control-premium:focus + .input-icon-inner { color: var(--maroon-main); }

    .select-premium { appearance: none; background-image: url("data:image/svg+xml,..."); }

    /* Password Strength */
    .strength-meter { height: 4px; background: #eee; margin-top: 10px; border-radius: 10px; overflow: hidden; }
    .strength-fill { height: 100%; width: 0; transition: 0.5s cubic-bezier(0.4, 0, 0.2, 1); }

    .password-toggle-premium {
        position: absolute; right: 15px; top: 50%; transform: translateY(-50%);
        border: none; background: none; color: #bbb; cursor: pointer; transition: 0.3s;
    }
    .password-toggle-premium:hover { color: var(--maroon-main); }

    /* Actions */
    .form-actions-premium {
        margin-top: 40px; padding-top: 25px; border-top: 1px solid #f1f1f1;
        display: flex; justify-content: space-between; align-items: center;
    }
    .form-note { font-size: 11px; color: #999; font-style: italic; }
    .btn-group-premium { display: flex; gap: 20px; align-items: center; }

    .btn-save-premium {
        background: linear-gradient(135deg, var(--maroon-main), var(--maroon-dark));
        color: var(--gold-soft); border: 1px solid var(--gold); padding: 12px 30px;
        border-radius: 12px; font-weight: 700; font-size: 14px; cursor: pointer; transition: 0.3s;
        display: flex; align-items: center; gap: 10px;
    }
    .btn-save-premium:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(128, 0, 0, 0.2); filter: brightness(1.2); }

    .btn-cancel-premium { text-decoration: none; color: #888; font-size: 14px; font-weight: 600; transition: 0.3s; }
    .btn-cancel-premium:hover { color: var(--maroon-main); }

    .error-text { color: #ef4444; font-size: 11px; margin-top: 5px; display: block; }
</style>

<script>
    const $ = id => document.getElementById(id);

    function toggle(id) {
        const el = $(id);
        const icon = el.nextElementSibling.querySelector('i');
        if (el.type === 'password') {
            el.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            el.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    // Auto-generate username from name
    $('nama').oninput = e => {
        if(!$('username').dataset.edited) {
            $('username').value = e.target.value.toLowerCase().replace(/\s+/g, '.').replace(/[^a-z0-9.]/g, '');
        }
    };
    $('username').onkeydown = () => $('username').dataset.edited = true;

    // Strength Meter Logic
    $('password').oninput = e => {
        let val = e.target.value;
        let strength = 0;
        if(val.length > 5) strength += 20;
        if(val.length > 8) strength += 30;
        if(/[A-Z]/.test(val)) strength += 25;
        if(/[0-9]/.test(val)) strength += 25;

        let color = strength > 80 ? '#27ae60' : (strength > 40 ? '#f1c40f' : '#e74c3c');
        $('strengthFill').style.width = strength + '%';
        $('strengthFill').style.background = color;
    };

    $('userForm').onsubmit = function() {
        const btn = $('submitBtn');
        btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Memproses...';
        btn.style.pointerEvents = 'none';
        btn.style.opacity = '0.8';
    };
</script>
@endsection