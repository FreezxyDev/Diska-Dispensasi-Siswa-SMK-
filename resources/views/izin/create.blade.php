<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    @include('partials.pwa-head')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#3E6B52">
    <title>DISKA — Ajukan Izin</title>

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
            --input-bg:    #F4FBF5;
            --safe-b:      max(16px, env(safe-area-inset-bottom));

            --f-judul: 'Arvo', Georgia, serif;
            --f-sub:   'Coustard', Georgia, serif;
            --f-body:  'Sanchez', Georgia, serif;

            --fs-caption:12px; --fs-kecil:13px; --fs-body:15px; --fs-btn:15px;
            --r-lg:20px; --r-md:14px; --r-sm:10px;
            --shadow: 0 8px 28px rgba(30,60,40,.11);
            --shadow-input: 0 3px 10px rgba(30,60,40,.06);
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
            text-decoration:none; transition:var(--t);
        }
        .back-btn:active { background:rgba(255,255,255,.22); }
        .header-title { font-family:var(--f-judul); font-size:20px; font-weight:700; color:#fff; letter-spacing:-.3px; }
        .header-sub   { font-size:var(--fs-caption); color:rgba(255,255,255,.6); margin-top:2px; }

        /* ── CONTENT ── */
        .content { padding: 16px; }
        .form-card {
            background: var(--surface);
            border-radius: var(--r-lg);
            padding: 22px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        /* ── ALERT ── */
        .alert-error {
            background:#FDECEA; border:1px solid #f5bebe;
            border-radius:var(--r-sm);
            padding:12px 14px; font-size:var(--fs-kecil); color:#B02020;
            margin-bottom:18px;
        }
        .alert-error div { margin-bottom:2px; }

        /* ── SECTION LABEL ── */
        .section-label {
            display:flex; align-items:center; gap:8px;
            font-size:var(--fs-caption); font-weight:700; color:var(--aksen);
            text-transform:uppercase; letter-spacing:1.2px;
            margin-bottom:12px; font-family:var(--f-sub);
        }
        .section-bar { width:3px; height:14px; background:var(--primer); border-radius:2px; flex-shrink:0; }
        .divider { height:1px; background:var(--border); margin:20px 0; }

        /* ── JENIS IZIN ── */
        .jenis-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:8px; margin-bottom:20px; }
        .jenis-option { display:none; }
        .jenis-label {
            display:flex; flex-direction:column; align-items:center; gap:8px;
            padding:14px 8px;
            border:2px solid var(--border);
            border-radius:var(--r-md);
            cursor:pointer; transition:var(--t);
            background:var(--input-bg);
        }
        .jenis-label .jenis-text {
            font-size:11px; font-weight:700; color:#9bb0a5;
            font-family:var(--f-sub);
        }
        .jenis-option:checked + .jenis-label {
            border-color:var(--sekunder);
            background:rgba(62,107,82,.07);
            box-shadow:0 0 0 3px rgba(62,107,82,.12);
        }
        .jenis-option:checked + .jenis-label .jenis-text { color:var(--sekunder); }
        .jenis-option:checked + .jenis-label svg { stroke:var(--sekunder); }

        /* ── FIELDS ── */
        .field { margin-bottom:18px; }
        .field label {
            display:block; font-size:var(--fs-caption); font-weight:700; color:var(--teks);
            letter-spacing:.9px; text-transform:uppercase; margin-bottom:8px;
            font-family:var(--f-sub);
        }
        .field label .opt {
            text-transform:none; font-weight:400;
            font-size:10px; color:#9bb0a5; letter-spacing:0;
            font-family:var(--f-body);
        }

        .field input, .field select, .field textarea {
            width:100%; padding:13px 14px;
            border-radius:var(--r-md);
            border:1.5px solid var(--border);
            background-color:var(--input-bg);
            box-shadow:var(--shadow-input);
            font-size:var(--fs-kecil); color:var(--teks);
            outline:none; transition:var(--t);
            font-family:var(--f-body);
            appearance:none; -webkit-appearance:none;
        }
        .field input:focus, .field select:focus, .field textarea:focus {
            border-color:var(--primer);
            box-shadow:0 0 0 4px rgba(125,184,122,.18);
            background-color:var(--surface);
        }
        .field textarea { resize:vertical; min-height:96px; line-height:1.55; }

        .date-row { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
        .date-sub { display:flex; justify-content:space-between; padding:5px 4px 0; }
        .date-sub span { font-size:10px; color:#9bb0a5; font-family:var(--f-sub); }

        /* ── UPLOAD AREA ── */
        .upload-area {
            border:2px dashed var(--border);
            border-radius:var(--r-md);
            padding:22px 16px;
            text-align:center; cursor:pointer;
            transition:var(--t); background:var(--input-bg);
        }
        .upload-area:hover    { border-color:var(--primer); background:rgba(125,184,122,.08); }
        .upload-area.has-file { border-color:var(--sekunder); border-style:solid; background:rgba(62,107,82,.06); }
        .upload-area input[type="file"] { display:none; }
        .upload-icon { margin-bottom:8px; display:flex; justify-content:center; }
        .upload-text { font-size:var(--fs-caption); color:#9bb0a5; }
        .upload-hint { font-size:10px; color:#b8c8be; margin-top:4px; }
        .upload-filename { font-size:var(--fs-caption); color:var(--sekunder); font-weight:700; margin-top:6px; font-family:var(--f-sub); }

        /* ── INFO BOX ── */
        .info-box {
            background:linear-gradient(135deg, rgba(125,184,122,.1), rgba(62,107,82,.06));
            border:1px solid var(--border);
            border-left:3px solid var(--primer);
            border-radius:var(--r-sm);
            padding:12px 14px;
            margin-bottom:14px;
            font-size:var(--fs-caption); color:var(--sekunder); line-height:1.5;
        }
        .info-box strong { display:block; margin-bottom:3px; font-family:var(--f-sub); font-size:var(--fs-caption); }

        /* ── SUBMIT ── */
        .btn-submit {
            width:100%; padding:15px;
            background:linear-gradient(135deg, var(--primer), var(--sekunder));
            color:white; border:none; border-radius:var(--r-md);
            font-size:var(--fs-btn); font-weight:700; cursor:pointer; margin-top:6px;
            box-shadow:0 8px 24px rgba(62,107,82,.28); transition:var(--t);
            display:flex; align-items:center; justify-content:center; gap:8px;
            font-family:var(--f-sub);
        }
        .btn-submit:active { transform:scale(.98); }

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
                <div class="header-title">Ajukan Izin</div>
                <div class="header-sub">Dispensasi · Sakit · Izin</div>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="form-card">

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form action="/siswa/izin/store" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Jenis Izin -->
            <div class="section-label"><div class="section-bar"></div>Jenis Izin</div>
            <div class="jenis-grid">
                <div>
                    <input class="jenis-option" type="radio" name="jenis" id="j-dispensasi" value="dispensasi"
                        {{ old('jenis','dispensasi') === 'dispensasi' ? 'checked' : '' }}>
                    <label class="jenis-label" for="j-dispensasi">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9bb0a5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                        </svg>
                        <span class="jenis-text">Dispensasi</span>
                    </label>
                </div>
                <div>
                    <input class="jenis-option" type="radio" name="jenis" id="j-sakit" value="sakit"
                        {{ old('jenis') === 'sakit' ? 'checked' : '' }}>
                    <label class="jenis-label" for="j-sakit">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9bb0a5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                        </svg>
                        <span class="jenis-text">Sakit</span>
                    </label>
                </div>
                <div>
                    <input class="jenis-option" type="radio" name="jenis" id="j-izin" value="izin"
                        {{ old('jenis') === 'izin' ? 'checked' : '' }}>
                    <label class="jenis-label" for="j-izin">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9bb0a5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span class="jenis-text">Izin</span>
                    </label>
                </div>
            </div>

            <div class="divider"></div>

            <!-- Tanggal -->
            <div class="field">
                <label>Tanggal</label>
                <div class="date-row">
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required>
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required>
                </div>
                <div class="date-sub">
                    <span>Tanggal Mulai</span>
                    <span>Tanggal Selesai</span>
                </div>
            </div>

            <!-- Alasan -->
            <div class="field">
                <label>Alasan</label>
                <textarea name="alasan" placeholder="Jelaskan alasanmu dengan jelas..." required>{{ old('alasan') }}</textarea>
            </div>

            <div class="divider"></div>

            <!-- Upload Surat / Bukti -->
            <div class="field">
                <label>
                    Surat / Bukti
                    <span class="opt">(opsional · JPG/PDF maks 2MB)</span>
                </label>
                <div class="upload-area" id="uploadArea1" onclick="document.getElementById('suratFile').click()">
                    <input type="file" id="suratFile" name="surat_dokter" accept=".jpg,.jpeg,.png,.pdf"
                        onchange="updateUpload(this, 'uploadArea1', 'fname1', 'ftext1')">
                    <div class="upload-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#9bb0a5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/>
                        </svg>
                    </div>
                    <div class="upload-text" id="ftext1">Ketuk untuk memilih file</div>
                    <div class="upload-hint">Surat dokter, bukti kegiatan, dll.</div>
                    <div class="upload-filename" id="fname1" style="display:none;"></div>
                </div>
            </div>

            <!-- Surat Pendukung -->
            <div class="section-label" style="margin-top:4px;"><div class="section-bar"></div>Surat Pendukung</div>

            <div class="info-box">
                <strong>Apa itu surat pendukung?</strong>
                Surat resmi dari pihak lain, misalnya surat dari guru pembimbing, surat dari institusi/organisasi, atau surat keterangan lainnya yang memperkuat pengajuanmu. Bisa diunggah sekarang atau ditambahkan nanti dari halaman Riwayat.
            </div>

            <div class="field">
                <label>
                    Lampirkan Surat Pendukung
                    <span class="opt">(opsional · JPG/PDF maks 5MB)</span>
                </label>
                <div class="upload-area" id="uploadArea2" onclick="document.getElementById('suratPendukung').click()">
                    <input type="file" id="suratPendukung" name="surat_pendukung" accept=".jpg,.jpeg,.png,.pdf"
                        onchange="updateUpload(this, 'uploadArea2', 'fname2', 'ftext2')">
                    <div class="upload-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#9bb0a5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                            <line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/>
                        </svg>
                    </div>
                    <div class="upload-text" id="ftext2">Ketuk untuk memilih surat</div>
                    <div class="upload-hint">Surat guru, surat institusi, dll. (maks 5MB)</div>
                    <div class="upload-filename" id="fname2" style="display:none;"></div>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
                </svg>
                Kirim Pengajuan ke Wali Kelas
            </button>
        </form>

    </div>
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

    <a href="/siswa/izin/create" class="nav-item active" onmousedown="this.classList.add('pressed')" onmouseup="this.classList.remove('pressed')" ontouchstart="this.classList.add('pressed')" ontouchend="this.classList.remove('pressed')">
        <div class="nav-ic">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#7DB87A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>
            </svg>
        </div>
        <span class="nav-lbl" style="color:#7DB87A">Ajukan</span>
    </a>

    <a href="/siswa/izin" class="nav-item" onmousedown="this.classList.add('pressed')" onmouseup="this.classList.remove('pressed')" ontouchstart="this.classList.add('pressed')" ontouchend="this.classList.remove('pressed')">
        <div class="nav-ic">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.45)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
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
let startX = 0;
document.getElementById('sideMenu').addEventListener('touchstart', e => { startX = e.touches[0].clientX; });
document.getElementById('sideMenu').addEventListener('touchend', e => {
    if (e.changedTouches[0].clientX - startX > 60) closeSide();
});
function updateUpload(input, areaId, fnameId, ftextId) {
    const area  = document.getElementById(areaId);
    const fname = document.getElementById(fnameId);
    const ftext = document.getElementById(ftextId);
    if (input.files && input.files[0]) {
        area.classList.add('has-file');
        fname.textContent = input.files[0].name;
        fname.style.display = 'block';
        ftext.textContent = 'File terpilih ✓';
    }
}
document.getElementById('suratFile').addEventListener('click',      e => e.stopPropagation());
document.getElementById('suratPendukung').addEventListener('click', e => e.stopPropagation());
</script>

@include('partials.pwa-scripts')
</body>
</html>