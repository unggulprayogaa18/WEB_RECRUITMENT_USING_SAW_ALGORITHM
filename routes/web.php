<?php

use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\HrdController;
use App\Http\Controllers\Auth\LoginRegisterController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Hrd\WawancaraController;
use App\Http\Controllers\Pelamar\CariLowonganController;
use App\Http\Controllers\Pelamar\DaftarLamaranController;
use App\Http\Controllers\Pelamar\DashboardController; // Tambahkan ini
use App\Http\Controllers\Pelamar\LamaranController;
use App\Http\Controllers\Pelamar\DokumenController;
use App\Http\Controllers\Pelamar\ProfileController;
use App\Http\Controllers\Hrd\DashboardController as HrdDashboardController;
use App\Http\Controllers\Hrd\DataWawancaraController;
use App\Http\Controllers\Hrd\HasilRekrutmenController;
use App\Http\Controllers\Hrd\KelolaLowonganController;
use App\Http\Controllers\Hrd\ValidasiDokumenController;
use App\Http\Controllers\Pelamar\PelamarWawancaraController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama langsung diarahkan ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// --- GRUP AUTENTIKASI ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginRegisterController::class, 'showLoginFormAndRegisterForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    Route::post('/register', [RegisterController::class, 'register'])->name('register'); // Menggunakan RegisterController default Laravel untuk POST register
});

Route::post('logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// --- GRUP BERDASARKAN PERAN (ROLE) ---

/**
 * Grup untuk ADMIN
 * Middleware: 'auth' dan 'role:admin'
 */
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [DashboardAdminController::class, 'index'])->name('dashboard');

    // Kelola HRD (menggantikan 'users' jika fokusnya hanya HRD)
    Route::resource('hrds', HrdController::class); // Menggunakan nama 'hrds' untuk route resource
});
/**
 * Grup untuk HRD (Human Resources Department)
 * Middleware: 'auth' dan 'role:hr'
 */
Route::middleware(['auth', 'role:hr'])->prefix('hrd')->name('hrd.')->group(function () {

    Route::get('/dashboard', [HrdDashboardController::class, 'index'])->name('dashboard');

    Route::resource('lowongan', KelolaLowonganController::class);
    Route::get('/lowongan/{lowongan}/pelamar', [KelolaLowonganController::class, 'lihatPelamar'])->name('lowongan.pelamar');

    Route::resource('wawancara', WawancaraController::class);

    // Halaman validasi
    Route::get('/validasi-dokumen', [ValidasiDokumenController::class, 'index'])->name('dokumen.index');
    Route::patch('/dokumen/{dokumen}/update-status', [ValidasiDokumenController::class, 'updateStatus'])->name('dokumen.updateStatus');

      // TAMBAHKAN RUTE INI UNTUK UPDATE STATUS
    Route::patch('/laporan-rekrutmen/{lamaran}/update-status', [HasilRekrutmenController::class, 'updateStatus'])->name('laporan.updateStatus');

    Route::get('/laporan-rekrutmen', [HasilRekrutmenController::class, 'index'])->name('laporan.index');
    
    // Update status lamaran
    Route::patch('/lamaran/{lamaran}/update-status', [KelolaLowonganController::class, 'updateStatusLamaran'])->name('lamaran.updateStatus');

    // === PINDAHKAN ROUTE INI KE DALAM GRUP ===
    Route::post('/lamaran/{lamaran}/jadwalkan-wawancara', [WawancaraController::class, 'store'])->name('lamaran.jadwalkanWawancara');

    Route::get('/dashboard/latest-lamarans', [\App\Http\Controllers\Hrd\DashboardController::class, 'getAllLatestLamarans'])->name('dashboard.latestLamarans'); // <-- RUTE BARU INI

    Route::get('/data-wawancara', [DataWawancaraController::class, 'index'])->name('datawawancara.index');
    // File: routes/web.php
    Route::patch('/wawancara/{wawancara}', [DataWawancaraController::class, 'update'])->name('wawancara.update'); // <-- MENGGANTIKAN updateHasil
    Route::delete('/wawancara/{wawancara}', [DataWawancaraController::class, 'destroy'])->name('wawancara.destroy'); // <-- RUTE BARU UNTUK HAPUS WAWANCARA

});

// ... (sisa kode rute)


/**
 * Grup untuk PELAMAR
 * Middleware: 'auth' dan 'role:pelamar'
 */
Route::middleware(['auth', 'role:pelamar'])->prefix('pelamar')->name('pelamar.')->group(function () {
    // Arahkan rute dashboard ke DashboardController
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/cari-lowongan', [CariLowonganController::class, 'index'])->name('cari_lowongan'); // <-- TAMBAHKAN INI
    Route::get('/lowongan/{id}', [CariLowonganController::class, 'show'])->name('lowongan.show'); // <-- TAMBAHKAN INI untuk detail lowongan
    // Rute untuk Lamaran Saya
    Route::get('/daftarlamaran', [LamaranController::class, 'index'])->name('daftar_lamaran');
    // Rute baru untuk menampilkan form proses melamar
    Route::get('/lamaran/apply/{id_lowongan}', [LamaranController::class, 'createApplication'])->name('lamaran.create_application');
    // Rute untuk menyimpan lamaran (tetap POST)
    Route::post('/lamaran/store', [LamaranController::class, 'store'])->name('lamaran.store');
    // Rute untuk melihat detail lamaran dan menghapus lamaran
    Route::get('/lamaran/{lamaran}', [LamaranController::class, 'show'])->name('lamaran.show');
    Route::delete('/lamaran/{lamaran}', [LamaranController::class, 'destroy'])->name('lamaran.destroy');

    Route::get('/lamaran', [DaftarLamaranController::class, 'index'])->name('lamaran.index');
    // === ROUTE BARU UNTUK JADWAL WAWANCARA PELAMAR ===
    Route::get('/wawancara-saya', [PelamarWawancaraController::class, 'index'])->name('wawancara.index');
    Route::resource('dokumen', DokumenController::class);
    // --- 2. TAMBAHKAN RUTE PROFIL DI SINI ---
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil.index');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
});
