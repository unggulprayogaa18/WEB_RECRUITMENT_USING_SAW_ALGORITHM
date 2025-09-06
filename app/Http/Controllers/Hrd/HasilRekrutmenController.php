<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Pastikan ini di-import

class HasilRekrutmenController extends Controller
{
    /**
     * Menampilkan halaman hasil rekrutmen.
     */
    public function index()
    {
        $user = Auth::user();
        $hrd = $user->hrd;

        // UBAH QUERY: Ambil data dengan status 'wawancara' DAN 'diterima'
        $daftarLamaran = Lamaran::with(['pelamar', 'lowongan'])
            ->whereIn('status_lamaran', ['wawancara', 'diterima']) // Menggunakan whereIn
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('hrd.hasil_rekrutmen', compact('daftarLamaran', 'user', 'hrd'));
    }

    /**
     * Metode baru untuk memperbarui status lamaran.
     */
    public function updateStatus(Request $request, Lamaran $lamaran)
    {
        // Validasi input
        $request->validate([
            'status' => 'required|in:diterima,ditolak',
        ]);

        // Update status lamaran
        $lamaran->status_lamaran = $request->status;
        $lamaran->save();

        // Redirect kembali dengan pesan sukses
        return redirect()->route('hrd.laporan.index')->with('success', 'Status pelamar berhasil diperbarui.');
    }
}