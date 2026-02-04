<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLoginForm()
    {
        // Jika sudah login, redirect ke dashboard sesuai role
        if (session('pengguna_id')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        $username = $request->input('username');
        $password = $request->input('password');

        // Cari pengguna berdasarkan username
        $pengguna = Pengguna::where('username', $username)->first();

        // Cek apakah pengguna ditemukan dan password benar
        if (!$pengguna || !Hash::check($password, $pengguna->password)) {
            return back()
                ->withInput()
                ->with('error', 'Username atau password salah');
        }

        // Cek apakah status pengguna aktif
        if (!$pengguna->isActive()) {
            return back()
                ->with('error', 'Akun Anda tidak aktif. Silahkan hubungi administrator');
        }

        // Simpan session login
        session([
            'pengguna_id' => $pengguna->id,
            'pengguna_nama' => $pengguna->nama,
            'pengguna_username' => $pengguna->username,
            'pengguna_role' => $pengguna->role,
        ]);

        // Catat log aktivitas login
        LogAktivitas::create([
            'pengguna_id' => $pengguna->id,
            'aktivitas' => ucfirst($pengguna->role) . ' melakukan login ke sistem',
        ]);

        // Redirect berdasarkan role
        return redirect()->route('dashboard')
            ->with('success', 'Login berhasil. Selamat datang ' . $pengguna->nama);
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        // Ambil data pengguna sebelum logout
        $penggunaId = session('pengguna_id');
        $penggunaNama = session('pengguna_nama');
        $penggunaRole = session('pengguna_role');

        // Hapus session
        $request->session()->flush();
        // Clear cookies
        $request->session()->invalidate();

        // Catat log aktivitas logout jika ada pengguna
        if ($penggunaId) {
            LogAktivitas::create([
                'pengguna_id' => $penggunaId,
                'aktivitas' => ucfirst($penggunaRole) . ' (' . $penggunaNama . ') melakukan logout dari sistem',
            ]);
        }

        return redirect()->route('login')
            ->with('success', 'Anda telah logout');
    }

    /**
     * Redirect ke dashboard sesuai role
     */
    public function dashboard()
    {
        $role = session('pengguna_role');

        return match ($role) {
            'admin' => redirect('/admin/dashboard'),
            'petugas' => redirect('/petugas/dashboard'),
            'peminjam' => redirect('/peminjam/dashboard'),
            default => redirect()->route('login')->with('error', 'Role tidak valid'),
        };
    }
}
