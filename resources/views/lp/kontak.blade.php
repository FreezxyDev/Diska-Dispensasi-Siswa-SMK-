<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#5A7863">
<title>Kontak — DISKA</title>
<link rel="icon" type="image/x-icon" href="{{ asset('logo.ico') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Arvo:ital,wght@0,400;0,700;1,400&family=Coustard&family=Sanchez&display=swap" rel="stylesheet">
<style>
/* ─── TOKENS ─────────────────────────────── */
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
  --radius:    14px;
  --radius-lg: 22px;
  --shadow:    0 12px 36px rgba(0,0,0,0.08);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{
  font-family:'Sanchez',Georgia,serif;
  background:var(--surface);
  color:var(--teks);
  overflow-x:hidden;
}

/* ─── NAVBAR ─────────────────────────────── */
.navbar{
  position:fixed;top:0;left:0;right:0;z-index:500;
  height:66px;background:transparent;
  border-bottom:1px solid transparent;
  display:flex;align-items:center;padding:0 48px;gap:16px;
  transition:background 0.35s ease,border-color 0.35s ease,box-shadow 0.35s ease;
}
.navbar.scrolled{
  background:rgba(28,44,34,0.96);
  border-bottom-color:rgba(255,255,255,0.07);
  box-shadow:0 6px 32px rgba(0,0,0,0.2);
  backdrop-filter:blur(18px);
}
.nav-brand{display:flex;align-items:center;gap:12px;text-decoration:none}
.nav-logo{width:38px;height:38px;border-radius:11px;background:rgba(255,255,255,0.12);display:flex;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,0.18);flex-shrink:0}
.nav-logo img{width:24px;height:24px;object-fit:contain}
.nav-brand-name{font-family:'Coustard',Georgia,serif;font-size:16px;font-weight:700;color:#fff;letter-spacing:0.3px}
.nav-brand-sub{font-size:9px;color:rgba(255,255,255,0.45);letter-spacing:2px;text-transform:uppercase;margin-top:1px}
.nav-links{display:flex;align-items:center;gap:2px;list-style:none;margin-left:auto}
.nav-links a{padding:7px 15px;font-size:13px;font-weight:500;color:rgba(255,255,255,0.75);text-decoration:none;border-radius:9px;transition:all 0.18s}
.nav-links a:hover,.nav-links a.active{color:#fff;background:rgba(255,255,255,0.1)}
.btn-nav-login{display:inline-flex;align-items:center;gap:7px;padding:9px 20px;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.22);color:#fff;border-radius:10px;font-size:13px;font-weight:600;text-decoration:none;flex-shrink:0;transition:all 0.2s;margin-left:12px}
.btn-nav-login:hover{background:rgba(255,255,255,0.2)}
.btn-nav-login svg{width:13px;height:13px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}
.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;background:none;border:none;margin-left:auto;padding:4px}
.hamburger span{width:22px;height:2px;background:rgba(255,255,255,0.8);border-radius:2px;transition:all 0.25s;display:block}
.hamburger.open span:nth-child(1){transform:translateY(7px) rotate(45deg)}
.hamburger.open span:nth-child(2){opacity:0}
.hamburger.open span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
.mobile-menu{display:none;position:fixed;top:66px;left:0;right:0;z-index:499;background:rgba(28,44,34,0.97);backdrop-filter:blur(20px);border-bottom:1px solid rgba(255,255,255,0.08);padding:12px 20px 24px;flex-direction:column;gap:4px}
.mobile-menu.open{display:flex}
.mobile-menu a{padding:12px 16px;font-size:14px;font-weight:500;color:rgba(255,255,255,0.8);text-decoration:none;border-radius:10px;transition:all 0.17s}
.mobile-menu a:hover{background:rgba(255,255,255,0.08);color:#fff}
.mobile-menu .m-login{background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);color:#fff!important;font-weight:600;text-align:center;margin-top:8px}

/* ─── PAGE HERO ──────────────────────────── */
.page-hero{
  min-height:52vh;
  background:linear-gradient(148deg,#243d2d 0%,#3b5244 50%,#4f7060 100%);
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  text-align:center;padding:120px 28px 80px;
  position:relative;overflow:hidden;
}
.page-hero::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,0.025) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.025) 1px,transparent 1px);background-size:56px 56px;pointer-events:none}
.page-hero::after{content:'';position:absolute;inset:0;background:radial-gradient(circle at 70% 40%,rgba(201,166,106,0.08) 0%,transparent 55%);pointer-events:none}
.ring{position:absolute;border-radius:50%;border:1px solid rgba(255,255,255,0.04);pointer-events:none}
.r1{width:600px;height:600px;top:-220px;right:-180px}
.r2{width:360px;height:360px;top:-80px;right:-30px}

