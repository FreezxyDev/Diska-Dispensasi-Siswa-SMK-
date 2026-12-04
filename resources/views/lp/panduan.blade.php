<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#5A7863">
<title>Panduan — DISKA</title>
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

/* hero pills */
.hero-pills{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:28px;position:relative;z-index:1;animation:fadeUp 0.7s 0.44s ease both}
.hero-pill{
  display:inline-flex;align-items:center;gap:7px;
  padding:7px 16px;
  background:rgba(255,255,255,0.08);
  border:1px solid rgba(255,255,255,0.16);
  border-radius:20px;font-size:12px;font-weight:600;color:rgba(255,255,255,0.7);
  cursor:pointer;transition:all 0.2s;text-decoration:none;
}
.hero-pill:hover,.hero-pill.active{background:rgba(255,255,255,0.18);color:#fff}
.hero-pill svg{width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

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
@keyframes cardIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}

/* ─── PERAN SELECTOR ─────────────────────── */
#peran-section{background:var(--surface)}
.peran-head{text-align:center;margin-bottom:40px}
.peran-head .sec-desc{margin:0 auto}

.peran-tabs{
  display:flex;gap:0;
  background:var(--bg);border:1px solid var(--border);
  border-radius:var(--radius-lg);overflow:hidden;
  margin-bottom:44px;
}
.peran-tab{
  flex:1;padding:16px 20px;
  display:flex;align-items:center;justify-content:center;gap:9px;
  font-size:13.5px;font-weight:600;color:var(--teks-mute);
  cursor:pointer;border:none;background:none;
  font-family:inherit;transition:all 0.22s;
  border-right:1px solid var(--border);
}
.peran-tab:last-child{border-right:none}
.peran-tab:hover{color:var(--aksen)}
.peran-tab.active{background:var(--aksen-tua);color:#fff}
.peran-tab svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

/* ─── PANDUAN KONTEN ─────────────────────── */
.panduan-panel{display:none}
.panduan-panel.active{display:block}

/* step cards */
.step-cards{display:flex;flex-direction:column;gap:16px}
.step-card{
  display:grid;grid-template-columns:auto 1fr;gap:20px;
  background:var(--bg);border:1px solid var(--border);
  border-radius:var(--radius-lg);padding:24px;
  transition:all 0.22s;
  opacity:0;transform:translateY(16px);
}
.step-card.visible{animation:cardIn 0.45s ease forwards}
.step-card:hover{border-color:var(--primer);box-shadow:var(--shadow);background:var(--surface)}

.step-num-wrap{display:flex;flex-direction:column;align-items:center;gap:0}
.step-num{
  width:42px;height:42px;border-radius:12px;flex-shrink:0;
  background:rgba(90,120,99,0.1);
  display:flex;align-items:center;justify-content:center;
  font-family:'Arvo',Georgia,serif;font-size:15px;font-weight:700;color:var(--aksen);
}
.step-line{flex:1;width:2px;background:var(--border);margin:6px 0;min-height:16px}
.step-card:last-child .step-line{display:none}

.step-title{font-size:15px;font-weight:700;color:var(--teks);margin-bottom:6px}
.step-desc{font-size:13px;color:var(--teks-mid);line-height:1.75}
.step-tag{
  display:inline-flex;align-items:center;gap:5px;margin-top:10px;
  font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;
  color:var(--aksen);background:rgba(90,120,99,0.08);
  border-radius:8px;padding:3px 10px;
}
.step-tag svg{width:11px;height:11px;stroke:var(--aksen);fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}

/* ─── INSTALL PWA ────────────────────────── */
#install-section{background:var(--bg)}
.install-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px}
.install-card{
  background:var(--surface);border:1px solid var(--border);
  border-radius:var(--radius-lg);overflow:hidden;
  box-shadow:var(--shadow);
}
.install-card-head{
  background:linear-gradient(135deg,var(--aksen-tua),var(--aksen));
  padding:24px 24px 20px;
  display:flex;align-items:center;gap:14px;
}
.install-card-icon{width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,0.12);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.install-card-icon svg{width:22px;height:22px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.install-card-h{font-family:'Arvo',Georgia,serif;font-size:17px;font-weight:700;color:#fff}
.install-card-sub{font-size:11px;color:rgba(255,255,255,0.5);margin-top:2px}
.install-card-body{padding:20px 24px}
.install-steps{display:flex;flex-direction:column;gap:10px}
.install-step{
  display:flex;align-items:flex-start;gap:12px;
  padding:12px 14px;
  background:var(--bg);border:1px solid var(--border);
  border-radius:var(--radius);
}
.install-step-num{width:24px;height:24px;border-radius:7px;background:var(--aksen);color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0}
.install-step-text{font-size:12.5px;color:var(--teks-mid);line-height:1.6;font-weight:500}
.install-step-text strong{color:var(--aksen)}

/* ─── VIDEO / TIP SECTION ────────────────── */
#tips-section{background:var(--surface)}
.tips-head{text-align:center;margin-bottom:44px}
.tips-head .sec-desc{margin:0 auto}
.tips-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.tip-card{
  background:var(--bg);border:1px solid var(--border);
  border-radius:var(--radius-lg);padding:24px;
  transition:all 0.22s;
  opacity:0;transform:translateY(18px);
}
.tip-card.visible{animation:cardIn 0.45s ease forwards}
.tip-card:hover{border-color:var(--primer);box-shadow:var(--shadow);background:var(--surface);transform:translateY(-3px)}
.tip-icon{width:44px;height:44px;border-radius:12px;background:rgba(90,120,99,0.1);display:flex;align-items:center;justify-content:center;margin-bottom:14px}
.tip-icon svg{width:20px;height:20px;stroke:var(--aksen);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.tip-title{font-size:14px;font-weight:700;color:var(--teks);margin-bottom:7px}
.tip-desc{font-size:12.5px;color:var(--teks-mid);line-height:1.7}
.tip-badge{display:inline-block;margin-top:12px;font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--aksen);background:rgba(90,120,99,0.08);border-radius:20px;padding:3px 10px}

/* ─── STRIP ANGKA ────────────────────────── */
.strip-angka{
  background:var(--aksen-tua);
  padding:56px 28px;
  display:flex;align-items:center;justify-content:center;
}
.angka-inner{
  max-width:900px;width:100%;
  display:grid;grid-template-columns:repeat(4,1fr);gap:0;
  border:1px solid rgba(255,255,255,0.1);border-radius:var(--radius-lg);overflow:hidden;
}
.angka-item{padding:32px 20px;text-align:center;border-right:1px solid rgba(255,255,255,0.08)}
.angka-item:last-child{border-right:none}
.angka-num{font-family:'Arvo',Georgia,serif;font-size:36px;font-weight:700;color:var(--emas-muda);line-height:1}
.angka-lbl{font-size:10.5px;font-weight:600;color:rgba(255,255,255,0.4);letter-spacing:1.5px;text-transform:uppercase;margin-top:8px}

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
  .install-grid{grid-template-columns:1fr}
  .tips-grid{grid-template-columns:1fr 1fr}
  .footer-top{grid-template-columns:1fr 1fr;gap:32px}
  .angka-inner{grid-template-columns:1fr 1fr}
  .angka-item:nth-child(2){border-right:none}
  .peran-tabs{flex-direction:column}
  .peran-tab{border-right:none;border-bottom:1px solid var(--border)}
  .peran-tab:last-child{border-bottom:none}
}
@media(max-width:640px){
  .navbar{padding:0 20px}
  .nav-links,.btn-nav-login{display:none}
  .hamburger{display:flex}
  .tips-grid{grid-template-columns:1fr}
  .footer-top{grid-template-columns:1fr}
  .footer-bottom{flex-direction:column;text-align:center}
  .cta-btns{flex-direction:column;align-items:center}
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
    <li><a href="{{ route('panduan') }}" class="active">Panduan</a></li>
    <li><a href="{{ route('kontak') }}">Kontak</a></li>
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
    Dokumentasi Penggunaan
  </div>
  <h1 class="page-title">Panduan<br><em>Penggunaan DISKA</em></h1>
  <p class="page-desc">Pelajari cara menggunakan DISKA sesuai peran Anda — siswa, wali kelas, atau admin kesiswaan. Mulai dari install hingga mencetak surat.</p>

  <div class="hero-pills">
    <a href="#peran-section" class="hero-pill">
      <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      Siswa
    </a>
    <a href="#peran-section" class="hero-pill">
      <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Guru / Wali Kelas
    </a>
    <a href="#peran-section" class="hero-pill">
      <svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
      Admin
    </a>
    <a href="#install-section" class="hero-pill">
      <svg viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
      Install Aplikasi
    </a>
  </div>
</section>

<!-- ═══════════════════ PANDUAN PER PERAN ═══════════════════ -->
<section id="peran-section">
  <div class="wrap">
    <div class="peran-head reveal">
      <span class="sec-eyebrow">Langkah demi Langkah</span>
      <h2 class="sec-title">Pilih Panduan Sesuai Peran Anda</h2>
      <p class="sec-desc">Setiap peran memiliki alur yang berbeda. Pilih tab yang sesuai untuk melihat panduan lengkapnya.</p>
    </div>

    <!-- Tabs -->
    <div class="peran-tabs reveal d1">
      <button class="peran-tab active" onclick="gantiPanel('siswa', this)">
        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        Siswa
      </button>
      <button class="peran-tab" onclick="gantiPanel('guru', this)">
        <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        Guru / Wali Kelas
      </button>
      <button class="peran-tab" onclick="gantiPanel('kesiswaan', this)">
        <svg viewBox="0 0 24 24"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
        Kesiswaan
      </button>
      <button class="peran-tab" onclick="gantiPanel('admin', this)">
        <svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
        Admin
      </button>
    </div>

    <!-- Panel: Siswa -->
    <div class="panduan-panel active" id="panel-siswa">
      <div class="step-cards">
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">01</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Install Aplikasi DISKA</div>
            <div class="step-desc">Buka browser di HP Anda (Chrome di Android, Safari di iPhone), akses URL DISKA yang diberikan pihak sekolah, lalu tambahkan ke layar utama. Selanjutnya buka dari ikon DISKA seperti aplikasi biasa.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg> PWA — tanpa Play Store</span>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">02</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Login dengan Akun Siswa</div>
            <div class="step-desc">Masukkan NIS (Nomor Induk Siswa) dan password yang telah diberikan oleh pihak sekolah. Jika lupa password, hubungi wali kelas atau admin untuk direset.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg> Login aman</span>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">03</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Buat Pengajuan Izin Baru</div>
            <div class="step-desc">Dari halaman utama, ketuk tombol <strong>+ Ajukan Izin</strong>. Isi jenis izin (sakit, dispensasi, kegiatan), tanggal, alasan, dan unggah lampiran pendukung seperti surat dokter bila ada.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Formulir digital</span>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">04</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Pantau Status Pengajuan</div>
            <div class="step-desc">Setelah dikirim, pengajuan Anda masuk ke tab <strong>Riwayat Izin</strong>. Status akan berubah secara otomatis — Menunggu Wali Kelas → Menunggu Kesiswaan → Disetujui / Ditolak. Notifikasi push dikirim di setiap perubahan status.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> Real-time</span>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">05</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Unduh Surat Dispensasi</div>
            <div class="step-desc">Setelah pengajuan disetujui penuh, tombol <strong>Unduh PDF</strong> akan muncul. Surat dispensasi resmi berlogo SMKN 11 Bandung langsung tersedia, siap dicetak atau disimpan untuk diserahkan ke pihak terkait.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg> PDF resmi</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Panel: Guru -->
    <div class="panduan-panel" id="panel-guru">
      <div class="step-cards">
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">01</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Login sebagai Guru / Wali Kelas</div>
            <div class="step-desc">Akses DISKA melalui browser di laptop atau HP. Masukkan email dan password yang telah dibuat oleh admin. Guru tidak perlu menginstal aplikasi khusus — cukup buka melalui browser.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg> Login guru</span>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">02</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Terima Notifikasi Pengajuan Masuk</div>
            <div class="step-desc">Setiap ada siswa dari kelas Anda yang mengajukan izin, Anda akan menerima notifikasi push dan email. Buka halaman <strong>Pengajuan Masuk</strong> untuk melihat daftar pengajuan yang perlu diproses.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg> Notifikasi otomatis</span>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">03</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Tinjau Detail Pengajuan</div>
            <div class="step-desc">Klik salah satu pengajuan untuk melihat detail lengkap: nama siswa, tanggal, jenis izin, alasan, dan lampiran yang diunggah. Periksa semua informasi sebelum mengambil keputusan.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg> Tinjau lampiran</span>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">04</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Setujui atau Tolak Pengajuan</div>
            <div class="step-desc">Klik tombol <strong>Setujui</strong> untuk meneruskan ke kesiswaan, atau <strong>Tolak</strong> dengan mengisi alasan penolakan. Siswa akan langsung mendapat notifikasi mengenai keputusan Anda.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Proses cepat</span>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">05</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Pantau Rekap Izin Kelas</div>
            <div class="step-desc">Di halaman <strong>Rekap Kelas</strong>, Anda bisa melihat statistik izin seluruh siswa dalam kelas Anda — jumlah izin per siswa, jenis izin terbanyak, dan riwayat lengkap untuk pelaporan.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg> Rekap & statistik</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Panel: Kesiswaan -->
    <div class="panduan-panel" id="panel-kesiswaan">
      <div class="step-cards">
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">01</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Login sebagai Kesiswaan</div>
            <div class="step-desc">Buka DISKA melalui browser dan login dengan akun kesiswaan yang telah disiapkan admin. Halaman dashboard kesiswaan berbeda dari guru — menampilkan semua pengajuan lintas kelas yang sudah disetujui wali kelas.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg> Akses kesiswaan</span>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">02</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Proses Pengajuan dari Wali Kelas</div>
            <div class="step-desc">Pengajuan yang sudah disetujui wali kelas masuk ke antrian kesiswaan. Tinjau kembali detail dan lampiran, lalu beri persetujuan akhir. Kesiswaan adalah tahap kedua dalam alur tiga langkah DISKA.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg> Tahap 2 dari 3</span>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">03</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Teruskan ke Kepala Sekolah</div>
            <div class="step-desc">Setelah kesiswaan menyetujui, pengajuan otomatis diteruskan ke kepala sekolah untuk persetujuan final. Anda dapat memantau progres semua pengajuan dari dashboard utama kesiswaan.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg> Otomatis diteruskan</span>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">04</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Cetak atau Ekspor Rekap Bulanan</div>
            <div class="step-desc">Di menu <strong>Laporan</strong>, pilih rentang tanggal dan filter kelas untuk menghasilkan rekap izin dalam format PDF atau Excel. Data ini berguna untuk rapat bulanan dan pelaporan ke kepala sekolah.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg> Laporan PDF / Excel</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Panel: Admin -->
    <div class="panduan-panel" id="panel-admin">
      <div class="step-cards">
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">01</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Login sebagai Admin Sistem</div>
            <div class="step-desc">Admin memiliki akses penuh ke seluruh sistem DISKA. Login menggunakan akun superadmin yang dikonfigurasi saat setup awal. Dari dashboard admin, semua data dapat dikelola.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg> Akses penuh</span>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">02</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Kelola Data Siswa & Guru</div>
            <div class="step-desc">Di menu <strong>Manajemen Pengguna</strong>, admin dapat menambah, mengedit, atau menonaktifkan akun siswa dan guru. Import data massal dari file Excel juga tersedia untuk efisiensi.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg> Manajemen pengguna</span>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">03</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Atur Konfigurasi Sekolah</div>
            <div class="step-desc">Di menu <strong>Pengaturan</strong>, admin dapat mengatur nama sekolah, logo, tahun ajaran aktif, dan konfigurasi alur persetujuan. Perubahan akan berlaku real-time di seluruh tampilan DISKA.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg> Konfigurasi sistem</span>
          </div>
        </div>
        <div class="step-card">
          <div class="step-num-wrap">
            <div class="step-num">04</div>
            <div class="step-line"></div>
          </div>
          <div class="step-body">
            <div class="step-title">Monitor & Audit Log</div>
            <div class="step-desc">Semua aktivitas penting tercatat di log sistem — siapa yang menyetujui, kapan, dan dari mana. Admin dapat mengunduh log audit untuk keperluan keamanan dan pelaporan.</div>
            <span class="step-tag"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg> Audit trail</span>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<div class="divider"></div>

<!-- ═══════════════════ INSTALL ═══════════════════ -->
<section id="install-section">
  <div class="wrap">
    <div class="reveal" style="text-align:center;margin-bottom:40px">
      <span class="sec-eyebrow">Instalasi Aplikasi</span>
      <h2 class="sec-title">Cara Pasang DISKA di HP</h2>
      <p class="sec-desc" style="margin:0 auto">DISKA adalah Progressive Web App yang bisa dipasang di layar utama seperti aplikasi native — tanpa Play Store atau App Store.</p>
    </div>
    <div class="install-grid">

      <!-- Android -->
      <div class="reveal d1">
        <div class="install-card">
          <div class="install-card-head">
            <div class="install-card-icon">
              <svg viewBox="0 0 24 24"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
            </div>
            <div>
              <div class="install-card-h">Android</div>
              <div class="install-card-sub">Chrome / Edge / Samsung Internet</div>
            </div>
          </div>
          <div class="install-card-body">
            <div class="install-steps">
              <div class="install-step">
                <div class="install-step-num">1</div>
                <div class="install-step-text">Buka DISKA di <strong>Chrome</strong> atau browser Android Anda</div>
              </div>
              <div class="install-step">
                <div class="install-step-num">2</div>
                <div class="install-step-text">Ketuk tombol <strong>Pasang Aplikasi</strong> yang muncul di bagian bawah layar</div>
              </div>
              <div class="install-step">
                <div class="install-step-num">3</div>
                <div class="install-step-text">Jika tidak muncul otomatis, ketuk ikon <strong>⋮ (menu tiga titik)</strong> di pojok kanan atas</div>
              </div>
              <div class="install-step">
                <div class="install-step-num">4</div>
                <div class="install-step-text">Pilih <strong>"Tambahkan ke Layar Utama"</strong> atau <strong>"Install App"</strong></div>
              </div>
              <div class="install-step">
                <div class="install-step-num">5</div>
                <div class="install-step-text">Konfirmasi pemasangan — ikon DISKA akan muncul di layar utama HP Anda</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- iOS -->
      <div class="reveal d2">
        <div class="install-card">
          <div class="install-card-head">
            <div class="install-card-icon">
              <svg viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
            </div>
            <div>
              <div class="install-card-h">iPhone / iPad</div>
              <div class="install-card-sub">Safari (wajib gunakan Safari)</div>
            </div>
          </div>
          <div class="install-card-body">
            <div class="install-steps">
              <div class="install-step">
                <div class="install-step-num">1</div>
                <div class="install-step-text">Buka DISKA menggunakan aplikasi <strong>Safari</strong> (bukan Chrome)</div>
              </div>
              <div class="install-step">
                <div class="install-step-num">2</div>
                <div class="install-step-text">Ketuk ikon <strong>Bagikan</strong> (kotak dengan panah ke atas) di bagian bawah layar</div>
              </div>
              <div class="install-step">
                <div class="install-step-num">3</div>
                <div class="install-step-text">Gulir ke bawah dan pilih <strong>"Tambahkan ke Layar Utama"</strong></div>
              </div>
              <div class="install-step">
                <div class="install-step-num">4</div>
                <div class="install-step-text">Pastikan nama aplikasinya <strong>DISKA</strong>, lalu ketuk <strong>Tambahkan</strong></div>
              </div>
              <div class="install-step">
                <div class="install-step-num">5</div>
                <div class="install-step-text">Ikon DISKA akan muncul di layar utama — buka seperti aplikasi biasa</div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ═══════════════════ TIPS ═══════════════════ -->
<section id="tips-section">
  <div class="wrap">
    <div class="tips-head reveal">
      <span class="sec-eyebrow">Tips & Trik</span>
      <h2 class="sec-title">Gunakan DISKA Lebih Efektif</h2>
      <p class="sec-desc">Beberapa tips yang perlu diketahui agar pengalaman menggunakan DISKA lebih lancar.</p>
    </div>
    <div class="tips-grid">
      <div class="tip-card">
        <div class="tip-icon"><svg viewBox="0 0 24 24"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg></div>
        <div class="tip-title">Aktifkan Notifikasi Push</div>
        <div class="tip-desc">Izinkan DISKA mengirim notifikasi agar Anda tidak ketinggalan update status pengajuan. Notifikasi muncul langsung di layar meski aplikasi ditutup.</div>
        <span class="tip-badge">Disarankan</span>
      </div>
      <div class="tip-card">
        <div class="tip-icon"><svg viewBox="0 0 24 24"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg></div>
        <div class="tip-title">Foto Lampiran yang Jelas</div>
        <div class="tip-desc">Pastikan foto surat dokter atau keterangan yang diunggah tidak buram dan semua teks terbaca. Lampiran yang jelas mempercepat proses persetujuan.</div>
        <span class="tip-badge">Siswa</span>
      </div>
      <div class="tip-card">
        <div class="tip-icon"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
        <div class="tip-title">Jaga Kerahasiaan Password</div>
        <div class="tip-desc">Jangan bagikan password akun Anda kepada siapapun, termasuk teman. Jika password diketahui orang lain, segera ganti melalui menu Profil.</div>
        <span class="tip-badge">Semua peran</span>
      </div>
      <div class="tip-card">
        <div class="tip-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
        <div class="tip-title">Ajukan Izin Sebelum Hari H</div>
        <div class="tip-desc">Pengajuan lebih awal memberi waktu cukup bagi wali kelas dan kesiswaan untuk memproses. Izin mendadak tetap bisa diajukan, namun persetujuan bergantung pada ketersediaan pihak terkait.</div>
        <span class="tip-badge">Siswa</span>
      </div>
      <div class="tip-card">
        <div class="tip-icon"><svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></div>
        <div class="tip-title">Cek Rekap Secara Rutin</div>
        <div class="tip-desc">Guru wali kelas disarankan rutin membuka halaman rekap mingguan untuk memastikan tidak ada pengajuan yang tertunda lebih dari satu hari kerja.</div>
        <span class="tip-badge">Guru</span>
      </div>
      <div class="tip-card">
        <div class="tip-icon"><svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
        <div class="tip-title">Hubungi Admin jika Ada Kendala</div>
        <div class="tip-desc">Jika mengalami error atau kesulitan mengakses fitur, hubungi admin sekolah atau gunakan halaman Kontak. Sertakan screenshot error untuk penanganan lebih cepat.</div>
        <span class="tip-badge">Semua peran</span>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ STRIP ANGKA ═══════════════════ -->
<div class="strip-angka reveal">
  <div class="angka-inner">
    <div class="angka-item"><div class="angka-num">3</div><div class="angka-lbl">Tahap Persetujuan</div></div>
    <div class="angka-item"><div class="angka-num">5</div><div class="angka-lbl">Menit Setup Awal</div></div>
    <div class="angka-item"><div class="angka-num">24/7</div><div class="angka-lbl">Akses Kapanpun</div></div>
    <div class="angka-item"><div class="angka-num">0</div><div class="angka-lbl">Kertas Dipakai</div></div>
  </div>
</div>

<!-- ═══════════════════ CTA ═══════════════════ -->
<section id="cta">
  <div class="cta-inner reveal">
    <span class="sec-eyebrow">Butuh Bantuan Lebih?</span>
    <h2 class="cta-title">Masih Ada Pertanyaan?</h2>
    <p class="cta-desc">Tim kami siap membantu. Hubungi melalui halaman kontak atau langsung login dan mulai gunakan DISKA sekarang.</p>
    <div class="cta-btns">
      <a href="{{ route('login') }}" class="btn-cta-white">
        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        Login Sekarang
      </a>
      <a href="{{ route('kontak') }}" class="btn-cta-ghost">
        <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        Hubungi Kami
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
        <li><a href="#install-section">Install Aplikasi</a></li>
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

/* ── Step cards stagger ── */
const cardObs = new IntersectionObserver(entries => {
  entries.forEach((e, i) => {
    if (e.isIntersecting) {
      setTimeout(() => e.target.classList.add('visible'), i * 80);
      cardObs.unobserve(e.target);
    }
  });
}, { threshold: 0.08 });

function observeCards() {
  document.querySelectorAll('.step-card:not(.observed), .tip-card:not(.observed)').forEach(el => {
    el.classList.add('observed');
    cardObs.observe(el);
  });
}
observeCards();

/* ── Peran tab switch ── */
function gantiPanel(id, btn) {
  document.querySelectorAll('.panduan-panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.peran-tab').forEach(t => t.classList.remove('active'));
  document.getElementById('panel-' + id).classList.add('active');
  btn.classList.add('active');

  // re-observe cards in the new panel
  document.querySelectorAll('#panel-' + id + ' .step-card').forEach(el => {
    el.classList.remove('visible', 'observed');
  });
  setTimeout(observeCards, 50);
}

/* ── Service Worker ── */
if ('serviceWorker' in navigator) {
  navigator.serviceWorker.register('/service-worker.js').catch(() => {});
}
</script>
</body>
</html>