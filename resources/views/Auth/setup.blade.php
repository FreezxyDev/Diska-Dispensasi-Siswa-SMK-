<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DISKA — Setup Admin</title>
    <style>
        :root {
            --navy:  #1a1464;
            --navy2: #13104e;
            --teal:  #8ACBD0;
            --teal2: #6bb8be;
            --cream: #e8d5b0;
            --white: #ffffff;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(145deg, var(--navy2) 0%, var(--navy) 55%, #252aaa 100%);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            padding: 24px 20px;
            position: relative; overflow: hidden;
        }
        body::before {
            content: ''; position: fixed; top: -100px; right: -100px;
            width: 400px; height: 400px; border-radius: 50%;
            background: radial-gradient(circle, rgba(138,203,208,.15) 0%, transparent 65%);
            pointer-events: none;
        }
        body::after {
            content: ''; position: fixed; bottom: -80px; left: -80px;
            width: 300px; height: 300px; border-radius: 50%;
            background: radial-gradient(circle, rgba(232,213,176,.1) 0%, transparent 65%);
            pointer-events: none;
        }

        /* Banner atas */
        .setup-badge {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(138,203,208,.15);
            border: 1px solid rgba(138,203,208,.3);
            border-radius: 20px; padding: 5px 14px;
            font-size: 11px; color: var(--teal); font-weight: 700;
            letter-spacing: 1px; text-transform: uppercase;
            margin-bottom: 18px;
        }
        .setup-badge svg { width: 12px; height: 12px; stroke: var(--teal); fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }

        .wrap {
            width: 100%; max-width: 420px;
            display: flex; flex-direction: column; align-items: center;
            position: relative; z-index: 1;
        }

        /* Logo */
        .logo-row { display: flex; align-items: center; gap: 10px; margin-bottom: 28px; }
        .logo-mark {
            width: 48px; height: 48px;
            background: linear-gradient(135deg, var(--teal), var(--teal2));
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 24px rgba(138,203,208,.3);
        }
        .logo-mark svg { width: 24px; height: 24px; stroke: var(--navy); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .logo-text { }
        .logo-name { font-size: 22px; font-weight: 900; color: var(--white); letter-spacing: 3px; }
        .logo-sub  { font-size: 10px; color: rgba(255,255,255,.45); letter-spacing: 1.5px; text-transform: uppercase; margin-top: 1px; }

        .card {
            width: 100%;
            background: var(--white);
            border-radius: 22px;
            padding: 30px 28px;
            box-shadow: 0 24px 70px rgba(0,0,0,.25);
        }

        .card-title { font-size: 19px; font-weight: 800; color: var(--navy); margin-bottom: 4px; }
        .card-sub   { font-size: 13px; color: #94a3b8; margin-bottom: 24px; line-height: 1.5; }

        /* Step indicator */
        .steps {
            display: flex; align-items: center; gap: 0;
            margin-bottom: 24px;
        }
        .step {
            display: flex; align-items: center; gap: 6px;
            font-size: 11px; font-weight: 700; color: #bbb;
        }
        .step.done { color: var(--teal2); }
        .step.active { color: var(--navy); }
        .step-dot {
            width: 22px; height: 22px; border-radius: 50%;
            background: #e5e7eb;
            display: flex; align-items: center; justify-content: center;
            font-size: 10px; font-weight: 800; color: #bbb; flex-shrink: 0;
        }
        .step.done .step-dot   { background: var(--teal); color: var(--navy); }
        .step.active .step-dot { background: var(--navy); color: white; }
        .step-line { flex: 1; height: 2px; background: #e5e7eb; margin: 0 6px; }
        .step-line.done { background: var(--teal); }

        /* Alert */
        .alert-error { background:#fff2f2; border:1px solid #fca5a5; border-radius:10px; padding:11px 14px; font-size:13px; color:#dc2626; margin-bottom:16px; }
        .alert-error div { margin-bottom: 2px; }
        .alert-success { background:#f0fdf4; border:1px solid #86efac; border-radius:10px; padding:11px 14px; font-size:13px; color:#16a34a; margin-bottom:16px; }

        /* Form */
        .form-group { margin-bottom: 14px; }
        .form-label {
            display: block; font-size: 11px; font-weight: 700;
            color: var(--navy); letter-spacing: 1px;
            text-transform: uppercase; margin-bottom: 7px;
        }
        .form-hint { font-size: 10.5px; color: #94a3b8; margin-top: 4px; }

        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
            pointer-events: none;
        }
        .input-icon svg { width: 15px; height: 15px; stroke: #94a3b8; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        input {
            width: 100%;
            padding: 11px 38px 11px 36px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px; color: var(--navy);
            outline: none; background: #fafafa;
            font-family: inherit;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }
        input:focus { border-color: var(--teal); box-shadow: 0 0 0 3px rgba(138,203,208,.2); background: #fff; }
        input::placeholder { color: #c4c9d4; }
        input.has-error { border-color: #fca5a5; }

        .eye-btn {
            position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer; padding: 4px;
            display: flex; align-items: center; color: #94a3b8;
            border-radius: 6px; transition: color .15s;
        }
        .eye-btn:hover { color: var(--navy); }
        .eye-btn svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        /* Divider */
        .divider { height: 1px; background: #f0f0f0; margin: 18px 0; }

        .btn-submit {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, var(--navy), var(--navy2));
            color: var(--white); border: none; border-radius: 12px;
            font-size: 15px; font-weight: 800; cursor: pointer;
            box-shadow: 0 4px 18px rgba(26,20,100,.3);
            transition: transform .15s, box-shadow .15s;
            font-family: inherit;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 8px 26px rgba(26,20,100,.4); }
        .btn-submit:active { transform: scale(.98); }
        .btn-submit svg { width: 16px; height: 16px; stroke: white; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }

        .to-login { text-align: center; margin-top: 16px; font-size: 12.5px; color: #94a3b8; }
        .to-login a { color: var(--teal2); font-weight: 700; text-decoration: none; }

        .footer-text { margin-top: 24px; font-size: 11px; color: rgba(255,255,255,.3); text-align: center; }
    </style>
</head>
<body>

<div class="wrap">

    <!-- Logo -->
    <div class="logo-row">
        <div class="logo-mark">
            <svg viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        </div>
        <div class="logo-text">
            <div class="logo-name">DISKA</div>
            <div class="logo-sub">Dispensasi Akademik</div>
        </div>
    </div>

    <div class="setup-badge">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        Setup Pertama Kali
    </div>

    <div class="card">

        <div class="card-title">Buat Akun Admin</div>
        <div class="card-sub">Belum ada admin terdaftar. Buat akun admin untuk mulai menggunakan DISKA.</div>

        <!-- Steps -->
        <div class="steps">
            <div class="step active">
                <div class="step-dot">1</div>
                <span>Identitas</span>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <div class="step-dot">2</div>
                <span>Akun</span>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <div class="step-dot">3</div>
                <span>Selesai</span>
            </div>
        </div>

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $e)
                    <div>• {{ $e }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/admin/setup">
            @csrf

            {{-- Identitas --}}
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <div class="input-wrap">
                    <div class="input-icon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                    </div>
                    <input type="text" name="nama" placeholder="Nama admin" value="{{ old('nama') }}" autocomplete="off" required>
                </div>
            </div>

            <div class="divider"></div>

            {{-- Akun --}}
            <div class="form-group">
                <label class="form-label">Username</label>
                <div class="input-wrap">
                    <div class="input-icon">
                        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                    </div>
                    <input type="text" name="username" placeholder="Username untuk login" value="{{ old('username') }}" autocomplete="off" required>
                </div>
                <div class="form-hint">Minimal 4 karakter. Digunakan untuk masuk ke panel admin.</div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrap">
                    <div class="input-icon">
                        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                    </div>
                    <input type="password" name="password" id="pwd" placeholder="Minimal 6 karakter" required>
                    <button type="button" class="eye-btn" onclick="togglePwd('pwd','eye1')">
                        <svg id="eye1" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Konfirmasi Password</label>
                <div class="input-wrap">
                    <div class="input-icon">
                        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                    </div>
                    <input type="password" name="password_confirmation" id="pwd2" placeholder="Ulangi password" required>
                    <button type="button" class="eye-btn" onclick="togglePwd('pwd2','eye2')">
                        <svg id="eye2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                Buat Akun & Masuk
            </button>
        </form>

        <div class="to-login">
            Sudah ada akun? <a href="/login">Login di sini</a>
        </div>

    </div>

    <div class="footer-text">© {{ date('Y') }} DISKA · SMKN 11 Bandung</div>

</div>

<script>
function togglePwd(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
    } else {
        input.type = 'password';
        icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    }
}
</script>

</body>
</html>