.page-eyebrow{display:inline-flex;align-items:center;gap:8px;padding:5px 16px;background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.14);border-radius:20px;font-size:10px;font-weight:600;letter-spacing:2.5px;text-transform:uppercase;color:rgba(255,255,255,0.65);margin-bottom:24px;position:relative;z-index:1;animation:fadeUp 0.7s 0.1s ease both}
.eyebrow-dot{width:5px;height:5px;background:var(--emas-muda);border-radius:50%;animation:blink 2s infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:0.25}}
.page-title{font-family:'Arvo',Georgia,serif;font-size:clamp(34px,5.5vw,62px);line-height:1.1;font-weight:700;color:#fff;margin-bottom:16px;position:relative;z-index:1;animation:fadeUp 0.7s 0.2s ease both}
.page-title em{font-style:italic;color:var(--emas-muda)}
.page-desc{font-size:15px;line-height:1.85;color:rgba(255,255,255,0.55);max-width:540px;position:relative;z-index:1;animation:fadeUp 0.7s 0.32s ease both}

/* ─── SHARED ─────────────────────────────── */
.wrap{max-width:1000px;margin:0 auto;padding:80px 28px}
.sec-eyebrow{display:inline-block;font-family:'Coustard',Georgia,serif;font-size:9.5px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:var(--aksen);background:rgba(90,120,99,0.09);border-radius:20px;padding:4px 13px;margin-bottom:12px}
.sec-title{font-family:'Arvo',Georgia,serif;font-size:clamp(24px,3.2vw,40px);font-weight:700;color:var(--aksen-tua);line-height:1.2;margin-bottom:14px}
.sec-desc{font-size:14.5px;color:var(--teks-mid);line-height:1.8;max-width:520px}
.divider{height:1px;background:var(--border);margin:0 28px}
.reveal{opacity:0;transform:translateY(28px);transition:opacity 0.6s ease,transform 0.6s ease}
.reveal.visible{opacity:1;transform:translateY(0)}
.d1{transition-delay:0.1s}.d2{transition-delay:0.2s}.d3{transition-delay:0.3s}.d4{transition-delay:0.4s}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}

/* ─── KONTAK GRID ────────────────────────── */
#kontak-main{background:var(--bg)}
.kontak-grid{display:grid;grid-template-columns:1fr 1.3fr;gap:64px;align-items:start}

/* ─── INFO KONTAK ────────────────────────── */
.kontak-info-title{font-family:'Arvo',Georgia,serif;font-size:22px;font-weight:700;color:var(--aksen-tua);margin-bottom:6px}
.kontak-info-sub{font-size:13.5px;color:var(--teks-mid);line-height:1.7;margin-bottom:32px}

.info-item{
  display:flex;align-items:flex-start;gap:14px;
  background:var(--surface);border:1px solid var(--border);
  border-radius:var(--radius);padding:18px 18px;
  margin-bottom:12px;transition:all 0.22s;
}
.info-item:hover{border-color:var(--primer);box-shadow:var(--shadow);transform:translateX(4px)}
.info-icon{
  width:40px;height:40px;border-radius:11px;
  background:rgba(90,120,99,0.1);flex-shrink:0;
  display:flex;align-items:center;justify-content:center;
}
.info-icon svg{width:18px;height:18px;stroke:var(--aksen);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.info-label{font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--teks-mute);margin-bottom:3px}
.info-value{font-size:13.5px;font-weight:600;color:var(--teks);line-height:1.55}
.info-value a{color:var(--aksen);text-decoration:none}
.info-value a:hover{text-decoration:underline}

