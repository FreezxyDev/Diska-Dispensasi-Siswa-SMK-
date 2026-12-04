<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ApiLoginController extends Controller
{
    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if (!$username || !$password) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Username dan password wajib diisi',
            ], 422);
        }

        // Cari di tabel users dulu
        $user = User::where('username', $username)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Username atau password salah',
            ], 401);
        }

        // Ambil data lengkap sesuai role
        if ($user->role === 'siswa') {
            $profil = $user->siswa;
            return response()->json([
                'status' => 'success',
                'role'   => 'siswa',
                'user'   => [
                    'id'    => $profil->id,
                    'nama'  => $profil->nama,
                    'nis'   => $profil->nis,
                    'kelas' => $profil->kelas,
                ],
            ]);
        }

        if ($user->role === 'guru') {
            $profil = $user->guru;
            return response()->json([
                'status' => 'success',
                'role'   => $profil->role, // wali_kelas / kesiswaan
                'user'   => [
                    'id'    => $profil->id,
                    'nama'  => $profil->nama,
                    'nip'   => $profil->nip,
                    'kelas' => $profil->kelas,
                ],
            ]);
        }

        if ($user->role === 'admin') {
            $profil = $user->admin;
            return response()->json([
                'status' => 'success',
                'role'   => 'admin',
                'user'   => [
                    'id'   => $profil->id,
                    'nama' => $profil->nama,
                ],
            ]);
        }
    }
}