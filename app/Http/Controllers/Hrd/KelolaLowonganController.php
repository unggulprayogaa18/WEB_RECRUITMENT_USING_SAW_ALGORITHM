<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Services\JobRecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule; // Import Rule untuk validasi in:

class KelolaLowonganController extends Controller
{
    protected $jobRecommendationService;

    public function __construct(JobRecommendationService $jobRecommendationService)
    {
        $this->jobRecommendationService = $jobRecommendationService;
    }
    /**
     * Menampilkan halaman utama dengan daftar lowongan.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $hrd = $user->hrd;

        $status = $request->query('status');

        $query = Lowongan::where('id_hr', $hrd->id_hr)
            ->withCount('lamaran');

        if ($status == 'aktif') {
            $query->where('tanggal_ditutup', '>=', now());
        } elseif ($status == 'ditutup') {
            $query->where('tanggal_ditutup', '<', now());
        }

        $lowongans = $query->latest()->paginate(9);

        return view('hrd.kelola_lowongan', compact('user', 'hrd', 'lowongans', 'status'));
    }

    /**
     * Menampilkan daftar pelamar untuk lowongan tertentu.
     */
    public function lihatPelamar(Lowongan $lowongan, Request $request)
    {
       
        if ($lowongan->id_hr !== Auth::user()->hrd->id_hr) {
            abort(403, 'Akses Ditolak.');
        }

        $showRecommended = $request->has('rekomendasi') && $request->input('rekomendasi') === 'true';
        $recommendedScores = []; 
        $incompleteProfiles = []; 


        $query = $lowongan->lamaran()->with(['pelamar.user', 'pelamar.dokumen']);

        if ($showRecommended) {
            $allLamarans = $query->get();
            $scoredLamarans = collect();

            foreach ($allLamarans as $lamaran) {
                $pelamar = $lamaran->pelamar;

          
                $isProfileComplete = $pelamar && $pelamar->exists &&
                    $pelamar->pendidikan_tingkat &&
                    $pelamar->jurusan &&
                    $pelamar->tahun_pengalaman !== null &&
                    is_array($pelamar->keahlian) && count($pelamar->keahlian) > 0 &&
                    $pelamar->kota_domisili &&
                    $pelamar->tanggal_lahir; 

                if ($isProfileComplete) {
               
                    $scoreData = $this->jobRecommendationService->calculateScoreForApplication($lamaran);
                    if ($scoreData && $scoreData['score'] > 0) { 
                        $lamaran->saw_score = $scoreData['score'];
                        $scoredLamarans->push($lamaran);
                    } else {
                     
                        $lamaran->saw_score = 0; 
                        $scoredLamarans->push($lamaran); 
                    }
                } else {
                  
                    $incompleteProfiles[$pelamar->id_pelamar] = true;
                    $lamaran->saw_score = 0; 
                    $scoredLamarans->push($lamaran); 
                }
            }

          
            $sortedLamarans = $scoredLamarans->sortByDesc('saw_score');

           
            $page = $request->get('page', 1);
            $perPage = 10;
            $paginatedLamarans = new \Illuminate\Pagination\LengthAwarePaginator(
                $sortedLamarans->forPage($page, $perPage),
                $scoredLamarans->count(), 
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            $lamarans = $paginatedLamarans;

         
            foreach ($sortedLamarans as $lamaranItem) {
                if ($lamaranItem->saw_score > 0) { 
                    $recommendedScores[$lamaranItem->id_lamaran] = $lamaranItem->saw_score;
                }
            }

            if (!empty($incompleteProfiles)) {
                session()->now('warning', 'Beberapa pelamar memiliki profil yang belum lengkap sehingga skor rekomendasi mereka mungkin tidak akurat atau 0.');
            }

        } else {
            $lamarans = $query->latest('tanggal_lamaran')->paginate(10);
        }

        return view('hrd.detail_lamaran', compact('lowongan', 'lamarans', 'showRecommended', 'recommendedScores'));
    }

    /**
     * Memperbarui status lamaran (misal: diterima, ditolak).
     */
    public function updateStatusLamaran(Request $request, Lamaran $lamaran)
    {
        if ($lamaran->lowongan->id_hr !== auth()->user()->hrd->id_hr) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
            }
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:diterima,ditolak',
        ]);

        $lamaran->update(['status_lamaran' => $validated['status']]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Status lamaran berhasil diubah menjadi ' . $validated['status'],
                'lamaran' => $lamaran->fresh()
            ]);
        }

        return redirect()->back()->with('success', 'Status lamaran berhasil diubah menjadi ' . $validated['status']);
    }

    /**
     * Menyimpan lowongan baru dari form modal.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_posisi' => 'required|string|max:255',
            'deskripsi_posisi' => 'required|string',
            'kualifikasi' => 'required|string',
            'tanggal_dibuka' => 'required|date',
            'tanggal_ditutup' => 'required|date|after_or_equal:tanggal_dibuka',
            'kuotaPendaftaran' => 'required|integer|min:1',

            'min_pendidikan_tingkat' => ['nullable', 'string', Rule::in(['SMA', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3'])],
            'jurusan_relevan' => 'nullable|string', 
            'min_pengalaman_tahun' => 'nullable|integer|min:0',
            'keahlian_dibutuhkan' => 'nullable|string', 
            'lokasi_kerja' => 'nullable|string|max:255',
            'min_usia' => 'nullable|integer|min:0',
            'max_usia' => 'nullable|integer|min:0|gte:min_usia',
            'persyaratan_jenis_kelamin' => ['nullable', 'string', Rule::in(['Laki-laki', 'Perempuan'])],
            'rentang_gaji_min' => 'nullable|numeric|min:0',
            'rentang_gaji_max' => 'nullable|numeric|min:0|gte:rentang_gaji_min',
        ]);

        $hrd = Auth::user()->hrd;

        $validatedData['jurusan_relevan'] = isset($validatedData['jurusan_relevan'])
            ? array_filter(array_map('trim', explode(',', $validatedData['jurusan_relevan'])))
            : [];

        $validatedData['keahlian_dibutuhkan'] = isset($validatedData['keahlian_dibutuhkan'])
            ? array_filter(array_map('trim', explode(',', $validatedData['keahlian_dibutuhkan'])))
            : [];

        Lowongan::create(array_merge($validatedData, ['id_hr' => $hrd->id_hr]));

        return redirect()->route('hrd.lowongan.index')->with('success', 'Lowongan baru berhasil dibuat.');
    }

    /**
     * Memperbarui data lowongan dari form modal.
     */
    public function update(Request $request, Lowongan $lowongan)
    {
        if ($lowongan->id_hr !== Auth::user()->hrd->id_hr) {
            abort(403, 'Unauthorized action.');
        }

        $validatedData = $request->validate([
            'nama_posisi' => 'required|string|max:255',
            'deskripsi_posisi' => 'required|string',
            'kualifikasi' => 'required|string',
            'tanggal_dibuka' => 'required|date',
            'tanggal_ditutup' => 'required|date|after_or_equal:tanggal_dibuka',
            'kuotaPendaftaran' => 'required|integer|min:1',

            'min_pendidikan_tingkat' => ['nullable', 'string', Rule::in(['SMA', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3'])],
            'jurusan_relevan' => 'nullable|string',
            'min_pengalaman_tahun' => 'nullable|integer|min:0',
            'keahlian_dibutuhkan' => 'nullable|string',
            'lokasi_kerja' => 'nullable|string|max:255',
            'min_usia' => 'nullable|integer|min:0',
            'max_usia' => 'nullable|integer|min:0|gte:min_usia',
            'persyaratan_jenis_kelamin' => ['nullable', 'string', Rule::in(['Laki-laki', 'Perempuan'])],
            'rentang_gaji_min' => 'nullable|numeric|min:0',
            'rentang_gaji_max' => 'nullable|numeric|min:0|gte:rentang_gaji_min',
        ]);

        $validatedData['jurusan_relevan'] = isset($validatedData['jurusan_relevan'])
            ? array_filter(array_map('trim', explode(',', $validatedData['jurusan_relevan'])))
            : [];

        $validatedData['keahlian_dibutuhkan'] = isset($validatedData['keahlian_dibutuhkan'])
            ? array_filter(array_map('trim', explode(',', $validatedData['keahlian_dibutuhkan'])))
            : [];

        $lowongan->update($validatedData);

        return redirect()->route('hrd.lowongan.index')->with('success', 'Lowongan berhasil diperbarui.');
    }

    /**
     * Menghapus lowongan.
     */
    public function destroy(Lowongan $lowongan)
    {
        if ($lowongan->id_hr !== Auth::user()->hrd->id_hr) {
            abort(403, 'Unauthorized action.');
        }

        $lowongan->delete();

        return redirect()->route('hrd.lowongan.index')->with('success', 'Lowongan berhasil dihapus.');
    }
}