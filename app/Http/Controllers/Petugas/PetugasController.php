<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PetugasController extends Controller
{
    /**
     * Display dashboard petugas
     */
    public function dashboard()
    {
        // Check if user is authenticated via session
        if (!session('pengguna_id')) {
            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu');
        }

        // Hitung ringkasan status peminjaman untuk dashboard petugas
        $peminjamanMenunggu = Peminjaman::where('status', 'menunggu')->count();
        $peminjamanDisetujui = Peminjaman::where('status', 'disetujui')->count();
        $peminjamanDitolak = Peminjaman::where('status', 'ditolak')->count();
        $peminjamanDikembalikan = Peminjaman::where('status', 'dikembalikan')->count();

        return view('petugas.dashboard', compact(
            'peminjamanMenunggu',
            'peminjamanDisetujui',
            'peminjamanDitolak',
            'peminjamanDikembalikan',
        ));
    }

    /**
     * Display list peminjaman menunggu approval
     */
    public function indexPeminjamanMenunggu()
    {
        $peminjaman = Peminjaman::where('status', 'menunggu')
            ->with(['pengguna', 'alat.kategori'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('petugas.peminjaman.menunggu', compact('peminjaman'));
    }

    /**
     * Show approval form untuk peminjaman tertentu
     */
    public function showApprovalForm(Peminjaman $peminjaman)
    {
        // Cek apakah status masih menunggu
        if ($peminjaman->status !== 'menunggu') {
            return redirect()->route('petugas.peminjaman.menunggu')
                ->with('error', 'Peminjaman ini sudah diproses sebelumnya.');
        }

        $peminjaman->load(['pengguna', 'alat.kategori']);

        return view('petugas.peminjaman.approval', compact('peminjaman'));
    }

    /**
     * Approve peminjaman
     */
    public function approve(Request $request, Peminjaman $peminjaman)
    {
        // Cek apakah status masih menunggu
        if ($peminjaman->status !== 'menunggu') {
            return redirect()->route('petugas.peminjaman.menunggu')
                ->with('error', 'Peminjaman ini sudah diproses sebelumnya.');
        }

        try {
            DB::beginTransaction();

            // Update status peminjaman
            $peminjaman->update(['status' => 'disetujui']);

            // Log aktivitas approve peminjaman
            LogAktivitas::create([
                'pengguna_id' => session('pengguna_id'),
                'aktivitas' => 'Petugas menyetujui peminjaman ID #' . $peminjaman->id . ' oleh ' . $peminjaman->pengguna->nama,
            ]);

            // Kurangi stok alat
            $alat = $peminjaman->alat;
            if ($alat->stok < 1) {
                DB::rollBack();
                return back()->with('error', 'Stok alat tidak mencukupi.');
            }

            $alat->decrement('stok');

            DB::commit();

            return redirect()->route('petugas.peminjaman.menunggu')
                ->with('success', 'Peminjaman berhasil disetujui. Stok alat berkurang.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Reject peminjaman
     */
    public function reject(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'alasan' => 'required|string|max:500',
        ], [
            'alasan.required' => 'Alasan penolakan wajib diisi.',
            'alasan.max' => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        // Cek apakah status masih menunggu
        if ($peminjaman->status !== 'menunggu') {
            return redirect()->route('petugas.peminjaman.menunggu')
                ->with('error', 'Peminjaman ini sudah diproses sebelumnya.');
        }

        try {
            DB::beginTransaction();

            // Update status peminjaman menjadi ditolak
            $peminjaman->update([
                'status' => 'ditolak',
                'catatan' => $request->alasan, // Pastikan migration sudah ditambahkan field catatan
            ]);

            // Log aktivitas reject peminjaman
            LogAktivitas::create([
                'pengguna_id' => session('pengguna_id'),
                'aktivitas' => 'Petugas menolak peminjaman ID #' . $peminjaman->id . ' oleh ' . $peminjaman->pengguna->nama,
            ]);

            DB::commit();

            return redirect()->route('petugas.peminjaman.menunggu')
                ->with('success', 'Peminjaman berhasil ditolak.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display list semua peminjaman (dengan filter status)
     */
    public function indexPeminjaman(Request $request)
    {
        $status = $request->query('status', 'disetujui');
        $validStatuses = ['menunggu', 'disetujui', 'ditolak', 'dikembalikan'];

        if (!in_array($status, $validStatuses)) {
            $status = 'disetujui';
        }

        $peminjaman = Peminjaman::where('status', $status)
            ->with(['pengguna', 'alat.kategori'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('petugas.peminjaman.index', compact('peminjaman', 'status', 'validStatuses'));
    }

    /**
     * Cetak / tampilkan laporan peminjaman yang bisa dicetak
     */
    public function laporan(Request $request)
    {
        $status = $request->query('status', null);
        $validStatuses = ['menunggu', 'disetujui', 'ditolak', 'dikembalikan'];

        $query = Peminjaman::with(['pengguna', 'alat.kategori']);

        if ($status && in_array($status, $validStatuses)) {
            $query->where('status', $status);
        }

        // Optional date range filter (tanggal_pinjam)
        if ($request->filled('from')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->query('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->query('to'));
        }

        $peminjaman = $query->orderBy('created_at', 'desc')->get();

        return view('petugas.peminjaman.laporan', compact('peminjaman', 'status'));
    }

    /**
     * Display list peminjaman yang siap dikembalikan (status disetujui)
     */
    public function indexPengembalian()
    {
        $peminjaman = Peminjaman::where('status', 'disetujui')
            ->with(['pengguna', 'alat.kategori'])
            ->orderBy('tanggal_kembali', 'asc')
            ->paginate(15);

        return view('petugas.pengembalian.index', compact('peminjaman'));
    }

    /**
     * Show form pengembalian alat
     */
    public function showPengembalianForm(Peminjaman $peminjaman)
    {
        // Check if peminjaman is already approved
        if ($peminjaman->status !== 'disetujui') {
            return redirect()->route('petugas.pengembalian.index')
                ->with('error', 'Peminjaman ini belum disetujui atau sudah dikembalikan.');
        }

        $peminjaman->load(['pengguna', 'alat.kategori']);

        // Hitung keterlambatan jika terlambat
        $tanggalHari = now()->toDateString();
        $keterlambatan = $peminjaman->calculateKeterlambatan($tanggalHari);

        // Default tarif denda per hari (Rp 10.000)
        $tarifPerHari = 10000;
        $denda = $keterlambatan > 0 ? $peminjaman->calculateDenda($tarifPerHari, $keterlambatan) : 0;

        return view('petugas.pengembalian.form', compact('peminjaman', 'keterlambatan', 'denda', 'tarifPerHari'));
    }

    /**
     * Process pengembalian alat
     */
    public function processPengembalian(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'tanggal_dikembalikan' => 'required|date',
            'kondisi_alat' => 'required|string|in:baik,rusak,hilang',
        ], [
            'tanggal_dikembalikan.required' => 'Tanggal pengembalian wajib diisi.',
            'kondisi_alat.required' => 'Kondisi alat wajib dipilih.',
        ]);

        // Check if peminjaman is already approved
        if ($peminjaman->status !== 'disetujui') {
            return redirect()->route('petugas.pengembalian.index')
                ->with('error', 'Peminjaman ini tidak bisa dikembalikan.');
        }

        try {
            DB::beginTransaction();

            // Calculate keterlambatan
            $keterlambatan = $peminjaman->calculateKeterlambatan($request->tanggal_dikembalikan);
            $tarifPerHari = 10000;
            $denda = $keterlambatan > 0 ? $peminjaman->calculateDenda($tarifPerHari, $keterlambatan) : 0;

            // Update peminjaman status
            $peminjaman->update([
                'status' => 'dikembalikan',
                'tanggal_dikembalikan' => $request->tanggal_dikembalikan,
                'hari_keterlambatan' => $keterlambatan,
                'denda' => $denda,
            ]);

            // Log aktivitas pengembalian
            LogAktivitas::create([
                'pengguna_id' => session('pengguna_id'),
                'aktivitas' => 'Petugas memproses pengembalian barang ID #' . $peminjaman->alat_id . ' dari ' . $peminjaman->pengguna->nama,
            ]);

            // Restore alat stok (add back)
            $alat = $peminjaman->alat;
            $alat->increment('stok');

            // Update kondisi alat jika rusak
            if ($request->kondisi_alat === 'rusak') {
                $alat->update(['kondisi' => 'diperbaiki']);
            } elseif ($request->kondisi_alat === 'hilang') {
                $alat->update(['kondisi' => 'hilang']);
            }

            DB::commit();

            $message = 'Pengembalian berhasil dicatat. ';
            if ($keterlambatan > 0) {
                $message .= "Denda keterlambatan: Rp " . number_format($denda, 0, ',', '.');
            }

            return redirect()->route('petugas.pengembalian.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
