<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Hrd;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\Wawancara;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard untuk HRD.
     */
    public function index()
    {
        $user = Auth::user();
        $hrd = $user->hrd;

        if (!$hrd) {
            return redirect()->route('login')->with('error', 'Profil HRD tidak ditemukan.');
        }

        $lowonganIds = Lowongan::where('id_hr', $hrd->id_hr)->pluck('id_lowongan');

        $stats = [
            'lowongan_aktif' => Lowongan::where('id_hr', $hrd->id_hr)->where('tanggal_ditutup', '>=', now())->count(),
            'total_pelamar' => Lamaran::whereIn('id_lowongan', $lowonganIds)->distinct('id_pelamar')->count('id_pelamar'),
            'lamaran_baru' => Lamaran::whereIn('id_lowongan', $lowonganIds)->where('status_lamaran', 'Diajukan')->count(),
            'jadwal_wawancara' => Wawancara::whereHas('lamaran', function ($query) use ($lowonganIds) {
                $query->whereIn('id_lowongan', $lowonganIds);
            })->where('tanggal_wawancara', '>=', now())->count(),
        ];

        $lamaranTerbaru = Lamaran::whereIn('id_lowongan', $lowonganIds)
            ->with('pelamar.user', 'lowongan') 
            ->latest('tanggal_lamaran')
            ->take(5)
            ->get();

        $lowonganChartData = Lowongan::where('id_hr', $hrd->id_hr)
            ->withCount('lamaran')
            ->orderBy('lamaran_count', 'desc')
            ->take(7)
            ->get();
        
        $chartData = [
            'labels' => $lowonganChartData->pluck('nama_posisi'),
            'data' => $lowonganChartData->pluck('lamaran_count'),
        ];

        return view('hrd.dashboard', compact('user', 'hrd', 'stats', 'lamaranTerbaru', 'chartData'));
    }

    /**
     * Mengambil semua lamaran terbaru dalam bentuk JSON untuk ditampilkan di modal.
     */
    public function getAllLatestLamarans(Request $request)
    {
        $user = Auth::user();
        $hrd = $user->hrd;

        if (!$hrd) {
            return response()->json(['error' => 'Profil HRD tidak ditemukan.'], 404);
        }

        $lowonganIds = Lowongan::where('id_hr', $hrd->id_hr)->pluck('id_lowongan');

        $allLamarans = Lamaran::whereIn('id_lowongan', $lowonganIds)
            ->with('pelamar.user', 'lowongan') 
            ->latest('tanggal_lamaran')
            ->paginate(10); 

        return response()->json($allLamarans);
    }
}