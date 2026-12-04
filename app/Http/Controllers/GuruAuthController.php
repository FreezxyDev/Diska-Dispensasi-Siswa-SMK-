<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruAuthController extends Controller
{
    public function showLogin()
    {
         return response()
        ->view('guru.login')
        ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
        ->header('Pragma', 'no-cache')
        ->header('Expires', '0');        
    }

    public function login(Request $request)
    {
        $request->validate([
            'nip'      => 'required',
            'password' => 'required',
        ]);

        // Login pakai username = NIP, lewat guard 'web'
        $credentials = [
            'username' => $request->nip,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->role !== 'guru') {
                Auth::logout();
                return back()->with('error', 'Akun ini bukan akun guru.');
            }

            $request->session()->regenerate();
            return redirect('/guru/home');
        }

        return back()->with('error', 'NIP atau password salah.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login-guru');
    }
}
