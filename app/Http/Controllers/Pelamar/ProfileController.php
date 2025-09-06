<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Pelamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil pelamar.
     */
    public function index()
    {
        $user = Auth::user();
        $pelamar = $user->pelamar ?? new Pelamar();

        $jadwalWawancara = collect();
        if ($user->pelamar) {
             $jadwalWawancara = $user->pelamar->lamaran()
                                      ->where('status_lamaran', 'Wawancara')
                                      ->with('wawancara', 'lowongan')
                                      ->get()
                                      ->pluck('wawancara')
                                      ->filter()
                                      ->sortBy('tanggal_wawancara');
        }

        return view('pelamar.profil', compact('user', 'pelamar', 'jadwalWawancara'));
    }

    /**
     * Memperbarui data profil pelamar.
     */
   /**
     * Memperbarui data profil pelamar.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $pelamar = Pelamar::firstOrNew(['id_users' => $user->id_users]);

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'nullable|string|digits:16',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'nullable|string|max:100',
            'jenis_kelamin' => ['nullable', Rule::in(['Laki-laki', 'Perempuan'])],
            'agama' => ['required', Rule::in(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'])],
            'nomor_tlp' => 'required|string|max:15',
            'kota_domisili' => 'nullable|string|max:100',
            'alamat' => 'required|string',
            'pendidikan_terakhir' => ['required', Rule::in(['SMA/SMK', 'D3', 'S1', 'S2', 'S3'])],
            'pendidikan_tingkat' => ['nullable', Rule::in(['SMA', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3'])],
            'jurusan' => 'nullable|string|max:100',
            'tahun_pengalaman' => 'nullable|integer|min:0',
            'keahlian' => 'nullable|string',
            'gaji_diharapkan' => 'nullable|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($pelamar->foto && Storage::disk('public')->exists($pelamar->foto)) {
                Storage::disk('public')->delete($pelamar->foto);
            }
            $path = $request->file('foto')->store('profil_photos', 'public');
            $pelamar->foto = $path;
        }

        $pelamar->nama_lengkap = $request->nama_lengkap;
        $pelamar->nik = $request->nik;
        $pelamar->tanggal_lahir = $request->tanggal_lahir;
        $pelamar->tempat_lahir = $request->tempat_lahir;
        $pelamar->jenis_kelamin = $request->jenis_kelamin;
        $pelamar->agama = $request->agama;
        $pelamar->nomor_tlp = $request->nomor_tlp;
        $pelamar->kota_domisili = $request->kota_domisili;
        $pelamar->alamat = $request->alamat;
        $pelamar->pendidikan_terakhir = $request->pendidikan_terakhir;
        $pelamar->pendidikan_tingkat = $request->pendidikan_tingkat;
        $pelamar->jurusan = $request->jurusan;
        $pelamar->tahun_pengalaman = $request->tahun_pengalaman;
        $pelamar->gaji_diharapkan = $request->gaji_diharapkan;

        if ($request->filled('keahlian')) {
            $pelamar->keahlian = array_map('trim', explode(',', $request->keahlian));
        } else {
            $pelamar->keahlian = []; 
        }

        $pelamar->save();

        return redirect()->route('pelamar.profil.index')->with('success', 'Profil berhasil diperbarui!');
    }
}
