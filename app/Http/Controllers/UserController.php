<?php

// app/Http/Controllers/Admin/UserController.php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Hrd;
use App\Models\Pelamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with(['hrd', 'pelamar'])->latest()->paginate(10);
        return response()->json($users); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // return view('admin.users.create');
        return "Tampilkan form untuk membuat pengguna baru";
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in(['admin', 'hr', 'pelamar'])],
            'nama_hr' => 'required_if:role,hr|string|max:255',
            'nama_lengkap' => 'required_if:role,pelamar|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);

            if ($request->role === 'hr') {
                Hrd::create([
                    'id_users' => $user->id_users,
                    'nama_hr' => $request->nama_hr,
                    'nomer_tlphr' => $request->nomer_tlphr,
                ]);
            } elseif ($request->role === 'pelamar') {
                Pelamar::create([
                    'id_users' => $user->id_users,
                    'nama_lengkap' => $request->nama_lengkap,
                ]);
            }

            DB::commit(); 
    
            return response()->json(['message' => 'Pengguna berhasil dibuat', 'data' => $user]);

        } catch (\Exception $e) {
            DB::rollBack(); 
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::with(['hrd', 'pelamar'])->findOrFail($id);
        return response()->json($user);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::with(['hrd', 'pelamar'])->findOrFail($id);
        return response()->json($user); // Kirim data untuk form edit
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id_users . ',id_users',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id_users . ',id_users',
            'password' => 'nullable|string|min:8|confirmed',
            'nama_hr' => 'required_if:role,hr|string|max:255',
            'nama_lengkap' => 'required_if:role,pelamar|string|max:255',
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
            $user->update($userData);

            if ($user->role === 'hr') {
                $user->hrd()->updateOrCreate(
                    ['id_users' => $user->id_users],
                    ['nama_hr' => $request->nama_hr, 'nomer_tlphr' => $request->nomer_tlphr]
                );
            } elseif ($user->role === 'pelamar') {
                $user->pelamar()->updateOrCreate(
                    ['id_users' => $user->id_users],
                    ['nama_lengkap' => $request->nama_lengkap]
                );
            }
            
            DB::commit();
            return response()->json(['message' => 'Pengguna berhasil diperbarui', 'data' => $user->fresh()]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        
        $user->delete();

        return response()->json(['message' => 'Pengguna berhasil dihapus']);
    }
}
