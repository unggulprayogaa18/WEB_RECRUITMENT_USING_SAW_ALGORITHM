<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Dokumen;
use App\Models\Pelamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // Untuk upload file
use Carbon\Carbon; // Untuk notifikasi di navbar

class DokumenController extends Controller
{
    /**
     * Menampilkan daftar dokumen pelamar.
     */
    public function index()
    {
        $user = Auth::user();
        $pelamar = Pelamar::where('id_users', $user->id_users)->first();

        $dokumens = collect();
        if ($pelamar) {
            $dokumens = Dokumen::where('id_pelamar', $pelamar->id_pelamar)->get();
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

        return view('pelamar.dokumen', compact('user', 'pelamar', 'dokumens', 'jadwalWawancara'));
    }

    /**
     * Menyimpan dokumen yang diunggah.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $pelamar = Pelamar::where('id_users', $user->id_users)->first();

        if (!$pelamar) {
            return redirect()->back()->with('error', 'Profil pelamar tidak ditemukan.');
        }

        $request->validate([
            'nama_dokumen' => 'required|string|max:255',
            'file_dokumen' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048', 
        ]);

        $path = $request->file('file_dokumen')->store('public/dokumen_pelamar');

        Dokumen::create([
            'id_pelamar' => $pelamar->id_pelamar,
            'nama_dokumen' => $request->nama_dokumen,
            'path_dokumen' => Storage::url($path), 
            'status_validasi' => 'Pending', 
        ]);

        return redirect()->route('pelamar.dokumen.index')->with('success', 'Dokumen berhasil diunggah!');
    }

    /**
     * Menghapus dokumen.
     */
    public function destroy(Dokumen $dokuman) // Gunakan parameter model binding
    {
        $user = Auth::user();
        $pelamar = Pelamar::where('id_users', $user->id_users)->first();

        if (!$pelamar || $dokuman->id_pelamar !== $pelamar->id_pelamar) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk menghapus dokumen ini.');
        }

        Storage::delete(str_replace('/storage', 'public', $dokuman->path_dokumen));

        $dokuman->delete();

        return redirect()->route('pelamar.dokumen.index')->with('success', 'Dokumen berhasil dihapus!');
    }
}