.sosmed-wrap{margin-top:24px}
.sosmed-label{font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--teks-mute);margin-bottom:12px}
.sosmed-list{display:flex;gap:8px;flex-wrap:wrap}
.sosmed-btn{
  display:inline-flex;align-items:center;gap:7px;
  padding:9px 16px;
  background:var(--surface);border:1px solid var(--border);
  border-radius:var(--radius);font-size:12.5px;font-weight:600;
  color:var(--teks-mid);text-decoration:none;
  transition:all 0.2s;
}
.sosmed-btn:hover{border-color:var(--primer);color:var(--aksen);background:var(--bg)}
.sosmed-btn svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

/* ─── FORM KONTAK ────────────────────────── */
.form-card{
  background:var(--surface);border:1px solid var(--border);
  border-radius:var(--radius-lg);padding:36px 36px;
  box-shadow:var(--shadow);
}
.form-title{font-family:'Arvo',Georgia,serif;font-size:20px;font-weight:700;color:var(--aksen-tua);margin-bottom:4px}
.form-sub{font-size:13px;color:var(--teks-mid);margin-bottom:28px}

.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.form-group{margin-bottom:16px}
.form-group.full{grid-column:1/-1}
.form-label{display:block;font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--teks-mid);margin-bottom:7px}
.form-input,.form-select,.form-textarea{
  width:100%;
  padding:12px 14px;
  background:var(--input);
  border:1.5px solid var(--border);
  border-radius:var(--radius);
  font-size:14px;font-family:inherit;
  color:var(--teks);
  transition:border-color 0.2s,box-shadow 0.2s;
  outline:none;
}
.form-input:focus,.form-select:focus,.form-textarea:focus{
  border-color:var(--aksen);
  box-shadow:0 0 0 3px rgba(90,120,99,0.12);
}
.form-textarea{resize:vertical;min-height:120px;line-height:1.6}
.form-select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%238A9AA3' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 14px center}

.btn-submit{
  width:100%;padding:14px;
  background:var(--aksen);color:#fff;
  border:none;border-radius:var(--radius);
  font-size:14.5px;font-weight:700;
  cursor:pointer;font-family:inherit;
  display:flex;align-items:center;justify-content:center;gap:9px;
  transition:all 0.22s;
  box-shadow:0 4px 20px rgba(90,120,99,0.3);
}
.btn-submit:hover{background:var(--hover);transform:translateY(-2px);box-shadow:0 8px 28px rgba(90,120,99,0.35)}
.btn-submit svg{width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}

/* ─── SUCCESS TOAST ──────────────────────── */
.toast{
  position:fixed;bottom:28px;right:28px;z-index:600;
  background:var(--aksen-tua);color:#fff;
  border-radius:var(--radius);padding:14px 20px;
  display:flex;align-items:center;gap:12px;
  font-size:13.5px;font-weight:600;
  box-shadow:0 8px 32px rgba(0,0,0,0.2);
  transform:translateY(20px);opacity:0;
  transition:all 0.35s cubic-bezier(0.34,1.2,0.64,1);
  pointer-events:none;
}
.toast.show{transform:translateY(0);opacity:1}
.toast svg{width:18px;height:18px;stroke:var(--emas-muda);fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0}

/* ─── MAPS STRIP ─────────────────────────── */
#lokasi{background:var(--surface)}
.lokasi-head{text-align:center;margin-bottom:36px}
.lokasi-head .sec-desc{margin:0 auto}
.maps-frame{
  border-radius:var(--radius-lg);overflow:hidden;
  border:1px solid var(--border);box-shadow:var(--shadow);
  height:360px;background:var(--bg);
  display:flex;align-items:center;justify-content:center;
  flex-direction:column;gap:16px;
  position:relative;
}
.maps-placeholder-icon svg{width:48px;height:48px;stroke:var(--primer);fill:none;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round}
.maps-placeholder-text{font-size:14px;color:var(--teks-mute)}
.maps-placeholder-link{
  display:inline-flex;align-items:center;gap:8px;
  padding:11px 22px;
  background:var(--aksen);color:#fff;
  border-radius:var(--radius);font-size:13px;font-weight:700;
  text-decoration:none;transition:all 0.2s;
}
.maps-placeholder-link:hover{background:var(--hover)}
.maps-placeholder-link svg{width:14px;height:14px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}

