<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Imports\SiswaImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ── Auth ────────────────────────────────────────────────────────────────

    public function showLogin()
    {
        return response()
        ->view('admin.login')
        ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
        ->header('Pragma', 'no-cache')
        ->header('Expires', '0');    }
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
            $user = Auth::user();

            if ($user->role !== 'admin') {
                Auth::logout();
                return back()->with('error', 'Akun ini bukan akun admin.');
            }

            $request->session()->regenerate();
            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Username atau password salah.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }




    // ── Kelola Admin (hanya dari dashboard) ─────────────────────────────────

    public function siswaImport(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:2048',
        ], [
            'file.required' => 'File Excel wajib diunggah.',
            'file.file'     => 'Unggahan harus berupa file.',
            'file.mimes'    => 'Format file harus XLSX atau XLS.',
            'file.max'      => 'Ukuran file maksimal 2MB.',
        ]);

        try {
            Excel::import(new SiswaImport, $request->file('file'));
            return back()->with('success', 'Data siswa berhasil diimpor.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengimpor: ' . $e->getMessage());
        }

    }

    public function index()

    {
        $admins = Admin::with('user')->get();
        return view('admin.admin_list', compact('admins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => 'required|string|min:4|unique:users,username',
            'password' => 'required|min:6|confirmed',
        ], [
            'nama.required'      => 'Nama wajib diisi.',
            'username.required'  => 'Username wajib diisi.',
            'username.min'       => 'Username minimal 4 karakter.',
            'username.unique'    => 'Username sudah dipakai.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => 'admin',
        ]);

        Admin::create([
            'user_id' => $user->id,
            'nama'    => $request->nama,
        ]);

        return redirect('/admin/admin-list')->with('success', 'Admin baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        // Tidak bisa edit diri sendiri dari sini (cukup dari pengaturan profil)
        $admin = Admin::with('user')->findOrFail($id);
        return view('admin.edit_admin', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $admin = Admin::with('user')->findOrFail($id);

        $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => 'required|string|min:4|unique:users,username,' . $admin->user_id,
            'password' => 'nullable|min:6|confirmed',
        ], [
            'username.unique'    => 'Username sudah dipakai.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $admin->update(['nama' => $request->nama]);

        $userUpdate = ['username' => $request->username];
        if ($request->filled('password')) {
            $userUpdate['password'] = Hash::make($request->password);
        }
        $admin->user->update($userUpdate);

        return redirect('/admin/admin-list')->with('success', 'Data admin berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $admin = Admin::with('user')->findOrFail($id);

        // Tidak boleh hapus diri sendiri
        if ($admin->user_id === Auth::id()) {
            return redirect('/admin/admin-list')->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        $admin->user->delete(); // cascade ke admins
        return redirect('/admin/admin-list')->with('success', 'Admin berhasil dihapus.');
    }
}
