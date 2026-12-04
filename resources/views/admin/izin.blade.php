@extends('admin.layout')
@section('title', 'Kelola Izin')
@section('content')

@php
$izins = \App\Models\Izin::with('siswa')->latest()->get();
$filterJenis  = request('jenis', '');
$filterStatus = request('status', '');

if ($filterJenis)  $izins = $izins->where('jenis', $filterJenis);
if ($filterStatus === 'pending')   $izins = $izins->filter(fn($i) => $i->status_wali === 'pending');
if ($filterStatus === 'wali_acc')  $izins = $izins->filter(fn($i) => $i->status_wali === 'disetujui' && $i->status_kesiswaan === 'pending');
if ($filterStatus === 'selesai')   $izins = $izins->filter(fn($i) => $i->status_kesiswaan === 'disetujui');
if ($filterStatus === 'ditolak')   $izins = $izins->filter(fn($i) => $i->status_wali === 'ditolak' || $i->status_kesiswaan === 'ditolak');
@endphp

<!-- STAT STRIP -->
<div class="stat-strip">
    <div class="strip-card">
        <div class="strip-num" style="color:#d97706;">{{ \App\Models\Izin::where('status_wali','pending')->count() }}</div>
        <div class="strip-label"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:4px;"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> Menunggu Wali</div>
    </div>
    <div class="strip-card">
        <div class="strip-num" style="color:var(--teal2);">{{ \App\Models\Izin::where('status_wali','disetujui')->where('status_kesiswaan','pending')->count() }}</div>
        <div class="strip-label"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:4px;"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg> Menunggu Kesiswaan</div>
    </div>
    <div class="strip-card">
        <div class="strip-num" style="color:#16a34a;">{{ \App\Models\Izin::where('status_kesiswaan','disetujui')->count() }}</div>
        <div class="strip-label"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:4px;"><polyline points="20 6 9 17 4 12"/></svg> Selesai Diproses</div>
    </div>
    <div class="strip-card">
        <div class="strip-num" style="color:#dc2626;">{{ \App\Models\Izin::where('status_wali','ditolak')->orWhere('status_kesiswaan','ditolak')->count() }}</div>
        <div class="strip-label"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:4px;"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg> Ditolak</div>
    </div>
</div>

<!-- FILTER BAR -->
<div class="filter-bar">
    <span class="filter-label">Status:</span>
    <a href="/admin/izin" class="filter-btn {{ !$filterJenis && !$filterStatus ? 'active' : '' }}">Semua</a>
    <a href="/admin/izin?status=pending"   class="filter-btn {{ $filterStatus === 'pending'   ? 'active' : '' }}"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:3px;"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> Pending Wali</a>
    <a href="/admin/izin?status=wali_acc"  class="filter-btn {{ $filterStatus === 'wali_acc'  ? 'active' : '' }}"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:3px;"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg> Pending Kesiswaan</a>
    <a href="/admin/izin?status=selesai"   class="filter-btn {{ $filterStatus === 'selesai'   ? 'active' : '' }}"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:3px;"><polyline points="20 6 9 17 4 12"/></svg> Selesai</a>
    <a href="/admin/izin?status=ditolak"   class="filter-btn {{ $filterStatus === 'ditolak'   ? 'active' : '' }}"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:4px;"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg> Ditolak</a>
    <div class="filter-sep"></div>
    <span class="filter-label">Jenis:</span>
    <a href="/admin/izin?jenis=dispensasi" class="filter-btn {{ $filterJenis === 'dispensasi' ? 'active' : '' }}"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:3px;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg> Dispensasi</a>
    <a href="/admin/izin?jenis=sakit"      class="filter-btn {{ $filterJenis === 'sakit'      ? 'active' : '' }}"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:3px;"><path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6 6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><path d="M8 15v1a6 6 0 0 0 6 6 6 6 0 0 0 6-6v-4"/><circle cx="20" cy="10" r="2"/></svg> Sakit</a>
    <a href="/admin/izin?jenis=izin"       class="filter-btn {{ $filterJenis === 'izin'       ? 'active' : '' }}"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:3px;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg> Izin</a>
</div>

<!-- TABEL -->
<div class="page-card" style="padding:0; overflow:hidden; margin-bottom:0;">
    <div class="table-header"><a href="{{ route('export.izin') }}" class="btn btn-primary">Export Excel</a></div>
    <div class="table-header">
        <div class="card-heading" style="margin-bottom:0;">Daftar Pengajuan Izin</div>
        <span style="font-size:12px;color:var(--text-m);">{{ $izins->count() }} data</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Kelas</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Status Wali</th>
                    <th>Status Kesiswaan</th>
                    <th>Surat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($izins as $iz)
                @php
                    $jenisSvg = $iz->jenis === 'sakit'
                        ? '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#ca8a04" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;"><path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6 6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><circle cx="20" cy="10" r="2"/></svg>'
                        : ($iz->jenis === 'dispensasi'
                            ? '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/></svg>'
                            : '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>');
                @endphp
                <tr>
                    <td>
                        <div style="font-weight:700;color:var(--text-h);">{{ $iz->siswa->nama ?? '-' }}</div>
                        <div style="font-size:11px;color:var(--text-m);">NIS {{ $iz->siswa->nis ?? '' }}</div>
                    </td>
                    <td><span class="badge badge-navy">{{ $iz->siswa->kelas ?? '-' }}</span></td>
                    <td>{!! $jenisSvg !!} {{ ucfirst($iz->jenis) }}</td>
                    <td style="font-size:12px;">
                        {{ \Carbon\Carbon::parse($iz->tanggal_mulai)->format('d M Y') }}
                        @if($iz->tanggal_mulai != $iz->tanggal_selesai)
                            <br><span style="color:var(--text-m);">s/d {{ \Carbon\Carbon::parse($iz->tanggal_selesai)->format('d M Y') }}</span>
                        @endif
                    </td>
                    <td>
                        @php $wc = match($iz->status_wali) { 'disetujui' => 'badge-green', 'ditolak' => 'badge-red', default => 'badge-yellow' }; @endphp
                        <span class="badge {{ $wc }}">{{ ucfirst($iz->status_wali) }}</span>
                    </td>
                    <td>
                        @php $kc = match($iz->status_kesiswaan) { 'disetujui' => 'badge-green', 'ditolak' => 'badge-red', default => 'badge-yellow' }; @endphp
                        <span class="badge {{ $kc }}">{{ ucfirst($iz->status_kesiswaan) }}</span>
                    </td>
                    <td>
                        @if($iz->surat_dokter)
                            <a href="{{ asset('storage/'.$iz->surat_dokter) }}" target="_blank"
                               style="color:var(--teal2);font-size:12px;font-weight:700;text-decoration:none;">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:3px;"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg> Lihat
                            </a>
                        @else
                            <span style="color:var(--text-m);font-size:12px;">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:32px;color:var(--text-m);"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--text-m)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:6px;"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg> Tidak ada data pengajuan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
