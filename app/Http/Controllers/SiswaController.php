<?php

namespace App\Http\Controllers;

use App\Exports\SiswaExport;
use App\Imports\SiswaImport;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::with('user')->get();
        return view('admin.siswa', compact('siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'nis'      => 'required|string|unique:siswas,nis',
            'kelas'    => 'required|string',
            'password' => 'required|min:6',
        ], [
            'nis.unique'   => 'NIS sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $user = User::create([
            'username' => $request->nis,
            'password' => Hash::make($request->password),
            'role'     => 'siswa',
        ]);

        Siswa::create([
            'user_id' => $user->id,
            'nama'    => $request->nama,
            'nis'     => $request->nis,
            'kelas'   => $request->kelas,
        ]);

        return redirect('/admin/siswa')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $siswa = Siswa::with('user')->findOrFail($id);
        return view('admin.edit_siswa', compact('siswa'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::with('user')->findOrFail($id);

        $request->validate([
            'nama'     => 'required|string|max:100',
            'nis'      => 'required|string|unique:siswas,nis,' . $id,
            'kelas'    => 'required|string',
            'password' => 'nullable|min:6',
        ], [
            'nis.unique'   => 'NIS sudah digunakan siswa lain.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $siswa->update([
            'nama'  => $request->nama,
            'nis'   => $request->nis,
            'kelas' => $request->kelas,
        ]);

        $userUpdate = ['username' => $request->nis];
        if ($request->filled('password')) {
            $userUpdate['password'] = Hash::make($request->password);
        }
        $siswa->user->update($userUpdate);

        return redirect('/admin/siswa')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $siswa = Siswa::with('user')->findOrFail($id);
        $siswa->user->delete();
        return redirect('/admin/siswa')->with('success', 'Siswa berhasil dihapus.');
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
            $import = new SiswaImport;
            Excel::import($import, $request->file('file'));

            $skipped = count($import->errors());
            $msg = 'Data siswa berhasil diimpor.';
            if ($skipped > 0) {
                $msg .= " {$skipped} baris dilewati (NIS duplikat atau data tidak valid).";
            }

            return back()->with('success', $msg);
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengimpor: ' . $e->getMessage());
        }
    }

    // ── Export ──────────────────────────────────────────────────────────────

    public function export()
    {
        return Excel::download(new SiswaExport, 'data-siswa.xlsx');
    }
}