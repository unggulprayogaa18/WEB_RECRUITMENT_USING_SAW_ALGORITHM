<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\Wawancara;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WawancaraController extends Controller
{
    /**
     * Menampilkan halaman daftar semua wawancara yang telah dijadwalkan.
     */
    public function index()
    {
        $user = Auth::user();
        $wawancaras = Wawancara::with(['lamaran.pelamar', 'lamaran.lowongan'])
            ->whereHas('lamaran.lowongan', function ($query) use ($user) {
                $query->where('id_hr', $user->hrd->id_hr);
            })
            ->latest('tanggal_wawancara')
            ->paginate(10);

        return view('hrd.jadwal_wawancara', compact('user', 'wawancaras'));
    }

    /**
     * Menyimpan jadwal wawancara baru dan mengubah status lamaran.
     */
    public function store(Request $request, Lamaran $lamaran)
    {
        // Otorisasi
        if ($lamaran->lowongan->id_hr !== auth()->user()->hrd->id_hr) {
            abort(403);
        }

        $request->validate([
            'tanggal_wawancara' => 'required|date',
            'metode_wawancara' => 'required|string',
            'lokasi_wawancara' => 'required|string', 
            'deskripsi_wawancara' => 'nullable|string', 
        ]);

        $wawancara = Wawancara::create([
            'id_lamaran' => $lamaran->id_lamaran,
            'tanggal_wawancara' => $request->tanggal_wawancara,
            'metode_wawancara' => $request->metode_wawancara,
            'lokasi' => $request->lokasi_wawancara, 
            'deskripsi' => $request->deskripsi_wawancara, 
            'status_wawancara' => 'dijadwalkan'
        ]);

        $lamaran->update(['status_lamaran' => 'wawancara']);

        return response()->json([
            'success' => true,
            'message' => 'Jadwal wawancara berhasil dibuat!',
            'wawancara' => $wawancara->load('lamaran.pelamar', 'lamaran.lowongan')
        ]);
    }
}