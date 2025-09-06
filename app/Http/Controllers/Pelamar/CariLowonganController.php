<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Services\JobRecommendationService; // Pastikan ini benar dan file ada di app/Services/JobRecommendationService.php
use App\Models\Pelamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CariLowonganController extends Controller
{
    protected $jobRecommendationService;

    public function __construct(JobRecommendationService $jobRecommendationService)
    {
        $this->jobRecommendationService = $jobRecommendationService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $pelamar = $user->pelamar()->withDefault()->first();

        $jadwalWawancara = collect();
        if ($pelamar && $pelamar->exists) { 
            $jadwalWawancara = $pelamar->lamaran()
                ->where('status_lamaran', 'Wawancara')
                ->with('wawancara', 'lowongan')
                ->get()
                ->pluck('wawancara')
                ->filter()
                ->sortBy('tanggal_wawancara');
        }

        $keyword = $request->input('keyword');
   
        $showRecommended = $request->has('rekomendasi') && $request->input('rekomendasi') === 'true';

        $lowongans = collect(); 
        $recommendedJobs = []; 

        if ($showRecommended) {
            $isProfileCompleteForRecommendation = $pelamar->exists &&
                $pelamar->pendidikan_tingkat &&
                $pelamar->jurusan &&
                $pelamar->tahun_pengalaman !== null && 
                is_array($pelamar->keahlian) && count($pelamar->keahlian) > 0 && 
                $pelamar->kota_domisili;

            if ($isProfileCompleteForRecommendation) {
                $recommendedJobsData = $this->jobRecommendationService->recommendJobs($pelamar);
                $lowonganIds = array_map(function ($rec) {
                    return $rec['lowongan']->id_lowongan;
                }, $recommendedJobsData);

                if (!empty($lowonganIds)) {
                    $lowongans = Lowongan::whereIn('id_lowongan', $lowonganIds)
                        ->with('hr')
                        ->where('tanggal_ditutup', '>=', Carbon::now()) 
                        ->orderByRaw('FIELD(id_lowongan, ' . implode(',', $lowonganIds) . ')') 
                        ->paginate(9);
                } else {
                    $lowongans = collect(); 
                }

                foreach ($recommendedJobsData as $rec) {
                    $recommendedJobs[$rec['lowongan']->id_lowongan] = $rec['score'];
                }

                if ($lowongans->isEmpty() && !empty($lowonganIds)) {
                    session()->flash('info', 'Tidak ada lowongan yang direkomendasikan saat ini yang masih aktif. Coba perbarui profil Anda atau cari lowongan umum.');
                } elseif ($lowongans->isEmpty() && empty($lowonganIds)) {
                    session()->flash('info', 'Sistem tidak dapat menemukan rekomendasi berdasarkan profil Anda. Coba perbarui profil Anda atau cari lowongan umum.');
                }


            } else {
                session()->flash('warning', 'Profil Anda belum lengkap. Silakan lengkapi profil Anda untuk mendapatkan rekomendasi lowongan yang akurat.');
                $query = Lowongan::with('hr')
                    ->where('tanggal_ditutup', '>=', Carbon::now());

                if ($keyword) {
                    $query->where(function ($q) use ($keyword) {
                        $q->where('nama_posisi', 'like', '%' . $keyword . '%')
                            ->orWhere('deskripsi_posisi', 'like', '%' . $keyword . '%')
                            ->orWhere('kualifikasi', 'like', '%' . $keyword . '%')
                            ->orWhereHas('hr', function ($q) use ($keyword) {
                                $q->where('nama_hr', 'like', '%' . $keyword . '%');
                            });
                    });
                }
                $lowongans = $query->latest('tanggal_dibuka')->paginate(9);
            }
        } else {
            $query = Lowongan::with('hr')
                ->where('tanggal_ditutup', '>=', Carbon::now());

            if ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_posisi', 'like', '%' . $keyword . '%')
                        ->orWhere('deskripsi_posisi', 'like', '%' . $keyword . '%')
                        ->orWhere('kualifikasi', 'like', '%' . $keyword . '%')
                        ->orWhereHas('hr', function ($q) use ($keyword) {
                            $q->where('nama_hr', 'like', '%' . $keyword . '%');
                        });
                });
            }
            $lowongans = $query->latest('tanggal_dibuka')->paginate(9);
        }

        $lamaranStatus = [];
        if ($pelamar && $pelamar->exists && $lowongans->isNotEmpty()) {
            $lamaranList = $pelamar->lamaran()->whereIn('id_lowongan', $lowongans->pluck('id_lowongan'))->get()->keyBy('id_lowongan');
            foreach ($lowongans as $lowongan) {
                if ($lamaranList->has($lowongan->id_lowongan)) {
                    $lamaranStatus[$lowongan->id_lowongan] = $lamaranList[$lowongan->id_lowongan];
                }
            }
        }

        return view('pelamar.cari_lowongan', compact('user', 'pelamar', 'lowongans', 'keyword', 'lamaranStatus', 'jadwalWawancara', 'showRecommended', 'recommendedJobs'));
    }

    public function show($id)
    {
        $user = Auth::user();
        $pelamar = Pelamar::where('id_users', $user->id_users)->first();
        $lowongan = Lowongan::with('hr')->findOrFail($id);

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

        $sudahMelamar = false;
        if ($pelamar) {
            $sudahMelamar = $lowongan->lamaran()->where('id_pelamar', $pelamar->id_pelamar)->exists();
        }

        return view('pelamar.detail_lowongan', compact('user', 'pelamar', 'lowongan', 'sudahMelamar', 'jadwalWawancara'));
    }
}