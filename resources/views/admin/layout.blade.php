<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diska • Admin Dashboard — @yield('title', 'Dashboard')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo.ico') }}">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @vite('resources/css/app.css')
    <style>
        /* ─────────────────────────────────────────────
           DESIGN TOKENS — palet hijau sage
        ───────────────────────────────────────────── */
        :root {
            --bg:        #EBF4DD;
            --surface:   #FFFFFF;
            --primer:    #90AB8B;
            --aksen:     #5A7863;
            --aksen-tua: #3B5244;
            --teks:      #3B4953;
            --teks-mid:  #5A6B74;
            --teks-mute: #8A9AA3;
            --border:    #D6E2CF;
            --hover:     #4B6653;
            --input:     #F8FBF4;
            --emas-muda: #C9A66A;
            --red:       #c0392b;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --sidebar-w: 248px;
            --topbar-h:  58px;
            --sh-sm:     0 1px 4px rgba(59,82,68,.07);
            --sh-md:     0 4px 16px rgba(59,82,68,.11);
            --sh-lg:     0 10px 40px rgba(59,82,68,.15);
            --transition: all .18s ease;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            color: var(--teks);
            display: flex;
        }

        /* ─── SIDEBAR ──────────────────────────────── */
        #sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: linear-gradient(180deg, var(--aksen-tua) 0%, #2C3D33 100%);
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0; top: 0;
            z-index: 100;
            box-shadow: 4px 0 28px rgba(59,82,68,.22);
        }

        .sidebar-brand {
            padding: 22px 18px 18px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            display: flex; align-items: center; gap: 11px;
        }
        .brand-mark {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--primer), var(--emas-muda));
            border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 16px; font-weight: 900;
            color: var(--aksen-tua);
            box-shadow: 0 3px 12px rgba(144,171,139,.35);
        }
        .brand-name { font-size: 15px; font-weight: 800; color: #fff; letter-spacing: 2.5px; }
        .brand-sub  { font-size: 9px; color: rgba(255,255,255,.35); letter-spacing: 1.5px; text-transform: uppercase; margin-top: 2px; }

        .nav-section { padding: 16px 10px 4px; flex: 1; overflow-y: auto; }
        .nav-label {
            font-size: 9px; font-weight: 700;
            letter-spacing: 2.5px; text-transform: uppercase;
            color: rgba(255,255,255,.25);
            padding: 0 10px; margin-bottom: 6px;
        }
        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 10px; border-radius: 10px;
            color: rgba(255,255,255,.55);
            text-decoration: none;
            font-size: 13px; font-weight: 500;
            transition: var(--transition);
            margin-bottom: 2px;
        }
        .nav-link .ni {
            width: 30px; height: 30px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            background: rgba(255,255,255,.06);
            flex-shrink: 0; transition: var(--transition);
        }
        .nav-link .ni svg {
            width: 14px; height: 14px;
            stroke: rgba(255,255,255,.45); fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
            transition: stroke .18s;
        }
        .nav-link:hover { color: #fff; background: rgba(255,255,255,.07); }
        .nav-link:hover .ni { background: rgba(255,255,255,.11); }
        .nav-link:hover .ni svg { stroke: var(--primer); }
        .nav-link.active { color: #fff; background: rgba(144,171,139,.18); }
        .nav-link.active .ni { background: var(--primer); box-shadow: 0 3px 10px rgba(144,171,139,.4); }
        .nav-link.active .ni svg { stroke: var(--aksen-tua); }

        .sidebar-footer { padding: 12px 10px 16px; border-top: 1px solid rgba(255,255,255,.07); }
        .user-pill {
            display: flex; align-items: center; gap: 9px;
            padding: 10px 11px;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 10px; margin-bottom: 4px;
        }
        .user-ava {
            width: 32px; height: 32px;
            background: linear-gradient(135deg, var(--primer), var(--emas-muda));
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 13px; color: var(--aksen-tua); flex-shrink: 0;
        }
        .user-name { font-size: 12px; font-weight: 700; color: #fff; }
        .user-role { font-size: 10px; color: rgba(255,255,255,.35); }
        .logout-btn {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 10px; border-radius: 10px;
            color: rgba(255,100,100,.75);
            font-size: 13px; font-weight: 500;
            background: none; border: none;
            cursor: pointer; width: 100%;
            transition: var(--transition); font-family: inherit;
        }
        .logout-btn:hover { background: rgba(192,57,43,.1); color: #ff7070; }
        .logout-btn .ni { width: 30px; height: 30px; border-radius: 8px; background: rgba(192,57,43,.1); display: flex; align-items: center; justify-content: center; }
        .logout-btn .ni svg { width: 14px; height: 14px; stroke: rgba(255,100,100,.75); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* ─── MAIN LAYOUT ──────────────────────────── */
        #main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }

        .topbar {
            height: var(--topbar-h);
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 26px;
            position: sticky; top: 0; z-index: 50;
            box-shadow: var(--sh-sm);
        }
        .topbar-title { font-size: 15px; font-weight: 700; color: var(--teks); }
        .topbar-crumb { font-size: 11px; color: var(--teks-mute); margin-top: 2px; }
        .topbar-right { display: flex; align-items: center; gap: 8px; }
        .clock-chip {
            font-size: 12px; font-weight: 700;
            color: var(--aksen-tua);
            background: rgba(90,120,99,.07);
            border: 1px solid var(--border);
            padding: 5px 12px; border-radius: var(--radius-sm);
            font-variant-numeric: tabular-nums; letter-spacing: .5px;
        }

        .content-area { padding: 24px 26px; flex: 1; }

        /* ─── SHARED COMPONENTS ────────────────────── */
        .page-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            box-shadow: var(--sh-sm);
            padding: 22px;
            margin-bottom: 18px;
            transition: box-shadow .2s;
        }
        .page-card:hover { box-shadow: var(--sh-md); }
        .card-heading { font-size: 14px; font-weight: 700; color: var(--teks); margin-bottom: 3px; }
        .card-sub { font-size: 12px; color: var(--teks-mid); margin-bottom: 18px; line-height: 1.5; }

        /* Forms */
        .form-label {
            display: block; font-size: 11px; font-weight: 700;
            color: var(--aksen-tua); text-transform: uppercase;
            letter-spacing: 1px; margin-bottom: 6px;
        }
        .form-input, .form-select {
            width: 100%;
            background: var(--input);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 9px 12px;
            color: var(--teks); font-size: 13px;
            font-family: inherit; outline: none;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        .form-input:focus, .form-select:focus {
            border-color: var(--aksen);
            box-shadow: 0 0 0 3px rgba(90,120,99,.15);
            background: var(--surface);
        }
        .form-input::placeholder { color: var(--teks-mute); }
        .form-group { margin-bottom: 14px; }
        .form-row   { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .form-divider { height: 1px; background: var(--border); margin: 20px 0; }

        /* Alerts */
        .alert {
            border-radius: var(--radius-sm); padding: 10px 14px;
            font-size: 13px; margin-bottom: 16px;
            line-height: 1.5;
        }
        .alert-success { background: rgba(90,120,99,.08); border: 1px solid rgba(90,120,99,.22); color: var(--aksen-tua); }
        .alert-error   { background: rgba(192,57,43,.07); border: 1px solid rgba(192,57,43,.18); color: #9b2020; }

        /* Entity info card */
        .entity-card {
            display: flex; align-items: center; gap: 12px;
            padding: 14px;
            background: rgba(90,120,99,.04);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            margin-bottom: 22px;
        }
        .entity-avatar {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, var(--aksen-tua), var(--primer));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 17px; color: white; flex-shrink: 0;
        }
        .entity-name { font-weight: 700; color: var(--teks); font-size: 14px; }
        .entity-meta { font-size: 12px; color: var(--teks-mid); margin-top: 2px; }

        /* Back link */
        .back-link {
            display: inline-flex; align-items: center; gap: 7px;
            font-size: 13px; color: var(--teks-mid);
            text-decoration: none; margin-bottom: 18px;
            transition: color .18s;
        }
        .back-link:hover { color: var(--aksen-tua); }
        .back-link svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* Table */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            font-size: 10.5px; font-weight: 700; text-transform: uppercase;
            letter-spacing: 1px; color: var(--teks-mute);
            padding: 10px 16px; border-bottom: 1px solid var(--border);
            text-align: left; background: rgba(90,120,99,.03);
            white-space: nowrap;
        }
        .data-table td {
            font-size: 13px; padding: 11px 16px;
            border-bottom: 1px solid rgba(214,226,207,.5);
            color: var(--teks); vertical-align: middle;
        }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tr:hover td { background: rgba(90,120,99,.03); }

        .table-header {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
        }
        .table-header .card-heading { margin-bottom: 0; }
        .table-header .card-sub     { margin-bottom: 0; margin-top: 2px; }

        .search-wrap { position: relative; flex-shrink: 0; }
        .search-wrap input {
            width: 210px; padding: 7px 12px 7px 32px;
            font-size: 12.5px; border: 1.5px solid var(--border);
            border-radius: var(--radius-sm); background: var(--input);
            color: var(--teks); font-family: inherit; outline: none;
            transition: border-color .18s, box-shadow .18s;
        }
        .search-wrap input:focus { border-color: var(--aksen); box-shadow: 0 0 0 3px rgba(90,120,99,.15); }
        .search-wrap input::placeholder { color: var(--teks-mute); }
        .search-wrap svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); width: 13px; height: 13px; stroke: var(--teks-mute); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; pointer-events: none; }

        /* Badges */
        .badge { display: inline-block; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 20px; }
        .badge-aksen  { background: rgba(90,120,99,.1);  color: var(--aksen-tua); border: 1px solid rgba(90,120,99,.2); }
        .badge-primer { background: rgba(144,171,139,.15); color: var(--aksen); border: 1px solid rgba(144,171,139,.3); }
        .badge-emas   { background: rgba(201,166,106,.15); color: #8a6d3b; border: 1px solid rgba(201,166,106,.3); }
        .badge-sky    { background: rgba(90,120,99,.1); color: var(--aksen-tua); border: 1px solid rgba(90,120,99,.2); }
        .badge-slate  { background: rgba(138,154,163,.08); color: var(--teks-mid); border: 1px solid rgba(138,154,163,.18); }
        .badge-green  { background: #dcfce7; color: #16a34a; border: 1px solid #86efac; }
        .badge-yellow { background: #fef3c7; color: #d97706; border: 1px solid #fde68a; }
        .badge-red    { background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; }

        /* Action buttons */
        .action-btn {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 5px 11px; border-radius: 7px;
            font-size: 12px; font-weight: 600;
            text-decoration: none; border: 1px solid transparent;
            transition: var(--transition); cursor: pointer;
            font-family: inherit; white-space: nowrap;
        }
        .action-btn svg { width: 12px; height: 12px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .action-edit { color: var(--aksen-tua); background: rgba(90,120,99,.07); border-color: rgba(90,120,99,.18); }
        .action-edit:hover { background: rgba(90,120,99,.14); }
        .action-del  { color: var(--red); background: rgba(192,57,43,.07); border-color: rgba(192,57,43,.18); }
        .action-del:hover  { background: rgba(192,57,43,.13); }

        /* Buttons */
        .btn { padding: 9px 18px; border-radius: var(--radius-sm); font-size: 13px; font-weight: 700; cursor: pointer; border: none; transition: var(--transition); font-family: inherit; flex: 1; text-align: center; }
        .btn-ghost   { background: var(--bg); border: 1.5px solid var(--border); color: var(--teks); }
        .btn-ghost:hover   { background: var(--border); }
        .btn-danger  { background: var(--red); color: #fff; }
        .btn-danger:hover  { background: #a93226; }
        .btn-primary { background: linear-gradient(135deg, var(--aksen-tua), var(--aksen)); color: #fff; box-shadow: 0 3px 12px rgba(59,82,68,.25); }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(59,82,68,.3); }
        .btn-primary:active { transform: translateY(0); }
        .btn-secondary { background: var(--bg); border: 1.5px solid var(--aksen); color: var(--aksen-tua); }
        .btn-secondary:hover { background: rgba(90,120,99,.08); }

        /* Import/Export toolbar */
        .io-bar {
            display: flex; gap: 8px; flex-wrap: wrap; align-items: center;
            padding: 12px 22px;
            border-bottom: 1px solid var(--border);
            background: rgba(90,120,99,.025);
        }
        .io-bar form { display: inline-flex; align-items: center; gap: 6px; }
        .io-bar .file-label {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 12px; border-radius: var(--radius-sm);
            background: var(--input); border: 1.5px dashed var(--border);
            font-size: 12px; color: var(--teks-mid); cursor: pointer;
            transition: border-color .18s;
        }
        .io-bar .file-label:hover { border-color: var(--aksen); color: var(--aksen-tua); }
        .io-bar input[type="file"] { display: none; }
        .io-btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 14px; border-radius: var(--radius-sm);
            font-size: 12px; font-weight: 700; cursor: pointer;
            border: none; font-family: inherit; white-space: nowrap;
            text-decoration: none; transition: var(--transition);
        }
        .io-btn svg { width: 13px; height: 13px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .io-btn-import { background: var(--aksen-tua); color: #fff; }
        .io-btn-import:hover { background: var(--hover); }
        .io-btn-export { background: var(--bg); border: 1.5px solid var(--border); color: var(--aksen-tua); }
        .io-btn-export:hover { background: rgba(90,120,99,.07); }
        .io-sep { width: 1px; height: 24px; background: var(--border); }
        .io-hint { font-size: 11px; color: var(--teks-mute); }

        /* Dashboard */
        .dash-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 20px; }
        .stat-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-md); padding: 20px;
            box-shadow: var(--sh-sm);
            position: relative; overflow: hidden;
            transition: transform .18s, box-shadow .18s;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: var(--sh-md); }
        .stat-card::after {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: var(--sc-bar, linear-gradient(90deg, var(--aksen-tua), var(--primer)));
            border-radius: var(--radius-md) var(--radius-md) 0 0;
        }
        .stat-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 14px; font-size: 18px; }
        .stat-val   { font-size: 32px; font-weight: 800; color: var(--teks); line-height: 1; margin-bottom: 4px; }
        .stat-label { font-size: 12px; color: var(--teks-mid); }
        .stat-chip  { position: absolute; top: 14px; right: 14px; font-size: 10px; font-weight: 700; padding: 2px 9px; border-radius: 20px; }

        .two-col { display: grid; grid-template-columns: 1.5fr 1fr; gap: 16px; }
        .panel-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
        .panel-title { font-size: 14px; font-weight: 700; color: var(--teks); }
        .panel-link  { font-size: 12px; color: var(--aksen); text-decoration: none; font-weight: 600; }
        .panel-link:hover { text-decoration: underline; }

        .izin-row { display: flex; align-items: center; gap: 11px; padding: 10px 0; border-bottom: 1px solid rgba(214,226,207,.5); }
        .izin-row:last-child { border-bottom: none; padding-bottom: 0; }
        .izin-avatar { width: 34px; height: 34px; border-radius: 9px; background: rgba(90,120,99,.08); display: flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0; }
        .izin-info { flex: 1; min-width: 0; }
        .izin-nama { font-size: 13px; font-weight: 700; color: var(--teks); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .izin-meta { font-size: 11px; color: var(--teks-mute); margin-top: 1px; }

        .quick-item { display: flex; align-items: center; justify-content: space-between; padding: 11px 0; border-bottom: 1px solid rgba(214,226,207,.5); }
        .quick-item:last-child { border-bottom: none; }
        .quick-left { display: flex; align-items: center; gap: 10px; }
        .quick-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 15px; }
        .quick-lbl  { font-size: 13px; font-weight: 600; color: var(--teks); }
        .quick-sub  { font-size: 11px; color: var(--teks-mute); }
        .quick-val  { font-size: 20px; font-weight: 800; color: var(--teks); }

        /* Izin filters */
        .stat-strip { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; margin-bottom: 16px; }
        .strip-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 14px 18px; transition: transform .18s, box-shadow .18s; }
        .strip-card:hover { transform: translateY(-2px); box-shadow: var(--sh-md); }
        .strip-num   { font-size: 24px; font-weight: 800; color: var(--teks); }
        .strip-label { font-size: 11px; color: var(--teks-mute); margin-top: 1px; }

        .filter-bar { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 16px; align-items: center; }
        .filter-label { font-size: 11px; font-weight: 700; color: var(--teks-mute); text-transform: uppercase; letter-spacing: 1px; }
        .filter-btn {
            padding: 5px 13px; border-radius: 20px;
            font-size: 12px; font-weight: 700;
            border: 1.5px solid var(--border);
            background: var(--surface); color: var(--teks);
            text-decoration: none; cursor: pointer;
            transition: var(--transition);
        }
        .filter-btn:hover { background: rgba(90,120,99,.06); border-color: var(--aksen); }
        .filter-btn.active { background: var(--aksen-tua); color: #fff; border-color: var(--aksen-tua); }
        .filter-sep { width: 1px; height: 20px; background: var(--border); margin: 0 2px; }

        /* Modal */
        .modal-bg {
            position: fixed; inset: 0; z-index: 200;
            background: rgba(59,82,68,.28); backdrop-filter: blur(6px);
            display: flex; align-items: center; justify-content: center;
            opacity: 0; pointer-events: none; transition: opacity .2s;
        }
        .modal-bg.open { opacity: 1; pointer-events: all; }
        .modal-card {
            background: var(--surface); border-radius: var(--radius-lg);
            padding: 30px 26px; width: 320px; text-align: center;
            transform: translateY(10px) scale(.96);
            transition: transform .24s cubic-bezier(.34,1.4,.64,1);
            box-shadow: 0 24px 64px rgba(59,82,68,.22);
        }
        .modal-bg.open .modal-card { transform: translateY(0) scale(1); }
        .modal-icon-wrap { width: 50px; height: 50px; background: rgba(192,57,43,.08); border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }
        .modal-icon-wrap svg { width: 22px; height: 22px; stroke: var(--red); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .modal-title { font-size: 17px; font-weight: 700; color: var(--teks); margin-bottom: 6px; }
        .modal-desc  { font-size: 13px; color: var(--teks-mid); line-height: 1.6; margin-bottom: 22px; }
        .modal-actions { display: flex; gap: 8px; }

        /* Responsive */
        @media (max-width: 1100px) {
            .dash-grid  { grid-template-columns: repeat(2,1fr); }
            .two-col    { grid-template-columns: 1fr; }
            .stat-strip { grid-template-columns: repeat(2,1fr); }
        }
        @media (max-width: 900px) {
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-mark">D</div>
        <div>
            <div class="brand-name">DISKA</div>
            <div class="brand-sub">Admin Panel</div>
        </div>
    </div>

    <div class="nav-section">
        <div class="nav-label">Menu</div>
        <a href="/admin/dashboard" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <div class="ni"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></div>
            Dashboard
        </a>
        <a href="/admin/admin-list" class="nav-link {{ request()->is('admin/admin-list*') ? 'active' : '' }}">
            <div class="ni"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
            Kelola Admin
        </a>
        <a href="/admin/guru" class="nav-link {{ request()->is('admin/guru*') ? 'active' : '' }}">
            <div class="ni"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg></div>
            Kelola Guru
        </a>
        <a href="/admin/siswa" class="nav-link {{ request()->is('admin/siswa*') ? 'active' : '' }}">
            <div class="ni"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg></div>
            Kelola Siswa
        </a>
        <a href="/admin/izin" class="nav-link {{ request()->is('admin/izin*') ? 'active' : '' }}">
            <div class="ni"><svg viewBox="0 0 24 24"><path d="M9 12h6M9 16h6M7 4H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V6a2 2 0 00-2-2h-2M9 4a2 2 0 012-2h2a2 2 0 012 2v0a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></div>
            Kelola Izin
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="user-pill">
            <div class="user-ava">A</div>
            <div>
                <div class="user-name">{{ Auth::user()->name ?? 'Administrator' }}</div>
                <div class="user-role">Super Admin</div>
            </div>
        </div>
        <button class="logout-btn" onclick="showLogoutModal()">
            <div class="ni"><svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg></div>
            Logout
        </button>
    </div>
</aside>

<!-- MAIN -->
<div id="main">
    <header class="topbar">
        <div>
            <div class="topbar-title">@yield('title', 'Dashboard')</div>
            <div class="topbar-crumb">DISKA Admin › @yield('title', 'Dashboard')</div>
        </div>
        <div class="topbar-right">
            <div class="clock-chip" id="live-clock">--:--:--</div>
        </div>
    </header>

    <main class="content-area">
        @yield('content')
    </main>
</div>

<!-- Modal Logout -->
<div id="logout-modal" class="modal-bg" onclick="if(event.target===this) hideLogoutModal()">
    <div class="modal-card">
        <div class="modal-icon-wrap">
            <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
        </div>
        <div class="modal-title">Yakin ingin keluar?</div>
        <div class="modal-desc">Sesi kamu akan diakhiri dan diarahkan ke halaman login.</div>
        <div class="modal-actions">
            <button class="btn btn-ghost" onclick="hideLogoutModal()">Batal</button>
            <form action="{{ route('logout') }}" method="POST" style="flex:1;">
                @csrf
                <button type="submit" class="btn btn-danger" style="width:100%;">Ya, Logout</button>
            </form>
        </div>
    </div>
</div>

<script>
    function updateClock() {
        const n = new Date();
        document.getElementById('live-clock').textContent =
            [n.getHours(), n.getMinutes(), n.getSeconds()].map(v => String(v).padStart(2,'0')).join(':');
    }
    updateClock(); setInterval(updateClock, 1000);
    function showLogoutModal() { document.getElementById('logout-modal').classList.add('open'); }
    function hideLogoutModal() { document.getElementById('logout-modal').classList.remove('open'); }
</script>
</body>
</html>