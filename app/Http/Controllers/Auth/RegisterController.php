<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pelamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Terapkan middleware 'guest' yang memastikan hanya pengguna yang belum login
     * yang dapat mengakses halaman registrasi.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Menampilkan halaman form registrasi.
     * (Anda perlu membuat view untuk ini)
     *
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm()
    {
        return view('auth.register'); 
    }

    /**
     * Menangani permintaan registrasi.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'username' => $request->username,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'pelamar', 
            ]);

            Pelamar::create([
                'id_users'       => $user->id_users,
                'nama_lengkap'   => $request->username, 
                'keahlian'         => [],
                'tahun_pengalaman' => 0,
            ]);

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('pelamar.dashboard')
            ->with('success', 'Pendaftaran berhasil! Selamat datang.');
    }
}