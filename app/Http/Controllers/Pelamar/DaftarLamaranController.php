<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\Pelamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DaftarLamaranController extends Controller
{
    /**
     * Menampilkan halaman "Lamaran Saya".
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();
        $pelamar = Pelamar::where('id_users', $user->id_users)->first();

        $lamarans = collect();
        if ($pelamar) {
            $lamarans = Lamaran::where('id_pelamar', $pelamar->id_pelamar)
                               ->with('lowongan.hr') 
                               ->orderBy('tanggal_lamaran', 'desc')
                               ->get();
        }

        $jadwalWawancara = collect();
        if ($pelamar) {
            $jadwalWawancara = $pelamar->lamaran()
                                       ->where('status_lamaran', 'Wawancara')
                                       ->with('wawancara', 'lowongan') 
                                       ->get()
                                       ->pluck('wawancara') 
                                       ->filter() 
                                       ->sortBy('tanggal_wawancara'); 
        }

        // Kirim data ke view yang sama seperti sebelumnya
        return view('pelamar.daftar_lamaran', compact('user', 'pelamar', 'lamarans', 'jadwalWawancara'));
    }

    /**
     * Menghapus (membatalkan) lamaran.
     *
     * @param  int  $id_lamaran
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id_lamaran)
    {
        $lamaran = Lamaran::where('id_lamaran', $id_lamaran)
                          ->where('id_pelamar', Auth::user()->pelamar->id_pelamar)
                          ->firstOrFail();

        $lamaran->delete();

        return redirect()->route('pelamar.lamaran.index')->with('success', 'Lamaran berhasil dibatalkan.');
    }
}