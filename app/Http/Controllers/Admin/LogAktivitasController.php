<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $name = $request->input('name');
        $desc = $request->input('desc');

        // Provide concise activity categories for the combo box and map to matching keywords
        $activityCategories = [
            'Meminjam' => ['meminjam', 'peminjaman'],
            'Pengembalian' => ['kembali', 'pengembalian', 'mengembalikan'],
            'Menolak' => ['tolak', 'menolak', 'ditolak'],
            'Setuju' => ['setuju', 'disetujui', 'approve', 'approved'],
            'Login' => ['login', 'masuk'],
            'Logout' => ['logout', 'keluar'],
            'Tambah' => ['tambah', 'created', 'create', 'menambahkan', 'ditambah'],
            'Hapus' => ['hapus', 'delete', 'deleted', 'menghapus'],
            'Edit' => ['edit', 'update', 'mengubah', 'diubah'],
            'Verifikasi' => ['verifikasi'],
        ];

        // Use the category labels for the select box
        $descriptions = array_keys($activityCategories);

        $logs = LogAktivitas::with('pengguna')
            ->when($name, function ($q) use ($name) {
                $q->whereHas('pengguna', function ($q2) use ($name) {
                    $q2->where('nama', 'like', '%' . $name . '%')
                       ->orWhere('username', 'like', '%' . $name . '%');
                });
            })
            ->when($desc, function ($q) use ($desc, $activityCategories) {
                // If a category is selected, match aktivitas text by keyword (case-insensitive where supported)
                if (isset($activityCategories[$desc])) {
                    $keywords = $activityCategories[$desc];
                    $q->where(function ($q2) use ($keywords) {
                        foreach ($keywords as $kw) {
                            $q2->orWhere('aktivitas', 'like', '%' . $kw . '%');
                        }
                    });
                } else {
                    // fallback to exact match if an unexpected value is passed
                    $q->where('aktivitas', $desc);
                }
            })
            ->when($dateFrom, function ($q) use ($dateFrom) {
                $q->whereDate('waktu', '>=', $dateFrom);
            })
            ->when($dateTo, function ($q) use ($dateTo) {
                $q->whereDate('waktu', '<=', $dateTo);
            })
            ->orderByDesc('waktu')
            ->paginate(20);

        return view('admin.log_aktivitas.index', compact('logs', 'dateFrom', 'dateTo', 'name', 'desc', 'descriptions'));
    }
}
