<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaAuthController extends Controller
{
    public function showLogin()
    {
         return response()
        ->view('siswa.login')
        ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
        ->header('Pragma', 'no-cache')
        ->header('Expires', '0');    }

    public function login(Request $request)
    {
        $request->validate([
            'nis'      => 'required',
            'password' => 'required',
        ]);

        // Login pakai username = NIS, lewat guard 'web' (tabel users)
        $credentials = [
            'username' => $request->nis,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Pastikan yang login memang siswa
            if ($user->role !== 'siswa') {
                Auth::logout();
                return back()->with('error', 'Akun ini bukan akun siswa.');
            }

            $request->session()->regenerate();
            return redirect('/siswa/home');
        }

        return back()->with('error', 'NIS atau password salah.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login-siswa');
    }
}
