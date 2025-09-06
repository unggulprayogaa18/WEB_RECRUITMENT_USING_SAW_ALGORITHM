<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Dokumen;
use App\Models\Pelamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ValidasiDokumenController extends Controller
{
    /**
     * Menampilkan halaman validasi dokumen.
     * Hanya pelamar yang punya dokumen berstatus 'pending' yang akan ditampilkan.
     */
    public function index()
    {
        $user = Auth::user();

        $pelamars = Pelamar::whereHas('dokumen', function ($query) {
                $query->where('status_validasi', 'pending');
            })
            ->with(['user', 'dokumen' => function ($query) {
                $query->where('status_validasi', 'pending');
            }])
            ->paginate(8); 

        return view('hrd.validasi_dokumen', compact('user', 'pelamars'));
    }

    /**
     * Memperbarui status sebuah dokumen.
     */
    public function updateStatus(Request $request, Dokumen $dokumen)
    {
        $request->validate([
            'status' => 'required|in:valid,revisi',
        ]);

        $dokumen->update([
            'status_validasi' => $request->status,
        ]);

        return back()->with('success', 'Status dokumen ' . $dokumen->nama_dokumen . ' berhasil diperbarui!');
    }
}