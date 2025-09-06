<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pelamar; // Pastikan ini di-import
use App\Models\Wawancara; // Pastikan ini di-import

class PelamarWawancaraController extends Controller
{
    /**
     * Menampilkan daftar wawancara untuk pelamar yang sedang login.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();
        $pelamar = $user->pelamar; 

        $jadwalWawancara = collect();
        if ($pelamar) {
            $jadwalWawancara = Lamaran::where('id_pelamar', $pelamar->id_pelamar)
                                      ->where('status_lamaran', 'Wawancara')
                                      ->with(['wawancara', 'lowongan.hr']) 
                                      ->get()
                                      ->pluck('wawancara') 
                                      ->filter() 
                                      ->sortBy('tanggal_wawancara'); 
        }

    
        $notifikasiWawancaraNavbar = $jadwalWawancara->count(); 

        return view('pelamar.wawancara_saya', compact('user', 'pelamar', 'jadwalWawancara', 'notifikasiWawancaraNavbar'));
    }
}