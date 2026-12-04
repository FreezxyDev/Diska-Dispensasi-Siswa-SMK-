<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    protected $fillable = [
        'siswa_id',
        'jenis',
        'alasan',
        'tanggal_mulai',
        'tanggal_selesai',
        'surat_dokter',
        'surat_pendukung',
        'status_wali',
        'status_kesiswaan',
        'catatan_wali',
        'catatan_kesiswaan',
        'wali_guru_id',       // guru wali kelas yang menyetujui
        'kesiswaan_guru_id',  // guru kesiswaan yang menyetujui
    ];

    // ── Relasi ──────────────────────────────────────────────────────────────

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function waliGuru()
    {
        return $this->belongsTo(Guru::class, 'wali_guru_id');
    }

    public function kesiswaanGuru()
    {
        return $this->belongsTo(Guru::class, 'kesiswaan_guru_id');
    }
}
