<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Hrd;
use App\Models\Lowongan;
use App\Models\Lamaran; // Untuk statistik total lamaran
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $user = Auth::user(); 

        $stats = [
            'total_users' => User::count(),
            'total_hrd' => User::where('role', 'hr')->count(),
            'total_lowongan_aktif' => Lowongan::where('tanggal_ditutup', '>=', now())->count(),
            'total_lamaran' => Lamaran::count(),
        ];

        $latestUsers = User::latest()->limit(5)->get(); 
        $latestLowongans = Lowongan::with('hr')->latest()->limit(5)->get(); 

        return view('admin.dashboard', compact('user', 'stats', 'latestUsers', 'latestLowongans'));
    }
}