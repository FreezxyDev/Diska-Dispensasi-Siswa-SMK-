<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#3E6B52">
    <title>DISKA — Portal Guru</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Arvo:ital,wght@0,400;0,700;1,400&family=Coustard&family=Sanchez&display=swap" rel="stylesheet">

    {{-- Vite: CSS + JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- PWA --}}
    @include('partials.pwa-head')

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
            --fs-btn:15px; --fs-sub:19px; --fs-judul:26px;
            --r-lg:20px; --r-md:14px; --r-sm:10px;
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
            padding: 52px 20px 32px;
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
        .header-top { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:20px; }
        .header-salam { font-size:var(--fs-caption); color:rgba(255,255,255,.62); margin-bottom:4px; }
        .header-nama  { font-family:var(--f-judul); font-size:var(--fs-judul); font-weight:700; color:#fff; letter-spacing:-.3px; }
        .header-kelas { font-size:var(--fs-caption); color:rgba(255,255,255,.55); margin-top:4px; }

        .role-chip {
            display:inline-flex; align-items:center; gap:5px;
            margin-top:8px;
            background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.22);
            border-radius:20px; padding:4px 12px;
            font-size:11px; font-weight:700; color:rgba(255,255,255,.85);
            font-family: var(--f-sub);
        }

        .avatar-btn {
            width:44px; height:44px; border-radius:50%;
            background:rgba(255,255,255,.15); border:1.5px solid rgba(255,255,255,.28);
            display:flex; align-items:center; justify-content:center; flex-shrink:0;
            cursor:pointer; transition:var(--t);
        }
        .avatar-btn:active { background:rgba(255,255,255,.25); transform:scale(.95); }

        .stats { display:flex; gap:8px; }
        .stat {
            flex:1; background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.2);
            border-radius:14px; padding:10px 10px; text-align:center;
        }
        .stat-val { font-size:22px; font-weight:700; color:#fff; font-family:var(--f-judul); line-height:1; }
        .stat-lbl { font-size:var(--fs-caption); color:rgba(255,255,255,.6); margin-top:3px; }

        /* ── CONTENT ── */
        .content { padding: 16px; margin-top: 16px; }

        /* ── CARD ── */
        .card {
            background:var(--surface); border-radius:var(--r-lg);
            padding:18px; box-shadow:var(--shadow);
            border:1px solid var(--border); margin-bottom:14px;
        }
        .card-title {
            display:flex; align-items:center; gap:8px;
            font-size:var(--fs-caption); font-weight:700; color:var(--aksen);
            text-transform:uppercase; letter-spacing:1.2px; margin-bottom:14px;
            font-family:var(--f-sub);
        }
        .title-bar { width:3px; height:14px; background:var(--primer); border-radius:2px; flex-shrink:0; }

        /* ── IZIN CARD ── */
        .izin-card {
            background:var(--surface); border-radius:var(--r-lg);
            padding:16px; box-shadow:var(--shadow);
            border:1px solid var(--border);
            border-left:4px solid var(--border);
            margin-bottom:12px;
        }
        .izin-card.pending   { border-left-color:#f59e0b; }
        .izin-card.disetujui { border-left-color:#22c55e; }
        .izin-card.ditolak   { border-left-color:#ef4444; }

        .izin-top { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:10px; }
        .siswa-nama  { font-size:15px; font-weight:700; color:var(--teks); font-family:var(--f-body); }
        .siswa-kelas { font-size:var(--fs-caption); color:#6b8070; margin-top:2px; }

        .jenis-chip {
            display:inline-flex; align-items:center; gap:4px;
            font-size:10px; font-weight:700; padding:4px 10px; border-radius:20px;
            white-space:nowrap; font-family:var(--f-sub);
        }
        .chip-dispensasi { background:#ede9fe; color:#7c3aed; }
        .chip-sakit      { background:#fef9c3; color:#ca8a04; }
        .chip-izin       { background:#e0f2fe; color:#0284c7; }

        .izin-alasan {
            font-size:var(--fs-kecil); color:#555;
            padding:10px; background:var(--bg);
            border-radius:var(--r-sm); margin-bottom:10px; line-height:1.5;
        }
        .izin-tanggal { font-size:var(--fs-caption); color:#6b8070; margin-bottom:10px; }

        .status-row { display:flex; gap:6px; flex-wrap:wrap; margin-bottom:12px; }
        .badge {
            display:inline-flex; align-items:center; gap:4px;
            font-size:var(--fs-caption); font-weight:700; font-family:var(--f-sub);
            padding:4px 10px; border-radius:20px; letter-spacing:.3px;
        }
        .badge-pending   { background:var(--c-pending-bg); color:var(--c-pending-fg); }
        .badge-disetujui { background:var(--c-ok-bg);      color:var(--c-ok-fg); }
        .badge-ditolak   { background:var(--c-tolak-bg);   color:var(--c-tolak-fg); }

        .aksi-row { display:flex; gap:8px; flex-wrap:wrap; align-items:center; }
        .btn-acc {
            background:linear-gradient(135deg,#4ade80,#22c55e); color:white;
            border-radius:var(--r-sm); padding:9px 16px;
            font-size:var(--fs-kecil); font-weight:700;
            display:inline-flex; align-items:center; gap:5px;
            border:none; cursor:pointer; font-family:var(--f-body);
            box-shadow:0 4px 12px rgba(34,197,94,.3); transition:var(--t);
        }
        .btn-acc:active { transform:scale(.97); }
        .btn-tolak {
            background:linear-gradient(135deg,#f87171,#ef4444); color:white;
            border-radius:var(--r-sm); padding:9px 16px;
            font-size:var(--fs-kecil); font-weight:700;
            display:inline-flex; align-items:center; gap:5px;
            border:none; cursor:pointer; font-family:var(--f-body);
            box-shadow:0 4px 12px rgba(239,68,68,.25); transition:var(--t);
        }
        .btn-tolak:active { transform:scale(.97); }
        .btn-surat {
            background:rgba(125,184,122,.12); border:1px solid var(--border);
            color:var(--sekunder); border-radius:var(--r-sm);
            padding:9px 14px; text-decoration:none;
            font-size:var(--fs-caption); font-weight:700;
            display:inline-flex; align-items:center; gap:5px;
            font-family:var(--f-body);
        }

        .alert-success {
            background:#f0fdf4; border:1px solid #86efac;
            border-radius:var(--r-sm); padding:12px 14px;
            font-size:var(--fs-kecil); color:#16a34a; margin-bottom:14px;
        }

        .empty { text-align:center; padding:40px 0; color:#a0adb5; }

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
        .side-sub   { font-size:var(--fs-caption); color:rgba(255,255,255,.6); margin-top:3px; position:relative; z-index:1; }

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
        .ic-home   { background:linear-gradient(135deg,#d4e9f5,#a8d1eb); }
        .ic-daftar { background:linear-gradient(135deg,#e8e3fc,#ccc4f5); }
        .ic-logout { background:linear-gradient(135deg,#fdecea,#f5bebe); }

        .side-divider { height:1px; background:var(--border); margin:6px 16px; }

        /* ── STAT MINI di side menu ── */
        .side-stats { display:flex; gap:8px; padding:12px 16px; }
        .side-stat {
            flex:1; background:var(--bg); border-radius:var(--r-sm);
            padding:10px 8px; text-align:center; border:1px solid var(--border);
        }
        .side-stat-val { font-size:18px; font-weight:700; color:var(--sekunder); font-family:var(--f-judul); line-height:1; }
        .side-stat-lbl { font-size:10px; color:#7a9085; margin-top:3px; }

        /* Loading spinner */
        @keyframes spin { to { transform: rotate(360deg); } }
        .spinner {
            width:14px; height:14px;
            border:2px solid rgba(255,255,255,.4);
            border-top-color:white; border-radius:50%;
            animation:spin .6s linear infinite; display:inline-block;
        }
    </style>
</head>
<body>

@php
    $guru = Auth::user()->guru;
    if ($guru->role === 'wali_kelas') {
        $izins = \App\Models\Izin::with('siswa')
            ->whereHas('siswa', fn($q) => $q->where('kelas', $guru->kelas))
            ->latest()->get();
        $pendingCount   = $izins->where('status_wali', 'pending')->count();
        $disetujuiCount = $izins->where('status_wali', 'disetujui')->count();
        $ditolakCount   = $izins->where('status_wali', 'ditolak')->count();
    } else {
        $izins = \App\Models\Izin::with('siswa')
            ->where('status_wali', 'disetujui')->latest()->get();
        $pendingCount   = $izins->where('status_kesiswaan', 'pending')->count();
        $disetujuiCount = $izins->where('status_kesiswaan', 'disetujui')->count();
        $ditolakCount   = $izins->where('status_kesiswaan', 'ditolak')->count();
    }
    $roleLabel = $guru->role === 'wali_kelas'
        ? 'Wali Kelas ' . $guru->kelas
        : 'Kesiswaan';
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
        <div class="side-nama">{{ $guru->nama }}</div>
        <div class="side-sub">{{ $roleLabel }}</div>
    </div>

    {{-- Statistik mini --}}
    <div class="side-stats">
        <div class="side-stat">
            <div class="side-stat-val">{{ $pendingCount }}</div>
            <div class="side-stat-lbl">Menunggu</div>
        </div>
        <div class="side-stat">
            <div class="side-stat-val">{{ $disetujuiCount }}</div>
            <div class="side-stat-lbl">Disetujui</div>
        </div>
        <div class="side-stat">
            <div class="side-stat-val">{{ $ditolakCount }}</div>
            <div class="side-stat-lbl">Ditolak</div>
        </div>
    </div>

    <div class="side-body">
        <div class="side-section-title">Menu</div>

        <a href="/guru/home" class="side-item">
            <div class="side-item-ic ic-home">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            </div>
            Beranda
        </a>

        <a href="/guru/izin" class="side-item">
            <div class="side-item-ic ic-daftar">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6d28d9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            </div>
            Daftar Pengajuan
        </a>

        <div class="side-divider"></div>

        <form action="/logout-guru" method="POST" style="margin:0">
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

{{-- ── HEADER ── --}}
<div class="header">
    <div class="header-inner">
        <div class="header-top">
            <div>
                <div class="header-salam">Selamat datang kembali 👋</div>
                <div class="header-nama">{{ $guru->nama }}</div>
                <div class="header-kelas">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</div>
                <div class="role-chip">
                    @if($guru->role === 'wali_kelas')
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    @else
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    @endif
                    {{ $roleLabel }}
                </div>
            </div>
            <button class="avatar-btn" onclick="openSide()" aria-label="Menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.88)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                </svg>
            </button>
        </div>
        <div class="stats">
            <div class="stat"><div class="stat-val">{{ $pendingCount }}</div><div class="stat-lbl">Menunggu</div></div>
            <div class="stat"><div class="stat-val">{{ $disetujuiCount }}</div><div class="stat-lbl">Disetujui</div></div>
            <div class="stat"><div class="stat-val">{{ $ditolakCount }}</div><div class="stat-lbl">Ditolak</div></div>
        </div>
    </div>
</div>

{{-- ── CONTENT ── --}}
<div class="content">

    @if(session('success'))
        <div class="alert-success">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:4px;"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-title"><div class="title-bar"></div>Pengajuan Masuk</div>

        @forelse($izins as $d)
            @php
                $finalStatus = $guru->role === 'wali_kelas' ? $d->status_wali : $d->status_kesiswaan;
            @endphp

            <div class="izin-card {{ $finalStatus }}">
                <div class="izin-top">
                    <div>
                        <div class="siswa-nama">{{ $d->siswa->nama ?? '-' }}</div>
                        <div class="siswa-kelas">{{ $d->siswa->kelas ?? '' }} · NIS {{ $d->siswa->nis ?? '' }}</div>
                    </div>

                    <span class="jenis-chip chip-{{ $d->jenis }}">
                        @if($d->jenis === 'sakit')
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                        @elseif($d->jenis === 'dispensasi')
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        @else
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        @endif
                        {{ ucfirst($d->jenis) }}
                    </span>
                </div>

                <div class="izin-alasan">{{ $d->alasan }}</div>

                <div class="izin-tanggal">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:3px;"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    {{ \Carbon\Carbon::parse($d->tanggal_mulai)->format('d M Y') }}
                    @if($d->tanggal_mulai != $d->tanggal_selesai)
                        – {{ \Carbon\Carbon::parse($d->tanggal_selesai)->format('d M Y') }}
                    @endif
                </div>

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

                <div class="aksi-row">
                    @if($guru->role === 'wali_kelas' && $d->status_wali === 'pending')
                        <form method="POST" action="/izin/{{ $d->id }}/acc-wali" style="margin:0">
                            @csrf
                            <button type="submit" class="btn-acc">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                ACC
                            </button>
                        </form>
                        <form method="POST" action="/izin/{{ $d->id }}/tolak-wali" style="margin:0" onsubmit="return confirm('Tolak izin ini?')">
                            @csrf
                            <button type="submit" class="btn-tolak">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                Tolak
                            </button>
                        </form>
                    @endif
                    @if($guru->role === 'kesiswaan' && $d->status_wali === 'disetujui' && $d->status_kesiswaan === 'pending')
                        <form method="POST" action="/izin/{{ $d->id }}/acc-kesiswaan" style="margin:0">
                            @csrf
                            <button type="submit" class="btn-acc">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                ACC
                            </button>
                        </form>
                        <form method="POST" action="/izin/{{ $d->id }}/tolak-kesiswaan" style="margin:0" onsubmit="return confirm('Tolak izin ini?')">
                            @csrf
                            <button type="submit" class="btn-tolak">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                Tolak
                            </button>
                        </form>
                    @endif
                    @if($d->surat_dokter)
                        <a href="{{ asset('storage/'.$d->surat_dokter) }}" target="_blank" class="btn-surat">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                            Surat
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--border)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="display:block;margin:0 auto 10px;"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
                Tidak ada pengajuan masuk
            </div>
        @endforelse
    </div>

</div>

{{-- ── NAVBAR (gelap) ── --}}
<nav class="navbar">
    <a href="/guru/home" class="nav-item active" onmousedown="this.classList.add('pressed')" onmouseup="this.classList.remove('pressed')" ontouchstart="this.classList.add('pressed')" ontouchend="this.classList.remove('pressed')">
        <div class="nav-ic">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#7DB87A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
        </div>
        <span class="nav-lbl" style="color:#7DB87A">Beranda</span>
    </a>

    <a href="/guru/izin" class="nav-item" onmousedown="this.classList.add('pressed')" onmouseup="this.classList.remove('pressed')" ontouchstart="this.classList.add('pressed')" ontouchend="this.classList.remove('pressed')">
        <div class="nav-ic">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.45)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
            </svg>
        </div>
        <span class="nav-lbl">Pengajuan</span>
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
let startX = 0;
document.getElementById('sideMenu').addEventListener('touchstart', e => { startX = e.touches[0].clientX; });
document.getElementById('sideMenu').addEventListener('touchend', e => {
    if (e.changedTouches[0].clientX - startX > 60) closeSide();
});
</script>

@include('partials.pwa-scripts')
</body>
</html>