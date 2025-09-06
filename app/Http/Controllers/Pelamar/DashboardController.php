<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\Wawancara;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard untuk pelamar.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();
        $pelamar = $user->pelamar;

        // Inisialisasi data default
        $lamaranStats = [
            'total' => 0,
            'diproses' => 0,
            'wawancara' => 0,
            'ditolak' => 0,
        ];
        $aktivitasTerbaru = collect();
        $jadwalWawancara = collect();

        if ($pelamar) {
            $lamarans = Lamaran::where('id_pelamar', $pelamar->id_pelamar)
                ->with('lowongan', 'wawancara') // Eager load relasi
                ->latest('tanggal_lamaran')
                ->get();

            $lamaranStats['total'] = $lamarans->count();
            $lamaranStats['diproses'] = $lamarans->where('status_lamaran', 'Diproses')->count();
            $lamaranStats['ditolak'] = $lamarans->where('status_lamaran', 'Ditolak')->count();

            $jadwalWawancara = Wawancara::whereIn('id_lamaran', $lamarans->pluck('id_lamaran'))
                ->where('tanggal_wawancara', '>=', now())
                ->orderBy('tanggal_wawancara', 'asc')
                ->get();

            $lamaranStats['wawancara'] = $jadwalWawancara->count();

            $aktivitasTerbaru = $lamarans->take(5);
        }

        return view('pelamar.dashboard', [
            'user' => $user,
            'pelamar' => $pelamar,
            'lamaranStats' => (object) $lamaranStats,
            'aktivitasTerbaru' => $aktivitasTerbaru,
            'jadwalWawancara' => $jadwalWawancara,
        ]);
    }
}
