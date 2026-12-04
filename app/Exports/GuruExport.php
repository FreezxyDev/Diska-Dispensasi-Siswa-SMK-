<?php

namespace App\Exports;

use App\Models\Guru;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class GuruExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Guru::with('user')->orderBy('nama')->get();
    }

    public function headings(): array
    {
        return ['Nama', 'NIP', 'Role', 'Kelas', 'Username'];
    }

    public function map($guru): array
    {
        return [
            $guru->nama,
            $guru->nip,
            $guru->role,
            $guru->kelas ?? '-',
            $guru->user->username ?? '-',
        ];
    }
}