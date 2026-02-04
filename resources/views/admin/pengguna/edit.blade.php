@extends('admin.layout')

@section('title', 'Edit Profil Pengguna')
@section('breadcrumb', 'Pengguna / Edit')

@section('content')
<div class="form-container-premium">
    <div class="header-flex">
        <div class="text-group">
            <h1 class="page-title">Edit Profil Pengguna</h1>
            <p class="page-subtitle">Perbarui kredensial, peran, atau status akses akun pengguna.</p>
        </div>
        <a href="{{ route('admin.pengguna.index') }}" class="back-link-premium">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="form-glass-card">
        <div class="card-accent-bar"></div>
        
        <form action="{{ route('admin.pengguna.update', $pengguna->id) }}" method="POST" id="editForm">
            @csrf
            @method('PUT')
            
            <div class="grid-form">
                <div class="form-group-premium">
                    <label><i class="fas fa-id-card"></i> Nama Lengkap <span class="required">*</span></label>
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon-inner"></i>
                        <input type="text" id="nama" name="nama" class="form-control-premium" 
                               placeholder="Nama Lengkap" value="{{ old('nama', $pengguna->nama) }}" required>
                    </div>
                    @error('nama') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group-premium">
                    <label><i class="fas fa-at"></i> Username <span class="required">*</span></label>
                    <div class="input-wrapper">
                        <i class="fas fa-circle-user input-icon-inner"></i>
                        <input type="text" id="username" name="username" class="form-control-premium" 
                               placeholder="username" value="{{ old('username', $pengguna->username) }}" required>
                    </div>
                    @error('username') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group-premium">
                    <label><i class="fas fa-key"></i> Password Baru</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon-inner"></i>
                        <input type="password" id="password" name="password" class="form-control-premium" 
                               placeholder="Kosongkan jika tidak diganti">
                        <button type="button" class="password-toggle-premium" onclick="toggle('password')">
                            <i class="fas fa-eye" id="icon-password"></i>
                        </button>
                    </div>
                    <small class="helper-text info"><i class="fas fa-info-circle"></i> Biarkan kosong untuk tetap menggunakan password lama.</small>
                    @error('password') <small class="error-text">{{ $message }}</small> @enderror
                </div>

                <div class="form-group-premium">
                    <label><i class="fas fa-shield-check"></i> Konfirmasi Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock-open input-icon-inner"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation" 
                               class="form-control-premium" placeholder="Ulangi password baru">
                    </div>
                </div>

                <div class="form-group-premium">
                    <label><i class="fas fa-user-shield"></i> Otoritas Role <span class="required">*</span></label>
                    <div class="input-wrapper">
                        <i class="fas fa-briefcase input-icon-inner"></i>
                        <select name="role" class="form-control-premium select-premium" required>
                            <option value="admin" @selected(old('role', $pengguna->role) == 'admin')>👑 Admin Dashboard</option>
                            <option value="petugas" @selected(old('role', $pengguna->role) == 'petugas')>👮 Petugas Lapangan</option>
                            <option value="peminjam" @selected(old('role', $pengguna->role) == 'peminjam')>👤 Member Peminjam</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-premium">
                    <label><i class="fas fa-signal"></i> Status Akses Akun <span class="required">*</span></label>
                    <div class="input-wrapper status-flex">
                        <i class="fas fa-power-off input-icon-inner"></i>
                        <select name="status" class="form-control-premium select-premium" onchange="updateStatusBadge(this)" required>
                            <option value="1" @selected(old('status', $pengguna->status) == 1)>Aktif (Verified)</option>
                            <option value="0" @selected(old('status', $pengguna->status) == 0)>Nonaktif (Suspended)</option>
                        </select>
                        <span id="statusBadge" class="status-badge {{ $pengguna->status ? 'status-active' : 'status-inactive' }}">
                            {{ $pengguna->status ? 'Verified' : 'Suspended' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="form-actions-premium">
                <div class="timestamp-info">
                    <i class="far fa-calendar-alt"></i> Terdaftar sejak: <strong>{{ $pengguna->created_at->format('d M Y') }}</strong>
                </div>
                <div class="btn-group-premium">
                    <a href="{{ route('admin.pengguna.index') }}" class="btn-cancel-premium">Batalkan</a>
                    <button type="submit" id="submitBtn" class="btn-save-premium">
                        <i class="fas fa-save"></i> Perbarui Profil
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
    .card-accent-bar { height: 6px; background: linear-gradient(90deg, var(--gold), var(--maroon-main)); }
    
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
    .input-icon-inner { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #bbb; font-size: 14px; }
    
    .form-control-premium {
        width: 100%; padding: 14px 15px 14px 45px; border-radius: 12px; border: 2px solid #f1f1f1;
        font-size: 14px; transition: 0.3s; color: var(--maroon-dark); background: #fdfdfd;
    }
    .form-control-premium:focus {
        outline: none; border-color: var(--gold); background: #fff;
        box-shadow: 0 0 15px rgba(212, 175, 55, 0.1);
    }
    .form-control-premium:focus + .input-icon-inner { color: var(--gold); }

    /* Status Flex */
    .status-flex { display: flex; align-items: center; gap: 10px; }
    .status-badge {
        padding: 8px 15px; border-radius: 50px; font-size: 11px; font-weight: 700; white-space: nowrap;
    }
    .status-active { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
    .status-inactive { background: #fff1f0; color: #cf1322; border: 1px solid #ffa39e; }

    /* Password Toggle */
    .password-toggle-premium {
        position: absolute; right: 15px; top: 50%; transform: translateY(-50%);
        border: none; background: none; color: #bbb; cursor: pointer;
    }

    .helper-text { font-size: 11px; color: #999; display: block; margin-top: 8px; }
    .helper-text.info { color: var(--maroon-main); font-weight: 500; }

    /* Actions */
    .form-actions-premium {
        margin-top: 40px; padding-top: 25px; border-top: 1px solid #f1f1f1;
        display: flex; justify-content: space-between; align-items: center;
    }
    .timestamp-info { font-size: 12px; color: #999; }
    .btn-group-premium { display: flex; gap: 20px; align-items: center; }

    .btn-save-premium {
        background: linear-gradient(135deg, var(--maroon-main), var(--maroon-dark));
        color: var(--gold-soft); border: 1px solid var(--gold); padding: 12px 30px;
        border-radius: 12px; font-weight: 700; font-size: 14px; cursor: pointer; transition: 0.3s;
    }
    .btn-save-premium:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(128, 0, 0, 0.2); filter: brightness(1.1); }

    .btn-cancel-premium { text-decoration: none; color: #888; font-size: 14px; font-weight: 600; }
    .btn-cancel-premium:hover { color: var(--maroon-main); }

    .error-text { color: #cf1322; font-size: 11px; margin-top: 5px; display: block; }
</style>

<script>
    function toggle(id) {
        const el = document.getElementById(id);
        const icon = document.getElementById('icon-' + id);
        if (el.type === 'password') {
            el.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            el.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    function updateStatusBadge(select) {
        const badge = document.getElementById('statusBadge');
        if (select.value === '1') {
            badge.className = 'status-badge status-active';
            badge.textContent = 'Verified';
        } else {
            badge.className = 'status-badge status-inactive';
            badge.textContent = 'Suspended';
        }
    }

    document.getElementById('editForm').onsubmit = function() {
        const btn = document.getElementById('submitBtn');
        btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Sinkronisasi...';
        btn.style.pointerEvents = 'none';
        btn.style.opacity = '0.8';
    };
</script>
@endsection