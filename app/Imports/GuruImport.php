<?php

namespace App\Imports;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class GuruImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    /**
     * Kolom yang diharapkan di file Excel (setelah heading row):
     *   nama | nip | role | kelas | password
     *
     * role: wali_kelas / kesiswaan
     * kelas: isi jika wali_kelas, kosongkan jika kesiswaan
     *
     * Proses:
     *  1. Buat user (username = nip, role = 'guru')
     *  2. Buat guru (user_id, nama, nip, role, kelas)
     */
    public function model(array $row): ?Guru
    {
        if (empty(trim($row['nip'] ?? ''))) {
            return null;
        }

        if (Guru::where('nip', $row['nip'])->exists()) {
            return null;
        }

        $role     = in_array($row['role'], ['wali_kelas', 'kesiswaan']) ? $row['role'] : 'kesiswaan';
        $kelas    = ($role === 'wali_kelas' && !empty($row['kelas'])) ? $row['kelas'] : null;
        $password = !empty($row['password']) ? $row['password'] : $row['nip'];

        return DB::transaction(function () use ($row, $role, $kelas, $password) {
            $user = User::create([
                'username' => $row['nip'],
                'password' => Hash::make($password),
                'role'     => 'guru',
            ]);

            return new Guru([
                'user_id' => $user->id,
                'nama'    => $row['nama'],
                'nip'     => $row['nip'],
                'role'    => $role,
                'kelas'   => $kelas,
            ]);
        });
    }
}