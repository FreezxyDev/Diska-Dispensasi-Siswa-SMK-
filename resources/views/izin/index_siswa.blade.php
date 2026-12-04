<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    @include('partials.pwa-head')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#3E6B52">
    <title>DISKA — Riwayat Izin</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Arvo:ital,wght@0,400;0,700;1,400&family=Coustard&family=Sanchez&display=swap" rel="stylesheet">

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --bg:          #DFF2E1;
            --surface:     #FFFFFF;
            --primer:      #7DB87A;
            --sekunder:    #3E6B52;
            --hover:       #2D5040;
            --aksen:       #1B3A52;
            --aksen-light: #EBF4F9;
            --teks:        #2C3E35;
            --border:      #C4DECA;
            --safe-b:      max(16px, env(safe-area-inset-bottom));

            --c-pending-bg:#FFF7E0; --c-pending-fg:#996600;
            --c-ok-bg:     #E0F5E8; --c-ok-fg:    #1E6B35;
            --c-tolak-bg:  #FDECEA; --c-tolak-fg: #B02020;

            --f-judul: 'Arvo', Georgia, serif;
            --f-sub:   'Coustard', Georgia, serif;
            --f-body:  'Sanchez', Georgia, serif;

            --fs-caption:12px; --fs-kecil:13px; --fs-body:15px;
            --fs-btn:15px; --r-lg:20px; --r-md:14px; --r-sm:10px;
            --shadow: 0 8px 28px rgba(30,60,40,.11);
            --t: all .22s ease;
        }
        *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
        body {
            font-family: var(--f-body);
            font-size: var(--fs-body);
            background: var(--bg);
            color: var(--teks);
            min-height: 100vh;
            padding-bottom: calc(68px + var(--safe-b));
        }

        /* ── HEADER ── */
        .header {
            background: linear-gradient(150deg, var(--sekunder) 0%, #2a4d3e 55%, var(--hover) 100%);
            padding: 52px 20px 28px;
            position: relative; overflow: hidden;
        }
        .header::before {
            content:''; position:absolute; top:-60px; right:-40px;
            width:210px; height:210px; border-radius:50%;
            background:radial-gradient(circle,rgba(27,58,82,.25) 0%,transparent 65%);
        }
        .header::after {
            content:''; position:absolute; bottom:-50px; left:-20px;
            width:150px; height:150px; border-radius:50%;
            background:radial-gradient(circle,rgba(125,184,122,.18) 0%,transparent 65%);
        }
        .header-inner { position:relative; z-index:1; }
        .header-top { display:flex; align-items:center; gap:12px; }
        .back-btn {
            width:38px; height:38px; flex-shrink:0;
            background:rgba(255,255,255,.13); border:1px solid rgba(255,255,255,.22);
            border-radius:var(--r-sm);
            display:flex; align-items:center; justify-content:center;
            text-decoration:none;
        }
        .back-btn:active { background:rgba(255,255,255,.22); }
        .header-title { font-family:var(--f-judul); font-size:20px; font-weight:700; color:#fff; }
        .header-sub   { font-size:var(--fs-caption); color:rgba(255,255,255,.6); margin-top:2px; }

        /* ── CONTENT ── */
        .content { padding: 16px; }

        /* ── ALERTS ── */
        .alert-success {
            background:#f0fdf4; border:1px solid #86efac;
            border-radius:var(--r-sm); padding:12px 14px;
            font-size:var(--fs-kecil); color:#16a34a; margin-bottom:14px;
            display:flex; align-items:center; gap:8px;
        }
        .alert-error {
            background:#fdecea; border:1px solid #f5bebe;
            border-radius:var(--r-sm); padding:12px 14px;
            font-size:var(--fs-kecil); color:var(--c-tolak-fg); margin-bottom:14px;
        }

        /* ── TOMBOL AJUKAN ── */
        .btn-ajukan {
            display:flex; align-items:center; justify-content:center; gap:10px;
            background:linear-gradient(135deg, var(--primer), var(--sekunder));
            color:white; border-radius:var(--r-lg); padding:14px;
            text-decoration:none; font-size:var(--fs-btn); font-weight:700;
            font-family:var(--f-sub);
            margin-bottom:16px;
            box-shadow:0 8px 24px rgba(62,107,82,.28);
            transition:var(--t);
        }
        .btn-ajukan:active { transform:scale(.98); }

        /* ── IZIN CARD ── */
        .izin-card {
            background:var(--surface);
            border-radius:var(--r-lg);
            padding:18px;
            margin-bottom:14px;
            box-shadow:var(--shadow);
            border:1px solid var(--border);
            border-top:4px solid var(--border);
            transition:var(--t);
        }
        .izin-card.pending   { border-top-color:#f59e0b; }
        .izin-card.disetujui { border-top-color:#22c55e; }
        .izin-card.ditolak   { border-top-color:#ef4444; }

        /* Card top row */
        .izin-top { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px; }
        .izin-meta { display:flex; align-items:center; gap:10px; }
        .izin-icon-wrap {
            width:42px; height:42px; border-radius:var(--r-md);
            display:flex; align-items:center; justify-content:center; flex-shrink:0;
        }
        .icon-dispensasi { background:#ede9fe; }
        .icon-sakit      { background:#fef9c3; }
        .icon-izin       { background:#e0f2fe; }

        .izin-jenis   { font-size:var(--fs-body); font-weight:700; color:var(--teks); text-transform:capitalize; font-family:var(--f-body); }
        .izin-tanggal { font-size:var(--fs-caption); color:#6b8070; margin-top:2px; }

        .jenis-chip {
            font-size:10px; font-weight:700; padding:4px 10px; border-radius:20px;
            font-family:var(--f-sub); white-space:nowrap;
        }
        .chip-dispensasi { background:#ede9fe; color:#7c3aed; }
        .chip-sakit      { background:#fef9c3; color:#ca8a04; }
        .chip-izin       { background:#e0f2fe; color:#0284c7; }

        /* Alasan */
        .izin-alasan {
            font-size:var(--fs-kecil); color:#6b8070;
            background:var(--bg); border-radius:var(--r-sm);
            padding:10px 12px; margin-bottom:12px; line-height:1.5;
        }

        /* Status badges */
        .status-row { display:flex; gap:6px; flex-wrap:wrap; margin-bottom:12px; }
        .badge {
            display:inline-flex; align-items:center; gap:4px;
            font-size:var(--fs-caption); font-weight:700; font-family:var(--f-sub);
            padding:4px 10px; border-radius:20px; letter-spacing:.3px;
        }
        .badge-pending   { background:var(--c-pending-bg); color:var(--c-pending-fg); }
        .badge-disetujui { background:var(--c-ok-bg);      color:var(--c-ok-fg); }
        .badge-ditolak   { background:var(--c-tolak-bg);   color:var(--c-tolak-fg); }

        /* Catatan penolakan */
        .catatan-box {
            background:var(--c-tolak-bg); border:1px solid #f5bebe;
            border-radius:var(--r-sm); padding:10px 12px;
            font-size:var(--fs-caption); color:var(--c-tolak-fg);
            margin-bottom:10px; line-height:1.4;
        }
        .catatan-box strong { display:block; margin-bottom:2px; font-family:var(--f-sub); }

        /* Aksi surat */
        .action-row { display:flex; gap:8px; flex-wrap:wrap; align-items:center; }
        .btn-link {
            display:inline-flex; align-items:center; gap:5px;
            font-size:var(--fs-caption); font-weight:700; font-family:var(--f-sub);
            padding:8px 14px; border-radius:var(--r-sm);
            text-decoration:none; transition:var(--t);
            border:none; cursor:pointer; font-family:inherit;
        }
        .btn-surat  { background:rgba(125,184,122,.14); color:var(--sekunder); border:1px solid var(--border); }
        .btn-pdf    {
            background:linear-gradient(135deg, var(--primer), var(--sekunder));
            color:white; box-shadow:0 4px 14px rgba(62,107,82,.25);
        }
        .btn-pdf:active { transform:scale(.97); }
        .btn-upload {
            background:transparent; border:1.5px dashed var(--border);
            color:var(--sekunder);
        }
        .btn-upload:hover { border-color:var(--primer); background:rgba(125,184,122,.08); }

        /* Upload inline form */
        .upload-inline {
            margin-top:10px;
            background:var(--bg);
            border-radius:var(--r-sm);
            padding:14px;
            display:none;
        }
        .upload-inline.open { display:block; }
        .upload-inline input[type="file"] {
            width:100%; padding:10px 12px;
            border:1.5px dashed var(--border);
            border-radius:var(--r-sm);
            background:var(--surface);
            font-size:var(--fs-kecil); color:var(--teks);
            margin-bottom:10px;
        }
        .upload-inline .btn-kirim {
            width:100%; padding:11px;
            background:linear-gradient(135deg, var(--primer), var(--sekunder));
            color:white; border:none; border-radius:var(--r-sm);
            font-size:var(--fs-kecil); font-weight:700;
            cursor:pointer; font-family:var(--f-sub);
        }

        /* Empty state */
        .empty { text-align:center; padding:60px 0; color:#a0adb5; }
        .empty-icon { margin-bottom:16px; }

        /* ── NAVBAR (gelap) ── */
        .navbar {
            position:fixed; bottom:0; left:0; right:0;
            background: linear-gradient(180deg, #243830 0%, #1a2b24 100%);
            border-top:1px solid rgba(255,255,255,.07);
            display:flex; justify-content:space-around; align-items:center;
            padding:4px 0 var(--safe-b);
            box-shadow:0 -6px 24px rgba(0,0,0,.25); z-index:100;
        }
        .nav-item {
            display:flex; flex-direction:column; align-items:center; gap:2px;
            text-decoration:none; cursor:pointer; background:none; border:none;
            font-family:inherit; min-width:52px; padding:4px 0;
            transition: transform .15s ease, background .15s ease;
            border-radius:12px;
        }
        .nav-item:active, .nav-item.pressed {
            transform: translateY(-4px) scale(1.08);
            background: rgba(255,255,255,.08);
        }
        .nav-ic {
            width:32px; height:32px; border-radius:10px;
            display:flex; align-items:center; justify-content:center;
            transition: background .15s ease;
        }
        .nav-item.active .nav-ic { background:rgba(125,184,122,.2); }
        .nav-lbl { font-size:9px; font-weight:700; color:rgba(255,255,255,.38); font-family:var(--f-sub); letter-spacing:.3px; transition:color .15s; }
        .nav-item.active .nav-lbl { color:var(--primer); }

        /* ── SIDE MENU ── */
        .side-overlay {
            position:fixed; inset:0; background:rgba(0,0,0,.45);
            z-index:300; opacity:0; pointer-events:none;
            transition: opacity .3s ease;
        }
        .side-overlay.open { opacity:1; pointer-events:all; }

        .side-menu {
            position:fixed; top:0; right:0; bottom:0;
            width:280px; max-width:85vw;
            background:var(--surface);
            z-index:400; transform:translateX(100%);
            transition: transform .3s cubic-bezier(.4,0,.2,1);
            display:flex; flex-direction:column;
            box-shadow:-8px 0 40px rgba(0,0,0,.2);
        }
        .side-menu.open { transform:translateX(0); }

        .side-header {
            background: linear-gradient(150deg, var(--sekunder) 0%, #2a4d3e 60%, var(--hover) 100%);
            padding: 52px 20px 24px;
            position: relative; overflow:hidden;
        }
        .side-header::before {
            content:''; position:absolute; top:-40px; right:-40px;
            width:130px; height:130px; border-radius:50%;
            background:radial-gradient(circle,rgba(27,58,82,.3) 0%,transparent 65%);
        }
        .side-avatar {
            width:56px; height:56px; border-radius:50%;
            background:rgba(255,255,255,.18); border:2px solid rgba(255,255,255,.3);
            display:flex; align-items:center; justify-content:center;
            margin-bottom:12px; position:relative; z-index:1;
        }
        .side-nama  { font-family:var(--f-judul); font-size:18px; font-weight:700; color:#fff; position:relative; z-index:1; }
        .side-kelas { font-size:var(--fs-caption); color:rgba(255,255,255,.6); margin-top:3px; position:relative; z-index:1; }

        .side-close {
            position:absolute; top:16px; right:16px;
            width:34px; height:34px; border-radius:50%;
            background:rgba(255,255,255,.15); border:none; cursor:pointer;
            display:flex; align-items:center; justify-content:center;
            transition:var(--t); z-index:2;
        }
        .side-close:active { background:rgba(255,255,255,.25); }

        .side-body { flex:1; overflow-y:auto; padding:12px 0; }

        .side-section-title {
            font-size:10px; font-weight:700; color:#9bb0a5;
            text-transform:uppercase; letter-spacing:1.2px;
            padding:10px 20px 4px; font-family:var(--f-sub);
        }

        .side-item {
            display:flex; align-items:center; gap:14px;
            padding:13px 20px; text-decoration:none; color:var(--teks);
            font-size:var(--fs-kecil); font-weight:600; font-family:var(--f-body);
            transition:var(--t); cursor:pointer; border:none; background:none; width:100%;
        }
        .side-item:active, .side-item:hover { background:rgba(62,107,82,.07); }
        .side-item.danger { color:#B02020; }
        .side-item.danger:active { background:rgba(176,32,32,.06); }

        .side-item-ic {
            width:38px; height:38px; flex-shrink:0; border-radius:var(--r-sm);
            display:flex; align-items:center; justify-content:center;
        }
        .ic-profil   { background:linear-gradient(135deg,#d4e9f5,#a8d1eb); }
        .ic-stat     { background:linear-gradient(135deg,#c4efca,#9dd6a4); }
        .ic-riwayat  { background:linear-gradient(135deg,#e8e3fc,#ccc4f5); }
        .ic-ajukan   { background:linear-gradient(135deg,#fff3cd,#ffe08a); }
        .ic-logout   { background:linear-gradient(135deg,#fdecea,#f5bebe); }

        .side-divider { height:1px; background:var(--border); margin:6px 16px; }

        .side-stats { display:flex; gap:8px; padding:12px 16px; }
        .side-stat {
            flex:1; background:var(--bg); border-radius:var(--r-sm);
            padding:10px 8px; text-align:center; border:1px solid var(--border);
        }
        .side-stat-val { font-size:18px; font-weight:700; color:var(--sekunder); font-family:var(--f-judul); line-height:1; }
        .side-stat-lbl { font-size:10px; color:#7a9085; margin-top:3px; }
    </style>
</head>
<body>
    @php
    $siswa     = Auth::user()->siswa;
    $sid       = $siswa->id;
    $totalIzin = \App\Models\Izin::where('siswa_id',$sid)->count();
    $disetujui = \App\Models\Izin::where('siswa_id',$sid)->where('status_kesiswaan','disetujui')->count();
    $pending   = \App\Models\Izin::where('siswa_id',$sid)->where('status_wali','pending')->count();
    $last      = \App\Models\Izin::where('siswa_id',$sid)->latest()->first();
@endphp

{{-- ── SIDE OVERLAY ── --}}
<div class="side-overlay" id="sideOverlay" onclick="closeSide()"></div>

{{-- ── SIDE MENU ── --}}
<div class="side-menu" id="sideMenu">
    <div class="side-header">
        <button class="side-close" onclick="closeSide()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="side-avatar">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
            </svg>
        </div>
        <div class="side-nama">{{ $siswa->nama }}</div>
        <div class="side-kelas">Kelas {{ $siswa->kelas }} · NIS {{ $siswa->nis ?? '-' }}</div>
    </div>

    <div class="side-stats">
        <div class="side-stat">
            <div class="side-stat-val">{{ $totalIzin }}</div>
            <div class="side-stat-lbl">Total Izin</div>
        </div>
        <div class="side-stat">
            <div class="side-stat-val">{{ $disetujui }}</div>
            <div class="side-stat-lbl">Disetujui</div>
        </div>
        <div class="side-stat">
            <div class="side-stat-val">{{ $pending }}</div>
            <div class="side-stat-lbl">Menunggu</div>
        </div>
    </div>

    <div class="side-body">
        <div class="side-section-title">Menu</div>

        <a href="/siswa/home" class="side-item">
            <div class="side-item-ic ic-profil">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            </div>
            Beranda
        </a>

        <a href="/siswa/izin/create" class="side-item">
            <div class="side-item-ic ic-ajukan">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#b45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            </div>
            Ajukan Dispensasi
        </a>

        <a href="/siswa/izin" class="side-item">
            <div class="side-item-ic ic-riwayat">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6d28d9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            </div>
            Riwayat Izin
        </a>

        <div class="side-section-title">Statistik</div>

        <a href="/siswa/izin" class="side-item">
            <div class="side-item-ic ic-stat">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#15803d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </div>
            Statistik Kehadiran
        </a>

        <div class="side-divider"></div>

        <form action="/logout-siswa" method="POST" style="margin:0">
            @csrf
            <button type="submit" class="side-item danger">
                <div class="side-item-ic ic-logout">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#B02020" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </div>
                Keluar
            </button>
        </form>
    </div>
</div>

<!-- ── HEADER ── -->
<div class="header">
    <div class="header-inner">
        <div class="header-top">
            <a href="/siswa/home" class="back-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </a>
            <div>
                <div class="header-title">Riwayat Izin</div>
                <div class="header-sub">{{ Auth::user()->siswa->nama }}</div>
            </div>
        </div>
    </div>
</div>


<div class="content">

    @if(session('success'))
        <div class="alert-success">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <a href="/siswa/izin/create" class="btn-ajukan">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>
        </svg>
        Ajukan Dispensasi Baru
    </a>

    @forelse($data as $d)
        @php
            $finalStatus = $d->status_kesiswaan !== 'pending' ? $d->status_kesiswaan : $d->status_wali;
            $fullyApproved = ($d->status_wali === 'disetujui' && $d->status_kesiswaan === 'disetujui');
            $iconColor = $d->jenis === 'dispensasi' ? '#7c3aed' : ($d->jenis === 'sakit' ? '#ca8a04' : '#0284c7');
        @endphp

        <div class="izin-card {{ $finalStatus }}">

            <!-- Top -->
            <div class="izin-top">
                <div class="izin-meta">
                    <div class="izin-icon-wrap icon-{{ $d->jenis }}">
                        @if($d->jenis === 'dispensasi')
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ $iconColor }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                            </svg>
                        @elseif($d->jenis === 'sakit')
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ $iconColor }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                            </svg>
                        @else
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ $iconColor }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                        @endif
                    </div>
                    <div>
                        <div class="izin-jenis">{{ ucfirst($d->jenis) }}</div>
                        <div class="izin-tanggal">
                            {{ \Carbon\Carbon::parse($d->tanggal_mulai)->format('d M Y') }}
                            @if($d->tanggal_mulai != $d->tanggal_selesai)
                                – {{ \Carbon\Carbon::parse($d->tanggal_selesai)->format('d M Y') }}
                            @endif
                        </div>
                    </div>
                </div>
                <span class="jenis-chip chip-{{ $d->jenis }}">{{ ucfirst($d->jenis) }}</span>
            </div>

            <!-- Alasan -->
            <div class="izin-alasan">{{ $d->alasan }}</div>

            <!-- Status badges -->
            <div class="status-row">
                <span class="badge badge-{{ $d->status_wali }}">
                    @if($d->status_wali === 'disetujui') ✓
                    @elseif($d->status_wali === 'ditolak') ✕
                    @else ◷ @endif
                    Wali: {{ ucfirst($d->status_wali) }}
                </span>
                <span class="badge badge-{{ $d->status_kesiswaan }}">
                    @if($d->status_kesiswaan === 'disetujui') ✓
                    @elseif($d->status_kesiswaan === 'ditolak') ✕
                    @else ◷ @endif
                    Kesiswaan: {{ ucfirst($d->status_kesiswaan) }}
                </span>
            </div>

            {{-- Catatan penolakan --}}
            @if($d->status_wali === 'ditolak' && $d->catatan_wali)
                <div class="catatan-box">
                    <strong>Catatan Wali Kelas:</strong>
                    {{ $d->catatan_wali }}
                </div>
            @endif
            @if($d->status_kesiswaan === 'ditolak' && $d->catatan_kesiswaan)
                <div class="catatan-box">
                    <strong>Catatan Kesiswaan:</strong>
                    {{ $d->catatan_kesiswaan }}
                </div>
            @endif

            <!-- Aksi -->
            <div class="action-row">
                @if($d->surat_dokter)
                    <a href="{{ asset('storage/'.$d->surat_dokter) }}" target="_blank" class="btn-link btn-surat">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/>
                        </svg>
                        Bukti
                    </a>
                @endif

                @if($d->surat_pendukung)
                    <a href="{{ asset('storage/'.$d->surat_pendukung) }}" target="_blank" class="btn-link btn-surat">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                        </svg>
                        Surat Pendukung
                    </a>
                @elseif($d->status_wali === 'pending')
                    <button class="btn-link btn-upload" onclick="toggleUpload('upload-{{ $d->id }}')">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 5 5 12"/>
                        </svg>
                        + Surat Pendukung
                    </button>
                @endif

                @if($fullyApproved)
                    <a href="/siswa/izin/{{ $d->id }}/pdf" class="btn-link btn-pdf">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                            <line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/>
                        </svg>
                        Unduh PDF
                    </a>
                @endif
            </div>

            {{-- Form upload surat pendukung inline --}}
            @if($d->status_wali === 'pending')
                <div class="upload-inline" id="upload-{{ $d->id }}">
                    <form action="/siswa/izin/{{ $d->id }}/upload-surat" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="surat_pendukung" accept=".jpg,.jpeg,.png,.pdf" required>
                        <button type="submit" class="btn-kirim">Unggah Surat Pendukung</button>
                    </form>
                </div>
            @endif

        </div>
    @empty
        <div class="empty">
            <div class="empty-icon">
                <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="var(--border)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="display:block;margin:0 auto;">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
            </div>
            <div style="font-size:var(--fs-kecil);font-weight:700;color:#6b8070;margin-bottom:4px;">Belum ada riwayat izin</div>
            <div style="font-size:var(--fs-caption);">Ajukan dispensasi pertamamu sekarang</div>
        </div>
    @endforelse

</div>

<!-- ── NAVBAR (gelap) ── -->
<nav class="navbar">
    <a href="/siswa/home" class="nav-item" onmousedown="this.classList.add('pressed')" onmouseup="this.classList.remove('pressed')" ontouchstart="this.classList.add('pressed')" ontouchend="this.classList.remove('pressed')">
        <div class="nav-ic">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.45)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
        </div>
        <span class="nav-lbl">Beranda</span>
    </a>

    <a href="/siswa/izin/create" class="nav-item" onmousedown="this.classList.add('pressed')" onmouseup="this.classList.remove('pressed')" ontouchstart="this.classList.add('pressed')" ontouchend="this.classList.remove('pressed')">
        <div class="nav-ic">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.45)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>
            </svg>
        </div>
        <span class="nav-lbl">Ajukan</span>
    </a>

    <a href="/siswa/izin" class="nav-item active" onmousedown="this.classList.add('pressed')" onmouseup="this.classList.remove('pressed')" ontouchstart="this.classList.add('pressed')" ontouchend="this.classList.remove('pressed')">
        <div class="nav-ic">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#7DB87A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
            </svg>
        </div>
        <span class="nav-lbl" style="color:#7DB87A">Riwayat</span>
    </a>

    <button class="nav-item" onclick="openSide()" onmousedown="this.classList.add('pressed')" onmouseup="this.classList.remove('pressed')" ontouchstart="this.classList.add('pressed')" ontouchend="this.classList.remove('pressed')">
        <div class="nav-ic">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.45)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </div>
        <span class="nav-lbl">Menu</span>
    </button>
</nav>

<script>
function toggleUpload(id) {
    document.getElementById(id).classList.toggle('open');
}
function openSide() {
    document.getElementById('sideMenu').classList.add('open');
    document.getElementById('sideOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeSide() {
    document.getElementById('sideMenu').classList.remove('open');
    document.getElementById('sideOverlay').classList.remove('open');
    document.body.style.overflow = '';
}
// Swipe to close
let startX = 0;
document.getElementById('sideMenu').addEventListener('touchstart', e => { startX = e.touches[0].clientX; });
document.getElementById('sideMenu').addEventListener('touchend', e => {
    if (e.changedTouches[0].clientX - startX > 60) closeSide();
});
</script>


@include('partials.pwa-scripts')
</body>
</html>