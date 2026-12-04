<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class SiswaImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    /**
     * Kolom yang diharapkan di file Excel (setelah heading row):
     *   nama | nis | kelas | password
     *
     * Proses:
     *  1. Buat user (username = nis, role = 'siswa')
     *  2. Buat siswa (user_id, nama, nis, kelas)
     */
    public function model(array $row): ?Siswa
    {
        // Lewati baris kosong
        if (empty(trim($row['nis'] ?? ''))) {
            return null;
        }

        // Hindari duplikat NIS
        if (Siswa::where('nis', $row['nis'])->exists()) {
            return null;
        }

        $password = !empty($row['password']) ? $row['password'] : $row['nis'];

        return DB::transaction(function () use ($row, $password) {
            $user = User::create([
                'username' => $row['nis'],
                'password' => Hash::make($password),
                'role'     => 'siswa',
            ]);

            return new Siswa([
                'user_id' => $user->id,
                'nama'    => $row['nama'],
                'nis'     => $row['nis'],
                'kelas'   => $row['kelas'],
            ]);
        });
    }
}