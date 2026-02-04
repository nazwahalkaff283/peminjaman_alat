// File dikosongkan sesuai permintaan
                                                        @foreach($pengguna as $user)
                                                            <option value="{{ $user->id }}" {{ old('pengguna_id') == $user->id ? 'selected' : '' }}>
                                                                {{ $user->nama }} (@ {{ $user->username }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @error('pengguna_id') <small class="error-text">{{ $message }}</small> @enderror
                                            </div>
                                            ...
                                        </div>
                                    </form>
                                </div>
                                ...
                <div class="btn-group-premium">
                    <a href="{{ route('admin.peminjaman.index') }}" class="btn-cancel">Batalkan</a>
                    <button type="submit" id="btnSubmit" class="btn-save-premium">
                        <i class="fas fa-paper-plane"></i> Finalisasi Transaksi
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

    .form-container-premium { max-width: 900px; margin: 0 auto; animation: slideUp 0.6s ease; }
    @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

    /* Header */
    .header-flex { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 25px; }
    .page-title { font-size: 26px; font-weight: 800; color: var(--maroon-dark); margin: 0; }
    .page-subtitle { color: #888; font-size: 14px; margin-top: 5px; }
    .back-link { text-decoration: none; color: var(--maroon-main); font-weight: 700; font-size: 13px; transition: 0.3s; }
    .back-link:hover { color: var(--gold); transform: translateX(-5px); }

    /* Card */
    .form-glass-card {
        background: var(--white); border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05); border: 1px solid rgba(128, 0, 0, 0.1);
        overflow: hidden;
    }
    .card-accent-bar { height: 6px; background: linear-gradient(90deg, var(--maroon-main), var(--gold)); }
    
    form { padding: 40px; }
    .grid-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(380px, 1fr)); gap: 25px; }

    /* Inputs */
    .form-group-premium { margin-bottom: 5px; }
    .form-group-premium.full-width { grid-column: 1 / -1; }
    
    .form-group-premium label {
        display: block; font-size: 12px; font-weight: 700; color: var(--maroon-dark);
        margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;
    }
    .form-group-premium label i { color: var(--gold); margin-right: 8px; }
    .required { color: #e74c3c; }

    .input-wrapper { position: relative; }
    .input-icon-inner {
        position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
        color: #ccc; font-size: 14px; transition: 0.3s;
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

    .select-premium { appearance: none; cursor: pointer; }

    /* Actions */
    .form-actions-premium {
        margin-top: 40px; padding-top: 25px; border-top: 1px solid #f1f1f1;
        display: flex; justify-content: space-between; align-items: center;
    }
    .form-note { font-size: 11px; color: #bbb; font-style: italic; }
    .btn-group-premium { display: flex; gap: 20px; align-items: center; }

    .btn-save-premium {
        background: linear-gradient(135deg, var(--maroon-main) 0%, var(--maroon-dark) 100%);
        color: var(--gold-soft); border: 1px solid var(--gold); padding: 12px 35px;
        border-radius: 12px; font-weight: 700; font-size: 14px; cursor: pointer; transition: 0.3s;
        display: flex; align-items: center; gap: 10px;
    }
    .btn-save-premium:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(128, 0, 0, 0.2); filter: brightness(1.2); }

    .btn-cancel { text-decoration: none; color: #999; font-size: 14px; font-weight: 600; transition: 0.3s; }
    .btn-cancel:hover { color: var(--maroon-main); }

    .error-text { color: #e74c3c; font-size: 11px; margin-top: 5px; display: block; }

    @media (max-width: 600px) {
        form { padding: 25px; }
        .grid-form { grid-template-columns: 1fr; }
        .form-actions-premium { flex-direction: column-reverse; gap: 20px; text-align: center; }
    }
</style>

<script>
    document.getElementById('peminjamanForm').onsubmit = function() {
        const btn = document.getElementById('btnSubmit');
        btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Menghubungkan...';
        btn.style.pointerEvents = 'none';
        btn.style.opacity = '0.8';
    };
</script>
@endsection