<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // <-- 1. Tambahkan ini

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();
        
        // <-- 2. Tambahkan Log untuk melihat siapa yang mencoba akses dan role apa yang dibutuhkan
        Log::info('CheckRole Middleware: User ' . $user->id . ' (' . $user->email . ') dengan role "' . $user->role . '" mencoba mengakses rute yang memerlukan role: ' . implode(', ', $roles));

        foreach ($roles as $role) {
            if ($user->role == $role) {
                // <-- 3. Log jika akses diizinkan
                Log::info('CheckRole Middleware: Akses diizinkan untuk User ' . $user->id);
                return $next($request);
            }
        }

        // <-- 4. Log sebelum menghentikan akses
        Log::warning('CheckRole Middleware: Akses ditolak untuk User ' . $user->id . '. Role tidak cocok.');
        abort(403, 'THIS ACTION IS UNAUTHORIZED.');
    }
}