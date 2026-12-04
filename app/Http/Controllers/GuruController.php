<?php

namespace App\Http\Controllers;

use App\Exports\GuruExport;
use App\Imports\GuruImport;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::with('user')->get();
        return view('admin.guru', compact('gurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'nip'      => 'required|string|unique:gurus,nip',
            'password' => 'required|min:6',
            'role'     => 'required|in:wali_kelas,kesiswaan',
            'kelas'    => 'required_if:role,wali_kelas',
        ], [
            'nip.unique'        => 'NIP sudah terdaftar.',
            'password.min'      => 'Password minimal 6 karakter.',
            'kelas.required_if' => 'Kelas wajib dipilih untuk Wali Kelas.',
        ]);

        $user = User::create([
            'username' => $request->nip,
            'password' => Hash::make($request->password),
            'role'     => 'guru',
        ]);

        Guru::create([
            'user_id' => $user->id,
            'nama'    => $request->nama,
            'nip'     => $request->nip,
            'role'    => $request->role,
            'kelas'   => $request->role === 'wali_kelas' ? $request->kelas : null,
        ]);

        return redirect('/admin/guru')->with('success', 'Guru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $guru = Guru::with('user')->findOrFail($id);
        return view('admin.edit_guru', compact('guru'));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::with('user')->findOrFail($id);

        $request->validate([
            'nama'     => 'required|string|max:100',
            'nip'      => 'required|string|unique:gurus,nip,' . $id,
            'role'     => 'required|in:wali_kelas,kesiswaan',
            'kelas'    => 'required_if:role,wali_kelas',
            'password' => 'nullable|min:6',
        ], [
            'nip.unique'        => 'NIP sudah digunakan guru lain.',
            'kelas.required_if' => 'Kelas wajib dipilih untuk Wali Kelas.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        $guru->update([
            'nama'  => $request->nama,
            'nip'   => $request->nip,
            'role'  => $request->role,
            'kelas' => $request->role === 'wali_kelas' ? $request->kelas : null,
        ]);

        $userUpdate = ['username' => $request->nip];
        if ($request->filled('password')) {
            $userUpdate['password'] = Hash::make($request->password);
        }
        $guru->user->update($userUpdate);

        return redirect('/admin/guru')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $guru = Guru::with('user')->findOrFail($id);
        $guru->user->delete();
        return redirect('/admin/guru')->with('success', 'Guru berhasil dihapus.');
    }

    // ── Import ──────────────────────────────────────────────────────────────

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:2048',
        ], [
            'file.required' => 'File Excel wajib diunggah.',
            'file.mimes'    => 'Format file harus XLSX atau XLS.',
            'file.max'      => 'Ukuran file maksimal 2MB.',
        ]);

        try {
            $import = new GuruImport;
            Excel::import($import, $request->file('file'));

            $skipped = count($import->errors());
            $msg = 'Data guru berhasil diimpor.';
            if ($skipped > 0) {
                $msg .= " {$skipped} baris dilewati (NIP duplikat atau data tidak valid).";
            }

            return back()->with('success', $msg);
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengimpor: ' . $e->getMessage());
        }
    }

    // ── Export ──────────────────────────────────────────────────────────────

    public function export()
    {
        return Excel::download(new GuruExport, 'data-guru.xlsx');
    }
}