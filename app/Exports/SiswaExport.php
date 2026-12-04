<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SiswaExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Siswa::with('user')->orderBy('kelas')->orderBy('nama')->get();
    }

    public function headings(): array
    {
        return ['Nama', 'NIS', 'Kelas', 'Username'];
    }

    public function map($siswa): array
    {
        return [
            $siswa->nama,
            $siswa->nis,
            $siswa->kelas,
            $siswa->user->username ?? '-',
        ];
    }
}