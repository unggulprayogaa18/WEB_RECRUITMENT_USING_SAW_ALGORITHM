<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\Pelamar;
use App\Models\Dokumen; // Masih perlu untuk mengambil dokumen yang tersedia
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class LamaranController extends Controller
{
    /**
     * Menampilkan daftar lamaran saya.
     */
    public function index()
    {
        $user = Auth::user();
        $pelamar = Pelamar::where('id_users', $user->id_users)->first();
        $lamarans = collect();
        if ($pelamar) {
            $lamarans = Lamaran::where('id_pelamar', $pelamar->id_pelamar)
                               ->with('lowongan')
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

       return redirect()->route('pelamar.dashboard')->with('success', 'Lamaran Anda berhasil diajukan!');
    }

    /**
     * Menampilkan form untuk proses melamar lowongan.
     */
   public function createApplication($id_lowongan)
    {
        $user = Auth::user();
        $pelamar = Pelamar::where('id_users', $user->id_users)->first();

        if (!$pelamar) {
            return redirect()->route('pelamar.profile.index')->with('error', 'Lengkapi profil Anda sebelum melamar.');
        }

        try {
            $lowongan = Lowongan::with('hr')->findOrFail($id_lowongan);
        } catch (ModelNotFoundException $e) {
            return redirect()->route('pelamar.cari_lowongan')->with('error', 'Lowongan yang Anda cari tidak ditemukan atau tidak lagi tersedia.');
        }

        $sudahMelamar = Lamaran::where('id_pelamar', $pelamar->id_pelamar)
                                ->where('id_lowongan', $id_lowongan)
                                ->exists();

        if ($sudahMelamar) {
            return redirect()->route('pelamar.lamaran.index')->with('info', 'Anda sudah melamar posisi ini.');
        }

        $dokumensTersedia = Dokumen::where('id_pelamar', $pelamar->id_pelamar)
                                    ->whereIn('status_validasi', ['Valid', 'Revisi'])
                                    ->get();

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

        return view('pelamar.apply', compact('user', 'pelamar', 'lowongan', 'dokumensTersedia', 'jadwalWawancara'));
    }


    /**
     * Menyimpan data lamaran baru dari form proses lamaran.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $pelamar = Pelamar::where('id_users', $user->id_users)->first();

        if (!$pelamar) {
            return redirect()->back()->with('error', 'Profil pelamar tidak ditemukan.');
        }

        $request->validate([
            'id_lowongan' => 'required|exists:lowongan,id_lowongan',
        ]);

        $lowongan = Lowongan::findOrFail($request->id_lowongan);

        $sudahMelamar = Lamaran::where('id_pelamar', $pelamar->id_pelamar)
                                ->where('id_lowongan', $request->id_lowongan)
                                ->exists();

        if ($sudahMelamar) {
            return redirect()->route('pelamar.lamaran.index')->with('info', 'Anda sudah melamar posisi ini.');
        }

        Lamaran::create([
            'id_pelamar' => $pelamar->id_pelamar,
            'id_lowongan' => $lowongan->id_lowongan,
            'tanggal_lamaran' => Carbon::now(),
            'status_lamaran' => 'Diajukan', 
            'kualifikasi' => $lowongan->kualifikasi, 
            'batas_lamaran' => $lowongan->tanggal_ditutup, 
        ]);

        $lowongan->increment('jumlahPendaftaranSaatIni');

        return redirect()->route('pelamar.lamaran.index')->with('success', 'Lamaran Anda berhasil diajukan!');
    }

    public function show(Lamaran $lamaran)
    {
        if ($lamaran->id_pelamar !== Auth::user()->pelamar->id_pelamar) {
            abort(403); // Unauthorized
        }

        $user = Auth::user();
        $pelamar = $user->pelamar;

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

        return view('pelamar.show', compact('user', 'pelamar', 'lamaran', 'jadwalWawancara'));
    }

    public function destroy(Lamaran $lamaran)
    {
        if ($lamaran->id_pelamar !== Auth::user()->pelamar->id_pelamar) {
            abort(403); 
        }

        $lamaran->delete();

        return redirect()->route('pelamar.lamaran.index')->with('success', 'Lamaran berhasil dihapus.');
    }
}