<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\Pengguna;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $search = $request->input('search');

        $peminjaman = Peminjaman::with(['pengguna', 'alat.kategori'])
            ->when($status, function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->when($search, function ($query) use ($search) {
                return $query->where(function ($q) use ($search) {
                    $q->whereHas('pengguna', function ($q2) use ($search) {
                        $q2->where('nama', 'like', '%' . $search . '%')
                            ->orWhere('username', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('alat', function ($q2) use ($search) {
                        $q2->where('nama_alat', 'like', '%' . $search . '%');
                    })
                    ->orWhere('id', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('created_at')
            ->paginate(15);

        $statuses = [
            'menunggu' => 'Menunggu',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'dikembalikan' => 'Dikembalikan',
        ];
        return view('admin.peminjaman.index', compact('peminjaman', 'status', 'statuses', 'search'));
    }

    public function create()
    {
        $alat = Alat::all();
        $pengguna = Pengguna::all();
        return view('admin.peminjaman.create', compact('alat', 'pengguna'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pengguna_id' => 'required|exists:pengguna,id',
            'alat_id' => 'required|exists:alat,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'status' => 'required|in:menunggu,disetujui,ditolak,dikembalikan',
        ]);
        Peminjaman::create($validated);
        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $alat = Alat::all();
        $pengguna = Pengguna::all();
        return view('admin.peminjaman.edit', compact('peminjaman', 'alat', 'pengguna'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'pengguna_id' => 'required|exists:pengguna,id',
            'alat_id' => 'required|exists:alat,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'status' => 'required|in:menunggu,disetujui,ditolak,dikembalikan',
        ]);
        $peminjaman->update($validated);
        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman berhasil diupdate');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();
        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman berhasil dihapus');
    }
}
