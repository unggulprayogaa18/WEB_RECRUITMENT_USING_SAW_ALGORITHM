<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\MessageBag; // Import MessageBag

class LoginRegisterController extends Controller
{
    /**
     * Menampilkan form login dan register dalam satu halaman.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function showLoginFormAndRegisterForm(Request $request)
    {
        $defaultActiveTab = 'login'; 

        if (session('errors') && (session('errors')->has('username') || session('errors')->has('email') || session('errors')->has('password'))) {
            $defaultActiveTab = 'register';
        }
        elseif ($request->old('username') && $request->hasOld('password')) { 
            $defaultActiveTab = 'login';
        }

        if (session()->has('is_register_attempt') && session('is_register_attempt') === true) {
            $defaultActiveTab = 'register';
            session()->forget('is_register_attempt');
        }


        return view('auth.login', compact('defaultActiveTab'));
    }
}