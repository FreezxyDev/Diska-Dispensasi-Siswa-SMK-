<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#3E6B52">
    <title>DISKA — Daftar Dispensasi</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Arvo:ital,wght@0,400;0,700;1,400&family=Coustard&family=Sanchez&display=swap" rel="stylesheet">

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
        .header-top { display:flex; align-items:center; gap:12px; margin-bottom:10px; }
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

        .role-chip {
            display:inline-flex; align-items:center; gap:5px;
            background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.22);
            border-radius:20px; padding:4px 12px; margin-top:8px;
            font-size:11px; font-weight:700; color:rgba(255,255,255,.85);
            font-family:var(--f-sub);
        }

        /* ── CONTENT ── */
        .content { padding: 16px; }

        /* ── ALERTS ── */
        .alert-success {
            background:#f0fdf4; border:1px solid #86efac;
            border-radius:var(--r-sm); padding:12px 14px;
            font-size:var(--fs-kecil); color:#16a34a; margin-bottom:14px;
            display:flex; align-items:center; gap:8px;
        }

        /* ── FILTER TABS ── */
        .filter-row {
            display:flex; gap:8px; overflow-x:auto;
            padding-bottom:4px; margin-bottom:16px;
            scrollbar-width:none;
        }
        .filter-row::-webkit-scrollbar { display:none; }
        .filter-chip {
            flex-shrink:0; padding:7px 15px;
            border-radius:20px; font-size:var(--fs-caption); font-weight:700;
            border:1.5px solid var(--border);
            background:var(--surface); color:#9ca3af;
            cursor:pointer; transition:var(--t); white-space:nowrap;
            font-family:var(--f-sub);
        }
        .filter-chip.active {
            background:var(--sekunder);
            border-color:var(--sekunder);
            color:white;
        }

        /* ── IZIN CARD ── */
        .izin-card {
            background:var(--surface); border-radius:var(--r-lg);
            padding:16px; margin-bottom:12px;
            box-shadow:var(--shadow);
            border:1px solid var(--border);
            border-top:4px solid var(--border);
            transition:var(--t);
        }
        .izin-card.pending   { border-top-color:#f59e0b; }
        .izin-card.disetujui { border-top-color:#22c55e; }
        .izin-card.ditolak   { border-top-color:#ef4444; }

        .izin-top { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:10px; }
        .izin-meta { display:flex; align-items:center; gap:10px; }
        .izin-icon-wrap {
            width:42px; height:42px; border-radius:var(--r-md);
            display:flex; align-items:center; justify-content:center; flex-shrink:0;
        }
        .icon-dispensasi { background:#ede9fe; }
        .icon-sakit      { background:#fef9c3; }
        .icon-izin       { background:#e0f2fe; }

        .izin-nama   { font-size:var(--fs-body); font-weight:700; color:var(--teks); font-family:var(--f-body); }
        .izin-kelas  { font-size:var(--fs-caption); color:#6b8070; margin-top:2px; }

        .jenis-chip {
            font-size:10px; font-weight:700; padding:4px 10px; border-radius:20px;
            flex-shrink:0; font-family:var(--f-sub);
            display:inline-flex; align-items:center; gap:4px;
        }
        .chip-dispensasi { background:#ede9fe; color:#7c3aed; }
        .chip-sakit      { background:#fef9c3; color:#ca8a04; }
        .chip-izin       { background:#e0f2fe; color:#0284c7; }

        .izin-tanggal-row {
            display:flex; align-items:center; gap:6px;
            font-size:var(--fs-caption); color:#6b8070; margin-bottom:10px;
        }

        .izin-alasan {
            font-size:var(--fs-kecil); color:#555;
            background:var(--bg); border-radius:var(--r-sm);
            padding:10px 12px; margin-bottom:12px; line-height:1.5;
        }

        .status-row { display:flex; gap:6px; flex-wrap:wrap; margin-bottom:12px; }
        .badge {
            display:inline-flex; align-items:center; gap:4px;
            font-size:var(--fs-caption); font-weight:700; font-family:var(--f-sub);
            padding:4px 10px; border-radius:20px; letter-spacing:.3px;
        }
        .badge-pending   { background:var(--c-pending-bg); color:var(--c-pending-fg); }
        .badge-disetujui { background:var(--c-ok-bg);      color:var(--c-ok-fg); }
        .badge-ditolak   { background:var(--c-tolak-bg);   color:var(--c-tolak-fg); }

        /* Aksi tombol */
        .aksi-row { display:flex; gap:8px; flex-wrap:wrap; align-items:center; }
        .btn-aksi {
            display:inline-flex; align-items:center; gap:5px;
            font-size:var(--fs-kecil); font-weight:700;
            padding:9px 16px; border-radius:var(--r-sm);
            border:none; cursor:pointer; font-family:var(--f-body);
            transition:var(--t); text-decoration:none;
        }
        .btn-acc {
            background:linear-gradient(135deg,#4ade80,#22c55e); color:white;
            box-shadow:0 4px 12px rgba(34,197,94,.3);
        }
        .btn-acc:active { transform:scale(.97); }
        .btn-tolak {
            background:linear-gradient(135deg,#f87171,#ef4444); color:white;
            box-shadow:0 4px 12px rgba(239,68,68,.25);
        }
        .btn-tolak:active { transform:scale(.97); }
        .btn-surat {
            background:rgba(125,184,122,.12); border:1px solid var(--border);
            color:var(--sekunder);
        }

        .aksi-berhasil {
            display:inline-flex; align-items:center; gap:6px;
            font-size:var(--fs-kecil); font-weight:700; color:#16a34a;
            background:#f0fdf4; border-radius:var(--r-sm); padding:9px 14px;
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
        .ic-home     { background:linear-gradient(135deg,#d4e9f5,#a8d1eb); }
        .ic-daftar   { background:linear-gradient(135deg,#e8e3fc,#ccc4f5); }
        .ic-logout   { background:linear-gradient(135deg,#fdecea,#f5bebe); }

        .side-divider { height:1px; background:var(--border); margin:6px 16px; }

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

@php $guru = Auth::user()->guru;
    $roleLabel = $guru->role === 'wali_kelas' ? 'Wali Kelas ' . $guru->kelas : 'Kesiswaan';
    $pendingCount   = $data->where('status_wali','pending')->count();
    $disetujuiCount = $data->where('status_wali','disetujui')->count();
    $ditolakCount   = $data->where('status_wali','ditolak')->count();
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
        <div class="side-kelas">{{ $roleLabel }}</div>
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


<!-- HEADER -->
<div class="header">
    <div class="header-inner">
        <div class="header-top">
            <a href="/guru/home" class="back-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.9)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </a>
            <div>
                <div class="header-title">Daftar Pengajuan</div>
                <div class="header-sub">{{ $guru->nama }}</div>
            </div>
        </div>
        <div class="role-chip">
            @if($guru->role === 'wali_kelas')
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            @else
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            @endif
            {{ $roleLabel }}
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

    {{-- Filter tabs --}}
    <div class="filter-row">
        <div class="filter-chip active" onclick="filterKartu('semua', this)">Semua</div>
        <div class="filter-chip" onclick="filterKartu('pending', this)">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:3px;"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Menunggu
        </div>
        <div class="filter-chip" onclick="filterKartu('disetujui', this)">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:3px;"><polyline points="20 6 9 17 4 12"/></svg>
            Disetujui
        </div>
        <div class="filter-chip" onclick="filterKartu('ditolak', this)">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:3px;"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            Ditolak
        </div>
    </div>

    @forelse($data as $d)
        @php
            $finalStatus = $d->status_kesiswaan !== 'pending'
                ? $d->status_kesiswaan
                : $d->status_wali;
            $iconColor = $d->jenis === 'dispensasi' ? '#7c3aed' : ($d->jenis === 'sakit' ? '#ca8a04' : '#0284c7');
        @endphp

        <div class="izin-card {{ $finalStatus }}" data-status="{{ $finalStatus }}">

            <!-- Top: nama + chip jenis -->
            <div class="izin-top">
                <div class="izin-meta">
                    <div class="izin-icon-wrap icon-{{ $d->jenis }}">
                        @if($d->jenis === 'dispensasi')
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ $iconColor }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/>
                                <line x1="16" y1="17" x2="8" y2="17"/>
                            </svg>
                        @elseif($d->jenis === 'sakit')
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ $iconColor }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                            </svg>
                        @else
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ $iconColor }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                        @endif
                    </div>
                    <div>
                        <div class="izin-nama">{{ $d->siswa->nama ?? '-' }}</div>
                        <div class="izin-kelas">{{ $d->siswa->kelas ?? '' }} · NIS {{ $d->siswa->nis ?? '' }}</div>
                    </div>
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

            <!-- Tanggal -->
            <div class="izin-tanggal-row">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                {{ \Carbon\Carbon::parse($d->tanggal_mulai)->format('d M Y') }}
                @if($d->tanggal_mulai != $d->tanggal_selesai)
                    — {{ \Carbon\Carbon::parse($d->tanggal_selesai)->format('d M Y') }}
                @endif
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

            @if($d->surat_dokter || $d->surat_pendukung)
                <div class="aksi-row" style="margin-bottom:12px;">
                    @if($d->surat_dokter)
                        <a href="{{ asset('storage/'.$d->surat_dokter) }}" target="_blank" class="btn-aksi btn-surat">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                            Bukti Surat
                        </a>
                    @endif
                    @if($d->surat_pendukung)
                        <a href="{{ asset('storage/'.$d->surat_pendukung) }}" target="_blank" class="btn-aksi btn-surat">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            Surat Pendukung
                        </a>
                    @endif
                </div>
            @endif

            {{-- Tombol aksi guru --}}
            <div class="aksi-row" id="aksi-{{ $d->id }}">

                {{-- Wali Kelas --}}
                @if($guru->role === 'wali_kelas' && $d->status_wali === 'pending')
                    <button class="btn-aksi btn-acc"
                        onclick="aksiBtnAjax('{{ $d->id }}', 'acc-wali', this)">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        ACC
                    </button>
                    <button class="btn-aksi btn-tolak"
                        onclick="aksiBtnAjax('{{ $d->id }}', 'tolak-wali', this)">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        Tolak
                    </button>
                @endif

                {{-- Kesiswaan --}}
                @if($guru->role === 'kesiswaan' && $d->status_wali === 'disetujui' && $d->status_kesiswaan === 'pending')
                    <button class="btn-aksi btn-acc"
                        onclick="aksiBtnAjax('{{ $d->id }}', 'acc-kesiswaan', this)">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        ACC
                    </button>
                    <button class="btn-aksi btn-tolak"
                        onclick="aksiBtnAjax('{{ $d->id }}', 'tolak-kesiswaan', this)">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        Tolak
                    </button>
                @endif

            </div>
        </div>
    @empty
        <div class="empty">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--border)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="display:block;margin:0 auto 10px;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            <div style="font-size:var(--fs-kecil);font-weight:700;color:#6b8070;margin-bottom:4px;">Belum ada pengajuan masuk</div>
            <div style="font-size:var(--fs-caption);">Pengajuan siswa akan muncul di sini</div>
        </div>
    @endforelse

</div>

<!-- NAVBAR (gelap) -->
<nav class="navbar">
    <a href="/guru/home" class="nav-item" onmousedown="this.classList.add('pressed')" onmouseup="this.classList.remove('pressed')" ontouchstart="this.classList.add('pressed')" ontouchend="this.classList.remove('pressed')">
        <div class="nav-ic">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.45)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
        </div>
        <span class="nav-lbl">Beranda</span>
    </a>

    <a href="/guru/izin" class="nav-item active" onmousedown="this.classList.add('pressed')" onmouseup="this.classList.remove('pressed')" ontouchstart="this.classList.add('pressed')" ontouchend="this.classList.remove('pressed')">
        <div class="nav-ic">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#7DB87A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
            </svg>
        </div>
        <span class="nav-lbl" style="color:#7DB87A">Pengajuan</span>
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
function aksiBtnAjax(id, aksi, tombol) {
    const aksiEl = document.getElementById('aksi-' + id);
    const buttons = aksiEl.querySelectorAll('button');
    buttons.forEach(b => { b.disabled = true; b.style.opacity = '0.6'; });
    tombol.innerHTML = '<span class="spinner"></span> Memproses...';

    fetch('/izin/' + id + '/' + aksi, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => {
        if (response.ok) {
            const card = aksiEl.closest('.izin-card');
            card.classList.remove('pending', 'ditolak');
            if (aksi.includes('acc')) {
                card.classList.add('disetujui');
            } else {
                card.classList.add('ditolak');
            }
            const newStatus = aksi.includes('acc') ? 'disetujui' : 'ditolak';
            card.dataset.status = newStatus;

            aksiEl.innerHTML =
                '<span class="aksi-berhasil">' +
                (aksi.includes('acc')
                    ? '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Berhasil disetujui'
                    : '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#B02020" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg> Berhasil ditolak') +
                '</span>';

            const statusRow = card.querySelector('.status-row');
            const badges = statusRow ? statusRow.querySelectorAll('.badge') : [];
            const isWali = aksi.includes('wali');
            const targetBadge = isWali ? badges[0] : badges[1];
            if (targetBadge) {
                const label = isWali ? 'Wali' : 'Kesiswaan';
                targetBadge.className = 'badge badge-' + newStatus;
                const icon = newStatus === 'disetujui' ? '✓' : '✕';
                targetBadge.textContent = icon + ' ' + label + ': ' + newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
            }
        } else {
            buttons.forEach(b => { b.disabled = false; b.style.opacity = '1'; });
            tombol.textContent = aksi.includes('acc') ? 'ACC' : 'Tolak';
            alert('Gagal memproses. Coba lagi.');
        }
    })
    .catch(() => {
        buttons.forEach(b => { b.disabled = false; b.style.opacity = '1'; });
        alert('Terjadi kesalahan koneksi.');
    });
}

function filterKartu(status, chip) {
    document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
    chip.classList.add('active');
    document.querySelectorAll('.izin-card').forEach(card => {
        if (status === 'semua' || card.dataset.status === status) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>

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
let _startX = 0;
document.getElementById('sideMenu').addEventListener('touchstart', e => { _startX = e.touches[0].clientX; });
document.getElementById('sideMenu').addEventListener('touchend', e => {
    if (e.changedTouches[0].clientX - _startX > 60) closeSide();
});
</script>
@include('partials.pwa-scripts')
</body>
</html>