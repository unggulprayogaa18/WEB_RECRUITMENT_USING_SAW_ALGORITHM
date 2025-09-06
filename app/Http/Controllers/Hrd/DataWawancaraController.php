<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Wawancara;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB; // Tambahkan import DB facade

class DataWawancaraController extends Controller
{
    /**
     * Menampilkan daftar semua jadwal wawancara.
     */
    public function index()
    {
        $wawancaras = Wawancara::with('lamaran.pelamar.user', 'lamaran.lowongan')
            ->whereHas('lamaran.lowongan', function ($query) {
                $query->where('id_hr', auth()->user()->hrd->id_hr);
            })
            ->orderBy('tanggal_wawancara', 'desc')
            ->paginate(9);

        return view('hrd.data_wawancara', compact('wawancaras'));
    }

    /**
     * Memperbarui detail jadwal wawancara.
     * (Menggantikan updateHasil, jadi akan dipanggil oleh PATCH /hrd/wawancara/{wawancara})
     */
    public function update(Request $request, Wawancara $wawancara)
    {
        // Otorisasi
        if ($wawancara->lamaran->lowongan->id_hr !== auth()->user()->hrd->id_hr) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validatedData = $request->validate([
            'tanggal_wawancara' => 'required|date', 
            'metode_wawancara' => ['required', 'string', Rule::in(['online', 'offline'])],
            'lokasi' => 'nullable|string', 
            'status_wawancara' => ['required', 'string', Rule::in(['dijadwalkan', 'selesai', 'dibatalkan', 'ditunda'])], 
            'deskripsi' => 'nullable|string', 
        ]);

        if ($validatedData['metode_wawancara'] === 'online' && empty($validatedData['lokasi'])) {
            return response()->json(['errors' => ['lokasi' => ['Link wawancara wajib diisi untuk metode online.']]], 422);
        }
        if ($validatedData['metode_wawancara'] === 'offline' && empty($validatedData['lokasi'])) {
            return response()->json(['errors' => ['lokasi' => ['Lokasi fisik wajib diisi untuk metode offline.']]], 422);
        }

        DB::beginTransaction();
        try {
            $wawancara->update($validatedData);

            if ($validatedData['status_wawancara'] === 'dibatalkan') {
                $wawancara->lamaran->update(['status_lamaran' => 'Diajukan']);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Jadwal wawancara berhasil diperbarui.',
                'wawancara' => $wawancara->fresh()
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui wawancara: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Menghapus jadwal wawancara dan mengembalikan status lamaran ke 'Diajukan'.
     */
    public function destroy(Wawancara $wawancara)
    {
        // Otorisasi
        if ($wawancara->lamaran->lowongan->id_hr !== auth()->user()->hrd->id_hr) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        DB::beginTransaction();
        try {
            $lamaran = $wawancara->lamaran;

            $wawancara->delete();

            $lamaran->update(['status_lamaran' => 'Diajukan']);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Jadwal wawancara berhasil dihapus dan status lamaran dikembalikan ke Diajukan.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal menghapus wawancara: ' . $e->getMessage()], 500);
        }
    }
}