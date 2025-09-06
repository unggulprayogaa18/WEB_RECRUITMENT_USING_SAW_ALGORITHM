<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Hrd;
use App\Models\Pelamar; // Tetap diimport, meskipun tidak digunakan langsung di sini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage; // Pastikan ini diimport jika masih ada logika penyimpanan file lain

class HrdController extends Controller
{
    /**
     * Display a listing of the HRD resources.
     */
    public function index()
    {
        $hrds = User::where('role', 'hr')
            ->with('hrd')
            ->latest()
            ->paginate(10);

        return view('admin.kelola_hrd', compact('hrds'));
    }

    /**
     * Show the form for creating a new HRD (user with 'hr' role).
     */
    public function create()
    {
        return view('admin.hrd.create_edit');
    }

    /**
     * Store a newly created HRD (user with 'hr' role) in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'nama_hr' => 'required|string|max:255',
            'nama_perusahaan' => 'nullable|string|max:255',
            'alamat_perusahaan' => 'nullable|string',
            'nomer_tlphr' => 'nullable|string|max:15',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'hr',
            ]);

            $hrdData = [
                'id_users' => $user->id_users,
                'nama_hr' => $request->nama_hr,
                'email' => $request->email,
                'nama_perusahaan' => $request->nama_perusahaan,
                'alamat_perusahaan' => $request->alamat_perusahaan,
                'nomer_tlphr' => $request->nomer_tlphr,
            ];

    

            Hrd::create($hrdData);

            DB::commit();
            return redirect()->route('admin.hrds.index')->with('success', 'Akun HRD berhasil dibuat.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show the form for editing the specified HRD.
     */
    public function edit(string $id)
    {
        $hrdUser = User::where('id_users', $id)->where('role', 'hr')->with('hrd')->firstOrFail();
        return view('admin.hrd.create_edit', compact('hrdUser'));
    }

    /**
     * Update the specified HRD in storage.
     */
    public function update(Request $request, string $id)
    {
        $hrdUser = User::where('id_users', $id)->where('role', 'hr')->with('hrd')->firstOrFail();

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $hrdUser->id_users . ',id_users',
            'email' => 'required|string|email|max:255|unique:users,email,' . $hrdUser->id_users . ',id_users',
            'password' => 'nullable|string|min:8|confirmed',
            'nama_hr' => 'required|string|max:255',
            'nama_perusahaan' => 'nullable|string|max:255',
            'alamat_perusahaan' => 'nullable|string',
            'nomer_tlphr' => 'nullable|string|max:15',
        ]);

        DB::beginTransaction();
        try {
            $userData = [
                'username' => $request->username,
                'email' => $request->email,
            ];
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            $hrdUser->update($userData);

            $hrdData = [
                'nama_hr' => $request->nama_hr,
                'email' => $request->email,
                'nama_perusahaan' => $request->nama_perusahaan,
                'alamat_perusahaan' => $request->alamat_perusahaan,
                'nomer_tlphr' => $request->nomer_tlphr,
            ];

      
            $hrdUser->hrd()->updateOrCreate(['id_users' => $hrdUser->id_users], $hrdData);

            DB::commit();
            return redirect()->route('admin.hrds.index')->with('success', 'Data HRD berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified HRD from storage.
     */
    public function destroy(string $id)
    {
        $hrdUser = User::where('id_users', $id)->where('role', 'hr')->with('hrd')->firstOrFail();


        $hrdUser->delete();

        return redirect()->route('admin.hrds.index')->with('success', 'Akun HRD berhasil dihapus.');
    }
}