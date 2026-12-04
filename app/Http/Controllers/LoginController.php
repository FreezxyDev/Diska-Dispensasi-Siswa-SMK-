<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $siswa = Siswa::where('nis', $request->username)->first();
        if ($siswa && Hash::check($request->password, $siswa->password)) {
            session(['user_role' => 'siswa', 'user_id' => $siswa->id]);
            return redirect('/siswa/dashboard');
        }

        $guru = Guru::where('nip', $request->username)->first();
        if ($guru && Hash::check($request->password, $guru->password)) {

            if ($guru->role == 'wali_kelas') {
                session(['user_role' => 'wali', 'user_id' => $guru->id]);
                return redirect('/wali/dashboard');
            }

            if ($guru->role == 'kesiswaan') {
                session(['user_role' => 'kesiswaan', 'user_id' => $guru->id]);
                return redirect('/kesiswaan/dashboard');
            }
        }

        $admin = Admin::where('username', $request->username)->first();
        if ($admin && Hash::check($request->password, $admin->password)) {
            session(['user_role' => 'admin', 'user_id' => $admin->id]);
            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Login gagal');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}