/* ─── FAQ ────────────────────────────────── */
#faq{background:var(--bg)}
.faq-head{text-align:center;margin-bottom:44px}
.faq-head .sec-desc{margin:0 auto}
.faq-list{display:flex;flex-direction:column;gap:10px;max-width:720px;margin:0 auto}
.faq-item{
  background:var(--surface);border:1px solid var(--border);
  border-radius:var(--radius);overflow:hidden;
  transition:border-color 0.2s;
}
.faq-item.open{border-color:var(--primer)}
.faq-q{
  display:flex;align-items:center;justify-content:space-between;
  padding:18px 20px;cursor:pointer;
  font-size:14px;font-weight:700;color:var(--teks);
  user-select:none;
}
.faq-q svg{width:16px;height:16px;stroke:var(--teks-mute);fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round;transition:transform 0.25s;flex-shrink:0}
.faq-item.open .faq-q svg{transform:rotate(180deg);stroke:var(--aksen)}
.faq-a{
  display:none;
  padding:0 20px 18px;
  font-size:13.5px;color:var(--teks-mid);line-height:1.75;
}
.faq-item.open .faq-a{display:block}

/* ─── CTA ────────────────────────────────── */
#cta{
  background:linear-gradient(155deg,var(--aksen) 0%,var(--aksen-tua) 100%);
  padding:80px 28px;text-align:center;position:relative;overflow:hidden;
}
#cta::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,0.025) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.025) 1px,transparent 1px);background-size:56px 56px}
.cta-inner{position:relative;z-index:1}
.cta-inner .sec-eyebrow{background:rgba(255,255,255,0.1);color:rgba(255,255,255,0.6)}
.cta-title{font-family:'Arvo',Georgia,serif;font-size:clamp(26px,4vw,44px);font-weight:700;color:#fff;margin-bottom:14px}
.cta-desc{font-size:15px;color:rgba(255,255,255,0.55);max-width:460px;margin:0 auto 36px;line-height:1.8}
.cta-btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
.btn-cta-white{display:inline-flex;align-items:center;gap:9px;padding:14px 30px;background:#fff;color:var(--aksen-tua);border-radius:var(--radius);font-size:14px;font-weight:700;text-decoration:none;transition:all 0.2s;box-shadow:0 4px 20px rgba(0,0,0,0.15)}
.btn-cta-white:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(0,0,0,0.2)}
.btn-cta-white svg{width:15px;height:15px;stroke:var(--aksen-tua);fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}
.btn-cta-ghost{display:inline-flex;align-items:center;gap:9px;padding:14px 28px;background:rgba(255,255,255,0.1);border:1.5px solid rgba(255,255,255,0.25);color:#fff;border-radius:var(--radius);font-size:14px;font-weight:600;text-decoration:none;transition:all 0.2s}
.btn-cta-ghost:hover{background:rgba(255,255,255,0.18)}
.btn-cta-ghost svg{width:15px;height:15px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}

/* ─── FOOTER ─────────────────────────────── */
footer{background:var(--aksen-tua);border-top:1px solid rgba(255,255,255,0.06);padding:60px 48px 32px}
.footer-top{display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:48px;margin-bottom:48px}
.f-brand .f-logo{display:flex;align-items:center;gap:12px;margin-bottom:16px}
.f-logo-icon{width:40px;height:40px;border-radius:11px;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center}
.f-logo-icon img{width:26px;height:26px;object-fit:contain}
.f-logo-name{font-family:'Coustard',Georgia,serif;font-size:18px;font-weight:700;color:#fff}
.f-logo-sub{font-size:9px;color:rgba(255,255,255,0.35);letter-spacing:2px;text-transform:uppercase}
.f-brand-desc{font-size:13px;color:rgba(255,255,255,0.4);line-height:1.8;max-width:260px}
.f-brand-addr{margin-top:16px;font-size:12px;color:rgba(255,255,255,0.3);line-height:1.7}
.f-col-title{font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,0.5);margin-bottom:16px}
.f-links{list-style:none;display:flex;flex-direction:column;gap:10px}
.f-links a{font-size:13.5px;color:rgba(255,255,255,0.55);text-decoration:none;transition:color 0.18s}
.f-links a:hover{color:#fff}
.f-kontak-item{display:flex;align-items:flex-start;gap:10px;margin-bottom:12px}
.f-kontak-item svg{width:15px;height:15px;stroke:rgba(255,255,255,0.35);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0;margin-top:2px}
.f-kontak-item span{font-size:12.5px;color:rgba(255,255,255,0.45);line-height:1.6}
.f-divider{height:1px;background:rgba(255,255,255,0.07);margin-bottom:28px}
.footer-bottom{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
.f-copy{font-size:12px;color:rgba(255,255,255,0.3)}
.f-copy span{color:rgba(255,255,255,0.6)}
.f-dev{font-size:11px;color:rgba(255,255,255,0.2)}
.f-badges{display:flex;align-items:center;gap:10px}
.f-badge{display:inline-flex;align-items:center;gap:6px;padding:5px 12px;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);border-radius:7px;font-size:10.5px;color:rgba(255,255,255,0.35)}
.f-badge svg{width:12px;height:12px;stroke:rgba(255,255,255,0.35);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

/* ─── RESPONSIVE ─────────────────────────── */
@media(max-width:900px){
  .kontak-grid{grid-template-columns:1fr}
  .footer-top{grid-template-columns:1fr 1fr;gap:32px}
}
@media(max-width:640px){
  .navbar{padding:0 20px}
  .nav-links,.btn-nav-login{display:none}
  .hamburger{display:flex}
  .form-row{grid-template-columns:1fr}
  .footer-top{grid-template-columns:1fr}
  .footer-bottom{flex-direction:column;text-align:center}
  .cta-btns{flex-direction:column;align-items:center}
  .form-card{padding:24px 20px}
}
</style>
</head>
<body>

<!-- ═══════════════════ NAVBAR ═══════════════════ -->
<nav class="navbar" id="navbar">
  <a href="{{ route('beranda') }}" class="nav-brand">
    <div class="nav-logo">
      <img src="{{ asset('logo.ico') }}" alt="DISKA">
    </div>
    <div>
      <div class="nav-brand-name">DISKA</div>
      <div class="nav-brand-sub">SMKN 11 Bandung</div>
    </div>
  </a>

  <ul class="nav-links">
    <li><a href="{{ route('beranda') }}">Beranda</a></li>
    <li><a href="{{ route('fitur') }}">Fitur</a></li>
    <li><a href="{{ route('panduan') }}">Panduan</a></li>
    <li><a href="{{ route('kontak') }}" class="active">Kontak</a></li>
  </ul>

  <a href="{{ route('login') }}" class="btn-nav-login">
    <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
    Login Admin
  </a>

  <button class="hamburger" id="hamburger" onclick="toggleMenu()">
    <span></span><span></span><span></span>
  </button>
</nav>

<div class="mobile-menu" id="mobileMenu">
  <a href="{{ route('beranda') }}" onclick="toggleMenu()">Beranda</a>
  <a href="{{ route('fitur') }}" onclick="toggleMenu()">Fitur</a>
  <a href="{{ route('panduan') }}" onclick="toggleMenu()">Panduan</a>
  <a href="{{ route('kontak') }}" onclick="toggleMenu()">Kontak</a>
  <a href="{{ route('login') }}" class="m-login" onclick="toggleMenu()">Login Admin</a>
</div>

<!-- ═══════════════════ PAGE HERO ═══════════════════ -->
<section class="page-hero">
  <div class="ring r1"></div>
  <div class="ring r2"></div>

  <div class="page-eyebrow">
    <div class="eyebrow-dot"></div>
    Hubungi Kami
  </div>
  <h1 class="page-title">Ada Pertanyaan<br>atau <em>Kendala?</em></h1>
  <p class="page-desc">Tim DISKA siap membantu. Hubungi kami melalui formulir, email, atau kunjungi langsung sekolah kami di Bandung.</p>
</section>

<!-- ═══════════════════ KONTAK UTAMA ═══════════════════ -->
<section id="kontak-main">
  <div class="wrap">
    <div class="kontak-grid">

      <!-- Info Kontak -->
      <div class="reveal">
        <span class="sec-eyebrow">Informasi Kontak</span>
        <div class="kontak-info-title">Kami Senang Mendengar dari Anda</div>
        <p class="kontak-info-sub">Jangan ragu untuk menghubungi kami. Pertanyaan, masukan, atau laporan masalah — semua kami tanggapi dengan serius.</p>

        <div class="info-item">
          <div class="info-icon">
            <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          </div>
          <div>
            <div class="info-label">Alamat</div>
            <div class="info-value">Jl. Budhi Cilember No.7,<br>Cibeureum, Kota Bandung,<br>Jawa Barat 40184</div>
          </div>
        </div>

        <div class="info-item">
          <div class="info-icon">
            <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.64 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.6a16 16 0 0 0 6 6l.97-.97a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          </div>
          <div>
            <div class="info-label">Telepon</div>
            <div class="info-value"><a href="tel:+62226629683">(022) 6629683</a></div>
          </div>
        </div>

        <div class="info-item">
          <div class="info-icon">
            <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
          </div>
          <div>
            <div class="info-label">Email</div>
            <div class="info-value"><a href="mailto:info@smkn11bandung.sch.id">info@smkn11bandung.sch.id</a></div>
          </div>
        </div>

        <div class="info-item">
          <div class="info-icon">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          </div>
          <div>
            <div class="info-label">Jam Operasional</div>
            <div class="info-value">Senin – Jumat: 07.00 – 15.30 WIB<br>Sabtu: 07.00 – 12.00 WIB</div>
          </div>
        </div>

        <div class="sosmed-wrap">
          <div class="sosmed-label">Ikuti Kami</div>
          <div class="sosmed-list">
            <a href="https://www.instagram.com/info.smkn11bandung/" class="sosmed-btn">
              <svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
              Instagram
            </a>
            <a href="#" class="sosmed-btn">
              <svg viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53A4.48 4.48 0 0 0 22.43.36a9 9 0 0 1-2.88 1.1A4.52 4.52 0 0 0 16.19 0c-2.5 0-4.52 2.02-4.52 4.52 0 .35.04.7.11 1.03A12.83 12.83 0 0 1 2.54.74a4.52 4.52 0 0 0 1.4 6.03A4.5 4.5 0 0 1 1.89 6v.06c0 2.19 1.56 4.02 3.63 4.43a4.52 4.52 0 0 1-2.04.08 4.52 4.52 0 0 0 4.22 3.14A9.07 9.07 0 0 1 1 19.54a12.8 12.8 0 0 0 6.95 2.04c8.34 0 12.9-6.91 12.9-12.9 0-.2 0-.39-.01-.58A9.2 9.2 0 0 0 23 3z"/></svg>
              Twitter
            </a>
            <a href="https://www.youtube.com/c/SMKN11BANDUNG/streams" class="sosmed-btn">
              <svg viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46A2.78 2.78 0 0 0 1.46 6.42 29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58 2.78 2.78 0 0 0 1.95 1.96C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.96A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"/></svg>
              YouTube
            </a>
          </div>
        </div>
      </div>

      <!-- Form Kontak -->
      <div class="reveal d2">
        <div class="form-card">
          <div class="form-title">Kirim Pesan</div>
          <p class="form-sub">Isi formulir di bawah ini dan kami akan merespons dalam 1×24 jam kerja.</p>

          <form id="kontakForm" onsubmit="kirimPesan(event)">
            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="nama">Nama Lengkap</label>
                <input class="form-input" type="text" id="nama" placeholder="Nama Anda" required>
              </div>
              <div class="form-group">
                <label class="form-label" for="peran">Peran</label>
                <select class="form-select" id="peran">
                  <option value="">Pilih peran...</option>
                  <option value="siswa">Siswa</option>
                  <option value="guru">Guru / Wali Kelas</option>
                  <option value="admin">Admin / Kesiswaan</option>
                  <option value="orangtua">Orang Tua / Wali</option>
                  <option value="lainnya">Lainnya</option>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="email">Alamat Email</label>
              <input class="form-input" type="email" id="email" placeholder="email@contoh.com" required>
            </div>

            <div class="form-group">
              <label class="form-label" for="subjek">Subjek</label>
              <select class="form-select" id="subjek">
                <option value="">Pilih topik...</option>
                <option value="teknis">Masalah Teknis / Bug</option>
                <option value="akun">Akun & Login</option>
                <option value="izin">Proses Pengajuan Izin</option>
                <option value="fitur">Permintaan Fitur</option>
                <option value="lainnya">Pertanyaan Umum</option>
              </select>
            </div>

            <div class="form-group full">
              <label class="form-label" for="pesan">Pesan</label>
              <textarea class="form-textarea" id="pesan" placeholder="Ceritakan kendala atau pertanyaan Anda secara detail..." required></textarea>
            </div>

            <button type="submit" class="btn-submit">
              <svg viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
              Kirim Pesan
            </button>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ═══════════════════ LOKASI ═══════════════════ -->
<section id="lokasi">
  <div class="wrap">
    <div class="lokasi-head reveal">
      <span class="sec-eyebrow">Lokasi</span>
      <h2 class="sec-title">Temukan Kami di Sini</h2>
      <p class="sec-desc">SMK Negeri 11 Bandung berlokasi di kawasan Cibeureum, mudah dijangkau dari berbagai penjuru kota.</p>
    </div>
    <div class="maps-frame reveal d1">
      <div class="maps-placeholder-icon">
        <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
      </div>
      <p class="maps-placeholder-text">Jl. Budhi Cilember No.7, Kota Bandung</p>
      <a href="https://maps.google.com/?q=SMKN+11+Bandung" target="_blank" class="maps-placeholder-link">
        <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        Buka di Google Maps
      </a>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ═══════════════════ FAQ ═══════════════════ -->
<section id="faq">
  <div class="wrap">
    <div class="faq-head reveal">
      <span class="sec-eyebrow">FAQ</span>
      <h2 class="sec-title">Pertanyaan yang Sering Ditanyakan</h2>
      <p class="sec-desc">Mungkin pertanyaan Anda sudah terjawab di sini. Jika belum, hubungi kami langsung.</p>
    </div>
    <div class="faq-list reveal d1">

      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">
          Bagaimana cara mengajukan izin melalui DISKA?
          <svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
        </div>
        <div class="faq-a">Siswa cukup membuka aplikasi DISKA yang telah diinstal di HP, lalu pilih menu "Pengajuan Izin", isi formulir secara lengkap termasuk alasan dan lampiran pendukung, kemudian kirim. Pengajuan akan langsung masuk ke wali kelas untuk diproses.</div>
      </div>

      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">
          Lupa password akun admin atau guru, bagaimana solusinya?
          <svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
        </div>
        <div class="faq-a">Pada halaman login, klik tautan "Lupa Password". Masukkan email yang terdaftar dan instruksi pemulihan akan dikirim ke email tersebut. Jika masih mengalami kendala, hubungi admin sistem melalui formulir di halaman ini.</div>
      </div>

      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">
          Apakah DISKA bisa digunakan di iPhone?
          <svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
        </div>
        <div class="faq-a">Ya. DISKA adalah Progressive Web App (PWA) yang kompatibel dengan semua perangkat dan browser modern, termasuk iPhone dan iPad. Buka DISKA melalui Safari, lalu tambahkan ke layar utama menggunakan opsi "Tambahkan ke Layar Utama" di menu bagikan.</div>
      </div>

      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">
          Berapa lama proses persetujuan izin biasanya berlangsung?
          <svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
        </div>
        <div class="faq-a">Proses persetujuan melibatkan tiga tahap: wali kelas, kesiswaan, dan kepala sekolah. Lama prosesnya bergantung pada respons masing-masing pihak. Notifikasi otomatis dikirim ke semua pihak setiap ada perubahan status, sehingga prosesnya terpantau secara real-time.</div>
      </div>

      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">
          Data siswa apakah aman disimpan di DISKA?
          <svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
        </div>
        <div class="faq-a">Keamanan data adalah prioritas utama DISKA. Seluruh data tersimpan di server sekolah dengan enkripsi yang ketat. Akses data hanya bisa dilakukan oleh pihak yang berwenang dengan autentikasi yang telah diverifikasi.</div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════ CTA ═══════════════════ -->
<section id="cta">
  <div class="cta-inner reveal">
    <span class="sec-eyebrow">Mulai Sekarang</span>
    <h2 class="cta-title">Siap Beralih ke Dispensasi Digital?</h2>
    <p class="cta-desc">Guru dan admin bisa langsung masuk melalui browser. Siswa cukup install aplikasi DISKA di HP.</p>
    <div class="cta-btns">
      <a href="{{ route('login') }}" class="btn-cta-white">
        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        Login Admin
      </a>
      <a href="{{ route('panduan') }}" class="btn-cta-ghost">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        Lihat Panduan
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════ FOOTER ═══════════════════ -->
<footer>
  <div class="footer-top">
    <div class="f-brand">
      <div class="f-logo">
        <div class="f-logo-icon">
          <img src="{{ asset('logo.ico') }}" alt="DISKA">
        </div>
        <div>
          <div class="f-logo-name">DISKA</div>
          <div class="f-logo-sub">SMKN 11 Bandung</div>
        </div>
      </div>
      <p class="f-brand-desc">Platform digital dispensasi dan izin akademik siswa SMK Negeri 11 Bandung. Cepat, transparan, tanpa kertas.</p>
      <p class="f-brand-addr">Jl. Budhi Cilember No.7,<br>Kota Bandung, Jawa Barat</p>
    </div>
    <div>
      <div class="f-col-title">Navigasi</div>
      <ul class="f-links">
        <li><a href="{{ route('beranda') }}">Beranda</a></li>
        <li><a href="{{ route('fitur') }}">Fitur</a></li>
        <li><a href="{{ route('panduan') }}">Panduan</a></li>
        <li><a href="{{ route('kontak') }}">Kontak</a></li>
      </ul>
    </div>
    <div>
      <div class="f-col-title">Akses</div>
      <ul class="f-links">
        <li><a href="{{ route('login') }}">Login Admin</a></li>
        <li><a href="{{ route('login') }}">Login Guru</a></li>
        <li><a href="/login-siswa">Login Siswa</a></li>
        <li><a href="{{ route('panduan') }}">Panduan Penggunaan</a></li>
      </ul>
    </div>
    <div>
      <div class="f-col-title">Kontak</div>
      <div class="f-kontak-item">
        <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        <span>info@smkn11bandung.sch.id</span>
      </div>
      <div class="f-kontak-item">
        <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.64 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.6a16 16 0 0 0 6 6l.97-.97a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        <span>(022) 6629683</span>
      </div>
      <div class="f-kontak-item">
        <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        <span>Jl. Budhi Cilember No.7, Bandung</span>
      </div>
    </div>
  </div>

  <div class="f-divider"></div>

  <div class="footer-bottom">
    <div class="f-copy">© {{ date('Y') }} <span>DISKA</span> · SMK Negeri 11 Bandung. Hak cipta dilindungi.</div>
    <div class="f-badges">
      <span class="f-badge">
        <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        Sistem Aman
      </span>
      <span class="f-badge">
        <svg viewBox="0 0 24 24"><polyline points="22 6 9 17 4 12"/></svg>
        Terakreditasi Unggul
      </span>
    </div>
    <div class="f-dev">Dikembangkan oleh siswa RPL SMKN 11 Bandung 2026</div>
  </div>
</footer>

<!-- ═══════════════════ TOAST ═══════════════════ -->
<div class="toast" id="toast">
  <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
  Pesan berhasil dikirim! Kami akan segera menghubungi Anda.
</div>

<script>
/* ── Navbar scroll ── */
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 20);
}, { passive: true });

/* ── Hamburger ── */
function toggleMenu() {
  document.getElementById('hamburger').classList.toggle('open');
  document.getElementById('mobileMenu').classList.toggle('open');
}

/* ── Scroll reveal ── */
const revealObs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('visible'); revealObs.unobserve(e.target); }
  });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
document.querySelectorAll('.reveal').forEach(el => revealObs.observe(el));

/* ── FAQ toggle ── */
function toggleFaq(el) {
  const item = el.closest('.faq-item');
  const isOpen = item.classList.contains('open');
  document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
  if (!isOpen) item.classList.add('open');
}

/* ── Form submit ── */
function kirimPesan(e) {
  e.preventDefault();
  const btn = e.target.querySelector('.btn-submit');
  btn.textContent = 'Mengirim...';
  btn.disabled = true;

  setTimeout(() => {
    e.target.reset();
    btn.innerHTML = '<svg viewBox="0 0 24 24" style="width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round"><polyline points="20 6 9 17 4 12"/></svg> Pesan Terkirim!';
    const toast = document.getElementById('toast');
    toast.classList.add('show');
    setTimeout(() => {
      toast.classList.remove('show');
      btn.innerHTML = '<svg viewBox="0 0 24 24" style="width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg> Kirim Pesan';
      btn.disabled = false;
    }, 4000);
  }, 1200);
}

/* ── Service Worker ── */
if ('serviceWorker' in navigator) {
  navigator.serviceWorker.register('/service-worker.js').catch(() => {});
}
</script>
</body>
</html>