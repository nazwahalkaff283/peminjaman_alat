<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $peminjaman = Peminjaman::with(['pengguna', 'alat.kategori'])
            ->where('status', 'dikembalikan')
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
            ->orderByDesc('tanggal_dikembalikan')
            ->paginate(15);
        return view('admin.pengembalian.index', compact('peminjaman', 'search'));
    }

    public function show(Peminjaman $peminjaman)
    {
        return view('admin.pengembalian.show', compact('peminjaman'));
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();
        return redirect()->route('admin.pengembalian.index')->with('success', 'Data pengembalian dihapus');
    }
}
