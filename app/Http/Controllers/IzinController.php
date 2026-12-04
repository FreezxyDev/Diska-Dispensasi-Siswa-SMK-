<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Exports\IzinExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Models\Izin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class IzinController extends Controller
{
    // ── EXPORT EXCEL ────────────────────────────────────────────────────────

    public function izinexport()
    {
        return Excel::download(new IzinExport, 'izin.xlsx');
    }

    // ── SISWA ────────────────────────────────────────────────────────────────

    public function indexSiswa()
    {
        $siswa = Auth::user()->siswa;
        $data  = Izin::with('siswa')
            ->where('siswa_id', $siswa->id)
            ->latest()->get();

        return view('izin.index_siswa', compact('data'));
    }

    public function create()
    {
        return view('izin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis'           => 'required|in:sakit,izin,dispensasi',
            'alasan'          => 'required|string|max:500',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'surat_dokter'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'surat_pendukung' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'jenis.required'                 => 'Jenis izin wajib dipilih.',
            'alasan.required'                => 'Alasan wajib diisi.',
            'tanggal_mulai.required'         => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required'       => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'surat_dokter.mimes'             => 'File harus JPG, PNG, atau PDF.',
            'surat_dokter.max'               => 'Ukuran file surat maksimal 2MB.',
            'surat_pendukung.mimes'          => 'Surat pendukung harus JPG, PNG, atau PDF.',
            'surat_pendukung.max'            => 'Ukuran surat pendukung maksimal 5MB.',
        ]);

        $siswa = Auth::user()->siswa;

        $pathDokter    = null;
        $pathPendukung = null;

        if ($request->hasFile('surat_dokter')) {
            $pathDokter = $request->file('surat_dokter')->store('surat', 'public');
        }

        if ($request->hasFile('surat_pendukung')) {
            $pathPendukung = $request->file('surat_pendukung')->store('surat_pendukung', 'public');
        }

        Izin::create([
            'siswa_id'        => $siswa->id,
            'jenis'           => $request->jenis,
            'alasan'          => $request->alasan,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'surat_dokter'    => $pathDokter,
            'surat_pendukung' => $pathPendukung,
        ]);

        return redirect('/siswa/izin')->with('success', 'Pengajuan berhasil dikirim ke Wali Kelas!');
    }

    /**
     * Upload surat pendukung ke izin yang sudah ada
     * (siswa bisa tambah surat setelah izin dibuat, selama masih pending)
     */
    public function uploadSuratPendukung(Request $request, $id)
    {
        $siswa = Auth::user()->siswa;
        $izin  = Izin::where('id', $id)->where('siswa_id', $siswa->id)->firstOrFail();

        if ($izin->status_wali !== 'pending') {
            return back()->with('error', 'Tidak dapat mengubah izin yang sudah diproses.');
        }

        $request->validate([
            'surat_pendukung' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'surat_pendukung.required' => 'Pilih file surat pendukung.',
            'surat_pendukung.mimes'    => 'File harus JPG, PNG, atau PDF.',
            'surat_pendukung.max'      => 'Ukuran maksimal 5MB.',
        ]);

        $path = $request->file('surat_pendukung')->store('surat_pendukung', 'public');

        $izin->update(['surat_pendukung' => $path]);

        return back()->with('success', 'Surat pendukung berhasil diunggah!');
    }

    // ── EXPORT PDF (untuk izin yang sudah disetujui keduanya) ────────────────

    public function exportPdf($id)
    {
        $izin = Izin::with(['siswa', 'waliGuru', 'kesiswaanGuru'])->findOrFail($id);

        if ($izin->status_wali !== 'disetujui' || $izin->status_kesiswaan !== 'disetujui') {
            return back()->with('error', 'PDF hanya tersedia untuk izin yang telah disetujui Wali Kelas dan Kesiswaan.');
        }

        $pdf = Pdf::loadView('izin.pdf', compact('izin'))
            ->setPaper('a4', 'portrait');

        $filename = 'dispensasi_' . $izin->siswa->nis . '_' . str_replace('-', '', $izin->tanggal_mulai) . '.pdf';

        return $pdf->download($filename);
    }

    // ── GURU ─────────────────────────────────────────────────────────────────

    public function indexGuru()
    {
        $guru = Auth::user()->guru;

        if ($guru->role === 'wali_kelas') {
            // Wali kelas hanya lihat izin dari kelasnya sendiri
            $data = Izin::with('siswa')
                ->whereHas('siswa', fn($q) => $q->where('kelas', $guru->kelas))
                ->latest()->get();
        } else {
            // Kesiswaan hanya lihat izin yang sudah disetujui wali kelas
            $data = Izin::with('siswa')
                ->where('status_wali', 'disetujui')
                ->latest()->get();
        }

        return view('izin.index_guru', compact('data'));
    }

    // ── Aksi Wali Kelas ──────────────────────────────────────────────────────

    public function accWali(Request $request, $id)
    {
        $this->authorizeRole('wali_kelas');

        $izin = Izin::findOrFail($id);

        $guru = Auth::user()->guru;

        $izin->update([
            'status_wali'   => 'disetujui',
            'catatan_wali'  => $request->catatan,
            'wali_guru_id'  => $guru->id,
        ]);

        return back()->with('success', 'Izin disetujui oleh Wali Kelas. Diteruskan ke Kesiswaan.');
    }

    public function tolakWali(Request $request, $id)
    {
        $this->authorizeRole('wali_kelas');

        $izin = Izin::findOrFail($id);

        $izin->update([
            'status_wali'  => 'ditolak',
            'catatan_wali' => $request->catatan,
        ]);

        return back()->with('success', 'Izin ditolak.');
    }

    // ── Aksi Kesiswaan ───────────────────────────────────────────────────────

    public function accKesiswaan(Request $request, $id)
    {
        $this->authorizeRole('kesiswaan');

        $izin = Izin::findOrFail($id);

        if ($izin->status_wali !== 'disetujui') {
            return back()->with('error', 'Izin belum disetujui oleh Wali Kelas.');
        }

        $guru = Auth::user()->guru;

        $izin->update([
            'status_kesiswaan'   => 'disetujui',
            'catatan_kesiswaan'  => $request->catatan,
            'kesiswaan_guru_id'  => $guru->id,
        ]);

        return back()->with('success', 'Izin disetujui oleh Kesiswaan. Siswa dapat mengunduh PDF.');
    }

    public function tolakKesiswaan(Request $request, $id)
    {
        $this->authorizeRole('kesiswaan');

        $izin = Izin::findOrFail($id);

        $izin->update([
            'status_kesiswaan'  => 'ditolak',
            'catatan_kesiswaan' => $request->catatan,
        ]);

        return back()->with('success', 'Izin ditolak oleh Kesiswaan.');
    }


    private function authorizeRole(string $role)
    {
        $guru = Auth::user()->guru;

        if (!$guru || $guru->role !== $role) {
            abort(403, 'Akses ditolak.');
        }
    }
}