<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UserImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new User([

            'role' => $row['role'],

            'nama' => $row['nama'],

            'username' => $row['username'] ?: null,

            'nis' => $row['nis'] ?: null,

            'nip' => $row['nip'] ?: null,

            'password' => Hash::make($row['password']),

            'kelas' => $row['kelas'] ?: null,
        ]);
    }
}