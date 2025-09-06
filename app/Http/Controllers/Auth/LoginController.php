<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // <-- PASTIKAN INI ADA

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        Log::info('====================================================');
        Log::info('Login attempt started for username: ' . $request->username);
        Log::info('Session ID before attempt: ' . session()->getId());

        if (Auth::attempt($credentials)) {
            Log::info('Authentication SUCCESSFUL for username: ' . $request->username);

            $request->session()->regenerate();
            Log::info('Session regenerated. New Session ID: ' . session()->getId());

            $user = Auth::user();

            Log::info('User data retrieved: ID=' . $user->id_users . ', Username=' . $user->username . ', Role="' . $user->role . '"');

            $redirectPath = $this->getRedirectRouteForRole($user->role);

            Log::info('Calculated redirect path from getRedirectRouteForRole(): "' . $redirectPath . '"');

            Log::info('Final action: Redirecting to ' . $redirectPath);
            Log::info('====================================================');

            return redirect($redirectPath);
        }

        Log::info('Authentication FAILED for username: ' . $request->username);
        Log::info('====================================================');

        return back()->withErrors([
            'username' => 'Username atau password yang diberikan salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Log::info('====================================================');
        Log::info('Logout initiated by User ID: ' . (Auth::user()->id_users ?? 'Unknown'));
        Log::info('Session ID before logout: ' . session()->getId());

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        Log::info('Logout successful. Session invalidated and token regenerated.');
        Log::info('====================================================');
        
        return redirect('/');
    }

    protected function getRedirectRouteForRole(string $role): string
    {
        Log::info('getRedirectRouteForRole() called with role: "' . $role . '"');

        switch ($role) {
            case 'admin':
                return route('admin.dashboard');
            case 'hr':
                return route('hrd.dashboard');
            case 'pelamar':
                return route('pelamar.dashboard');
            default:
                return '/';
        }
    }
}