// File dikosongkan sesuai permintaan

                <div class="form-group-premium">
                    <label><i class="fas fa-calendar-times"></i> Batas Pengembalian</label>
                    <div class="input-wrapper">
                        <i class="fas fa-hourglass-end input-icon-inner"></i>
                        <input type="date" name="tanggal_kembali" value="{{ date('Y-m-d', strtotime($peminjaman->tanggal_kembali)) }}" required class="form-control-premium">
                    </div>
                </div>

                <div class="form-group-premium full-width">
                    <label><i class="fas fa-signal"></i> Status Transaksi</label>
                    <div class="input-wrapper">
                        <i class="fas fa-info-circle input-icon-inner"></i>
                        <select name="status" required class="select-premium">
                            <option value="menunggu" {{ $peminjaman->status == 'menunggu' ? 'selected' : '' }}>⏳ Menunggu Konfirmasi</option>
                            <option value="disetujui" {{ $peminjaman->status == 'disetujui' ? 'selected' : '' }}>✅ Disetujui (Maroon)</option>
                            <option value="ditolak" {{ $peminjaman->status == 'ditolak' ? 'selected' : '' }}>❌ Ditolak</option>
                            <option value="dikembalikan" {{ $peminjaman->status == 'dikembalikan' ? 'selected' : '' }}>↩️ Sudah Dikembalikan</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-actions-premium">
                <p class="form-note">ID Transaksi: <strong>#{{ str_pad($peminjaman->id, 5, '0', STR_PAD_LEFT) }}</strong></p>
                <div class="btn-group-premium">
                    <a href="{{ route('admin.peminjaman.index') }}" class="btn-cancel">Batalkan</a>
                    <button type="submit" class="btn-save-premium">
                        <i class="fas fa-sync-alt"></i> Perbarui Data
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

    .form-container-premium { max-width: 900px; margin: 0 auto; animation: fadeIn 0.6s ease; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

    /* Header Section */
    .header-flex { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px; }
    .page-title { font-size: 26px; font-weight: 800; color: var(--maroon-dark); margin: 0; }
    .page-subtitle { color: #888; font-size: 14px; margin-top: 5px; }
    .back-link { text-decoration: none; color: var(--maroon-main); font-size: 13px; font-weight: 600; transition: 0.3s; }
    .back-link:hover { color: var(--gold); transform: translateX(-5px); }

    /* Form Glass Card */
    .form-glass-card {
        background: var(--white);
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(128, 0, 0, 0.1);
        overflow: hidden;
    }
    .card-accent-bar { height: 6px; background: linear-gradient(90deg, var(--maroon-main), var(--gold)); }
    
    form { padding: 40px; }
    .grid-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(380px, 1fr)); gap: 25px; }

    /* Inputs & Selects */
    .form-group-premium { margin-bottom: 5px; }
    .form-group-premium.full-width { grid-column: 1 / -1; }
    
    .form-group-premium label {
        display: block; font-size: 12px; font-weight: 700; color: var(--maroon-dark);
        margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;
    }
    .form-group-premium label i { color: var(--gold); margin-right: 8px; }

    .input-wrapper { position: relative; }
    .input-icon-inner {
        position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
        color: #bbb; font-size: 14px; transition: 0.3s;
    }
    
    .form-control-premium, .select-premium {
        width: 100%; padding: 14px 15px 14px 45px; border-radius: 12px; border: 2px solid #f1f1f1;
        font-size: 14px; transition: 0.3s; color: var(--maroon-dark); background: #fdfdfd; font-family: inherit;
    }
    .form-control-premium:focus, .select-premium:focus {
        outline: none; border-color: var(--gold); background: #fff;
        box-shadow: 0 0 15px rgba(212, 175, 55, 0.1);
    }
    .input-wrapper:focus-within .input-icon-inner { color: var(--maroon-main); }

    /* Custom Select */
    .select-premium { appearance: none; cursor: pointer; }

    /* Actions */
    .form-actions-premium {
        margin-top: 40px; padding-top: 25px; border-top: 1px solid #f1f1f1;
        display: flex; justify-content: space-between; align-items: center;
    }
    .form-note { font-size: 12px; color: #aaa; }
    .btn-group-premium { display: flex; gap: 20px; align-items: center; }

    .btn-save-premium {
        background: linear-gradient(135deg, var(--maroon-main) 0%, var(--maroon-dark) 100%);
        color: var(--gold-soft); border: 1px solid var(--gold); padding: 12px 35px;
        border-radius: 12px; font-weight: 700; font-size: 14px; cursor: pointer; transition: 0.3s;
        display: flex; align-items: center; gap: 10px;
    }
    .btn-save-premium:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(128, 0, 0, 0.2); filter: brightness(1.2); }

    .btn-cancel { text-decoration: none; color: #888; font-size: 14px; font-weight: 600; transition: 0.3s; }
    .btn-cancel:hover { color: var(--maroon-main); }

    @media (max-width: 600px) {
        form { padding: 25px; }
        .grid-form { grid-template-columns: 1fr; }
        .form-actions-premium { flex-direction: column-reverse; gap: 20px; text-align: center; }
    }
</style>
@endsection