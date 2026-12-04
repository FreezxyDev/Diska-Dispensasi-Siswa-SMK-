
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#3E6B52">
    <title>DISKA — Beranda</title>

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

        /* ── HIGHLIGHT BAR (sorotan biru tua seperti surat dispensasi) ── */
        .highlight-bar {
            background: linear-gradient(135deg, var(--aksen) 0%, #142d42 100%);
            border-radius: var(--r-md);
            padding: 12px 16px;
            display: flex; align-items: center; gap: 10px;
            margin: -14px 16px 0; position: relative; z-index: 2;
            box-shadow: 0 6px 20px rgba(27,58,82,.28);
        }
        .highlight-icon {
            width:34px; height:34px; flex-shrink:0;
            background:rgba(255,255,255,.15); border-radius:10px;
            display:flex; align-items:center; justify-content:center;
        }
        .highlight-text { flex:1; }
        .highlight-t1 { font-size:var(--fs-kecil); font-weight:700; color:#fff; font-family:var(--f-sub); }
        .highlight-t2 { font-size:var(--fs-caption); color:rgba(255,255,255,.6); margin-top:1px; }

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

        .row {
            display:flex; justify-content:space-between; align-items:center;
            padding:10px 0; border-bottom:1px solid var(--border); font-size:var(--fs-kecil);
        }
        .row:last-child { border-bottom:none; }
        .row-key { color:#6b8070; font-family:var(--f-body); }
        .row-val { font-weight:700; color:var(--teks); font-family:var(--f-body); text-transform:capitalize; }

        .badge {
            display:inline-flex; align-items:center; gap:5px;
            font-size:var(--fs-caption); font-weight:700; font-family:var(--f-sub);
            padding:4px 10px; border-radius:20px; letter-spacing:.3px;
        }
        .badge-pending   { background:var(--c-pending-bg); color:var(--c-pending-fg); }
        .badge-disetujui { background:var(--c-ok-bg);      color:var(--c-ok-fg); }
        .badge-ditolak   { background:var(--c-tolak-bg);   color:var(--c-tolak-fg); }
        .kosong { font-size:var(--fs-kecil); color:#a0adb5; text-align:center; padding:12px 0; }

        /* ── DOWNLOAD CTA ── */
        .dl-cta {
            margin-top:14px;
            background:linear-gradient(135deg, var(--primer), var(--sekunder));
            border-radius:var(--r-lg); padding:14px 16px;
            display:flex; align-items:center; gap:12px;
            text-decoration:none; box-shadow:0 6px 20px rgba(62,107,82,.25);
            transition:var(--t);
        }
        .dl-cta:active { transform:scale(.98); }
        .dl-icon {
            width:42px; height:42px; flex-shrink:0;
            background:rgba(255,255,255,.18); border-radius:12px;
            display:flex; align-items:center; justify-content:center;
        }
        .dl-t1 { font-size:var(--fs-btn); font-weight:700; color:#fff; font-family:var(--f-sub); }
        .dl-t2 { font-size:var(--fs-caption); color:rgba(255,255,255,.65); margin-top:2px; }

        /* ── MENU GRID ── */
        .menu-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px; }
        .menu-item {
            background:var(--surface); border-radius:var(--r-lg);
            padding:20px 14px; display:flex; flex-direction:column; align-items:center; gap:10px;
            text-decoration:none; box-shadow:var(--shadow); border:1px solid var(--border);
            transition:var(--t);
        }
        .menu-item:active { transform:scale(.97); }
        .m-icon { width:48px; height:48px; border-radius:var(--r-md); display:flex; align-items:center; justify-content:center; }
        .m-green { background:linear-gradient(135deg,#c4efca,#9dd6a4); }
        .m-blue  { background:linear-gradient(135deg,#d4e9f5,#a8d1eb); }
        .menu-label { font-size:var(--fs-kecil); font-weight:700; color:var(--teks); text-align:center; font-family:var(--f-sub); }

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

        /* ── STAT MINI di side menu ── */
        .side-stats {
            display:flex; gap:8px; padding:12px 16px;
        }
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

    {{-- Statistik mini --}}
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

{{-- ── HEADER ── --}}
<div class="header">
    <div class="header-inner">
        <div class="header-top">
            <div>
                <div class="header-salam">Selamat datang kembali 👋</div>
                <div class="header-nama">{{ $siswa->nama }}</div>
                <div class="header-kelas">Kelas {{ $siswa->kelas }}</div>
            </div>
            <button class="avatar-btn" onclick="openSide()" aria-label="Menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.88)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                </svg>
            </button>
        </div>
        <div class="stats">
            <div class="stat"><div class="stat-val">{{ $totalIzin }}</div><div class="stat-lbl">Total Izin</div></div>
            <div class="stat"><div class="stat-val">{{ $disetujui }}</div><div class="stat-lbl">Disetujui</div></div>
            <div class="stat"><div class="stat-val">{{ $pending }}</div><div class="stat-lbl">Menunggu</div></div>
        </div>
    </div>
</div>

{{-- ── CONTENT ── --}}
<div class="content">

    {{-- Status Terakhir --}}
    <div class="card">
        <div class="card-title"><div class="title-bar"></div>Status Pengajuan Terakhir</div>

        @if($last)
            <div class="row">
                <span class="row-key">Jenis</span>
                <span class="row-val">{{ $last->jenis }}</span>
            </div>
            <div class="row">
                <span class="row-key">Tanggal</span>
                <span class="row-val">{{ \Carbon\Carbon::parse($last->tanggal_mulai)->translatedFormat('d M Y') }}</span>
            </div>
            <div class="row">
                <span class="row-key">Wali Kelas</span>
                @php $sw = $last->status_wali; @endphp
                <span class="badge badge-{{ $sw }}">
                    @if($sw==='disetujui') ✓ @elseif($sw==='ditolak') ✕ @else ◷ @endif
                    {{ ucfirst($sw) }}
                </span>
            </div>
            <div class="row">
                <span class="row-key">Kesiswaan</span>
                @php $sk = $last->status_kesiswaan; @endphp
                <span class="badge badge-{{ $sk }}">
                    @if($sk==='disetujui') ✓ @elseif($sk==='ditolak') ✕ @else ◷ @endif
                    {{ ucfirst($sk) }}
                </span>
            </div>

            @if($last->status_wali==='disetujui' && $last->status_kesiswaan==='disetujui')
                <a href="/siswa/izin/{{ $last->id }}/pdf" class="dl-cta">
                    <div class="dl-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                            <line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/>
                        </svg>
                    </div>
                    <div>
                        <div class="dl-t1">Unduh Surat Dispensasi</div>
                        <div class="dl-t2">PDF resmi siap diunduh</div>
                    </div>
                </a>
            @endif
        @else
            <p class="kosong">Belum ada pengajuan dispensasi.</p>
        @endif
    </div>

    {{-- Menu Cepat --}}
    <div class="menu-grid">
        <a href="/siswa/izin/create" class="menu-item">
            <div class="m-icon m-green">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#2d7a4f" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>
                </svg>
            </div>
            <span class="menu-label">Ajukan Dispensasi</span>
        </a>
        <a href="/siswa/izin" class="menu-item">
            <div class="m-icon m-blue">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0369a1" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                </svg>
            </div>
            <span class="menu-label">Riwayat Izin</span>
        </a>
    </div>

</div>

{{-- ── NAVBAR (gelap) ── --}}
<nav class="navbar">
    <a href="/siswa/home" class="nav-item active" onmousedown="this.classList.add('pressed')" onmouseup="this.classList.remove('pressed')" ontouchstart="this.classList.add('pressed')" ontouchend="this.classList.remove('pressed')">
        <div class="nav-ic">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#7DB87A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
        </div>
        <span class="nav-lbl" style="color:#7DB87A">Beranda</span>
    </a>

    <a href="/siswa/izin/create" class="nav-item" onmousedown="this.classList.add('pressed')" onmouseup="this.classList.remove('pressed')" ontouchstart="this.classList.add('pressed')" ontouchend="this.classList.remove('pressed')">
        <div class="nav-ic">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.45)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>
            </svg>
        </div>
        <span class="nav-lbl">Ajukan</span>
    </a>

    <a href="/siswa/izin" class="nav-item" onmousedown="this.classList.add('pressed')" onmouseup="this.classList.remove('pressed')" ontouchstart="this.classList.add('pressed')" ontouchend="this.classList.remove('pressed')">
        <div class="nav-ic">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.45)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
            </svg>
        </div>
        <span class="nav-lbl">Riwayat</span>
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