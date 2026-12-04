@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
@php
$totalGuru  = \App\Models\Guru::count();
$totalSiswa = \App\Models\Siswa::count();
$totalIzin  = \App\Models\Izin::whereDate('created_at', today())->count();
$pending    = \App\Models\Izin::where('status_wali', 'pending')->count();
$izinTerbaru = \App\Models\Izin::with('siswa')->latest()->take(8)->get();
@endphp

<!-- STAT CARDS -->
<div class="dash-grid">
    <div class="stat-card" style="--sc-bar: linear-gradient(90deg, var(--navy), var(--teal));">
        <div class="stat-icon" style="background:rgba(26,20,100,.07);"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1a1464" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
        <div class="stat-val">{{ $totalGuru }}</div>
        <div class="stat-label">Total Guru</div>
    </div>
    <div class="stat-card" style="--sc-bar: linear-gradient(90deg, var(--teal), var(--teal2));">
        <div class="stat-icon" style="background:rgba(138,203,208,.15);"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#8acbd0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg></div>
        <div class="stat-val">{{ $totalSiswa }}</div>
        <div class="stat-label">Total Siswa</div>
    </div>
    <div class="stat-card" style="--sc-bar: linear-gradient(90deg, var(--cream), #d4bd96);">
        <div class="stat-icon" style="background:rgba(232,213,176,.25);"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#a08050" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
        <div class="stat-val">{{ $totalIzin }}</div>
        <div class="stat-label">Izin Hari Ini</div>
        @if($pending > 0)
            <span class="stat-chip" style="background:#fef3c7;color:#d97706;">{{ $pending }} pending</span>
        @endif
    </div>
    <div class="stat-card" style="--sc-bar: linear-gradient(90deg, #22c55e, #4ade80);">
        <div class="stat-icon" style="background:rgba(34,197,94,.1);"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>
        <div class="stat-val">{{ \App\Models\Izin::where('status_kesiswaan','disetujui')->whereDate('created_at',today())->count() }}</div>
        <div class="stat-label">Disetujui Hari Ini</div>
    </div>
</div>

<!-- TWO COL -->
<div class="two-col">
    <div class="page-card" style="margin-bottom:0;">
        <div class="panel-head">
            <div class="panel-title"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:6px;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg> Pengajuan Terbaru</div>
            <a href="/admin/izin" class="panel-link">Lihat semua →</a>
        </div>
        @forelse($izinTerbaru as $iz)
            @php
                $svgIcon = $iz->jenis === 'sakit'
                    ? '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ca8a04" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><path d="M8 15v1a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6v-4"/><circle cx="20" cy="10" r="2"/></svg>'
                    : ($iz->jenis === 'dispensasi'
                        ? '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>'
                        : '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>');
                $finalStatus = $iz->status_kesiswaan !== 'pending' ? $iz->status_kesiswaan : $iz->status_wali;
                $badgeClass = match($finalStatus) { 'disetujui' => 'badge-green', 'ditolak' => 'badge-red', default => 'badge-yellow' };
                $badgeText  = match($finalStatus) { 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', default => 'Pending' };
            @endphp
            <div class="izin-row">
                <div class="izin-avatar">{!! $svgIcon !!}</div>
                <div class="izin-info">
                    <div class="izin-nama">{{ $iz->siswa->nama ?? '-' }}</div>
                    <div class="izin-meta">{{ $iz->siswa->kelas ?? '' }} · {{ \Carbon\Carbon::parse($iz->tanggal_mulai)->format('d M Y') }}</div>
                </div>
                <div class="izin-status"><span class="badge {{ $badgeClass }}">{{ $badgeText }}</span></div>
            </div>
        @empty
            <div style="text-align:center;padding:24px 0;color:var(--text-m);font-size:13px;"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--text-m)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="display:block;margin:0 auto 8px;"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg> Belum ada pengajuan</div>
        @endforelse
    </div>

    <div class="page-card" style="margin-bottom:0;">
        <div class="panel-head">
            <div class="panel-title"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:6px;"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg> Ringkasan</div>
        </div>
        <div class="quick-item">
            <div class="quick-left">
                <div class="quick-icon" style="background:rgba(26,20,100,.07);"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                <div><div class="quick-lbl">Menunggu Wali</div><div class="quick-sub">Perlu persetujuan</div></div>
            </div>
            <div class="quick-val" style="color:#d97706;">{{ \App\Models\Izin::where('status_wali','pending')->count() }}</div>
        </div>
        <div class="quick-item">
            <div class="quick-left">
                <div class="quick-icon" style="background:rgba(138,203,208,.15);"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#8acbd0" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>
                <div><div class="quick-lbl">Sudah di-ACC Wali</div><div class="quick-sub">Menunggu kesiswaan</div></div>
            </div>
            <div class="quick-val" style="color:var(--teal2);">{{ \App\Models\Izin::where('status_wali','disetujui')->where('status_kesiswaan','pending')->count() }}</div>
        </div>
        <div class="quick-item">
            <div class="quick-left">
                <div class="quick-icon" style="background:rgba(34,197,94,.1);"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="20 6 9 17 4 12"/></svg></div>
                <div><div class="quick-lbl">Selesai Diproses</div><div class="quick-sub">Semua waktu</div></div>
            </div>
            <div class="quick-val" style="color:#16a34a;">{{ \App\Models\Izin::where('status_kesiswaan','disetujui')->count() }}</div>
        </div>
        <div class="quick-item">
            <div class="quick-left">
                <div class="quick-icon" style="background:rgba(192,57,43,.08);"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></div>
                <div><div class="quick-lbl">Ditolak</div><div class="quick-sub">Semua waktu</div></div>
            </div>
            <div class="quick-val" style="color:#dc2626;">{{ \App\Models\Izin::where('status_wali','ditolak')->orWhere('status_kesiswaan','ditolak')->count() }}</div>
        </div>
    </div>
</div>

@endsection
