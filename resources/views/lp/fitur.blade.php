<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#5A7863">
<title>Fitur — DISKA</title>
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
  --shadow-lg: 0 24px 64px rgba(0,0,0,0.12);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Sanchez',Georgia,serif;background:var(--surface);color:var(--teks);overflow-x:hidden}

/* ─── NAVBAR ─────────────────────────────── */
.navbar{
  position:fixed;top:0;left:0;right:0;z-index:500;
  height:66px;background:transparent;
  border-bottom:1px solid transparent;
  display:flex;align-items:center;padding:0 48px;gap:16px;
  transition:background .35s,border-color .35s,box-shadow .35s;
}
.navbar.scrolled{
  background:rgba(28,44,34,0.96);
  border-bottom-color:rgba(255,255,255,0.07);
  box-shadow:0 6px 32px rgba(0,0,0,.2);
  backdrop-filter:blur(18px);
}
.nav-brand{display:flex;align-items:center;gap:12px;text-decoration:none}
.nav-logo{width:38px;height:38px;border-radius:11px;background:rgba(255,255,255,.12);display:flex;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,.18);flex-shrink:0}
.nav-logo img{width:24px;height:24px;object-fit:contain}
.nav-brand-name{font-family:'Coustard',Georgia,serif;font-size:16px;font-weight:700;color:#fff;letter-spacing:.3px}
.nav-brand-sub{font-size:9px;color:rgba(255,255,255,.45);letter-spacing:2px;text-transform:uppercase;margin-top:1px}
.nav-links{display:flex;align-items:center;gap:2px;list-style:none;margin-left:auto}
.nav-links a{padding:7px 15px;font-size:13px;font-weight:500;color:rgba(255,255,255,.75);text-decoration:none;border-radius:9px;transition:all .18s}
.nav-links a:hover,.nav-links a.active{color:#fff;background:rgba(255,255,255,.1)}
.btn-nav-login{display:inline-flex;align-items:center;gap:7px;padding:9px 20px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.22);color:#fff;border-radius:10px;font-size:13px;font-weight:600;text-decoration:none;flex-shrink:0;transition:all .2s;margin-left:12px}
.btn-nav-login:hover{background:rgba(255,255,255,.2)}
.btn-nav-login svg{width:13px;height:13px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}
.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;background:none;border:none;margin-left:auto;padding:4px}
.hamburger span{width:22px;height:2px;background:rgba(255,255,255,.8);border-radius:2px;transition:all .25s;display:block}
.hamburger.open span:nth-child(1){transform:translateY(7px) rotate(45deg)}
.hamburger.open span:nth-child(2){opacity:0}
.hamburger.open span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
.mobile-menu{display:none;position:fixed;top:66px;left:0;right:0;z-index:499;background:rgba(28,44,34,.97);backdrop-filter:blur(20px);border-bottom:1px solid rgba(255,255,255,.08);padding:12px 20px 24px;flex-direction:column;gap:4px}
.mobile-menu.open{display:flex}
.mobile-menu a{padding:12px 16px;font-size:14px;font-weight:500;color:rgba(255,255,255,.8);text-decoration:none;border-radius:10px;transition:all .17s}
.mobile-menu a:hover{background:rgba(255,255,255,.08);color:#fff}
.mobile-menu .m-login{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:#fff!important;font-weight:600;text-align:center;margin-top:8px}

/* ─── PAGE HERO ──────────────────────────── */
.page-hero{
  min-height:52vh;
  background:linear-gradient(148deg,#243d2d 0%,#3b5244 50%,#4f7060 100%);
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  text-align:center;padding:120px 28px 80px;
  position:relative;overflow:hidden;
}
.page-hero::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px);background-size:56px 56px;pointer-events:none}
.page-hero::after{content:'';position:absolute;inset:0;background:radial-gradient(circle at 70% 40%,rgba(201,166,106,.08) 0%,transparent 55%);pointer-events:none}
.ring{position:absolute;border-radius:50%;border:1px solid rgba(255,255,255,.04);pointer-events:none}
.r1{width:600px;height:600px;top:-220px;right:-180px}
.r2{width:360px;height:360px;top:-80px;right:-30px}

.page-eyebrow{display:inline-flex;align-items:center;gap:8px;padding:5px 16px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);border-radius:20px;font-size:10px;font-weight:600;letter-spacing:2.5px;text-transform:uppercase;color:rgba(255,255,255,.65);margin-bottom:24px;position:relative;z-index:1;animation:fadeUp .7s .1s ease both}
.eyebrow-dot{width:5px;height:5px;background:var(--emas-muda);border-radius:50%;animation:blink 2s infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.25}}
.page-title{font-family:'Arvo',Georgia,serif;font-size:clamp(34px,5.5vw,62px);line-height:1.1;font-weight:700;color:#fff;margin-bottom:16px;position:relative;z-index:1;animation:fadeUp .7s .2s ease both}
.page-title em{font-style:italic;color:var(--emas-muda)}
.page-desc{font-size:15px;line-height:1.85;color:rgba(255,255,255,.55);max-width:540px;position:relative;z-index:1;animation:fadeUp .7s .32s ease both}

/* ─── TAB NAV ────────────────────────────── */
.tab-nav{
  position:sticky;top:66px;z-index:400;
  background:var(--surface);
  border-bottom:2px solid var(--border);
  padding:0 48px;
  display:flex;gap:0;overflow-x:auto;
  scrollbar-width:none;
}
.tab-nav::-webkit-scrollbar{display:none}
.tab-btn{
  display:inline-flex;align-items:center;gap:8px;
  padding:16px 20px;font-size:13px;font-weight:600;
  color:var(--teks-mute);border:none;background:none;cursor:pointer;
  font-family:inherit;white-space:nowrap;
  border-bottom:2.5px solid transparent;margin-bottom:-2px;
  transition:all .2s;
}
.tab-btn:hover{color:var(--aksen)}
.tab-btn.active{color:var(--aksen);border-bottom-color:var(--aksen)}
.tab-btn svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

/* ─── SHARED ─────────────────────────────── */
.wrap{max-width:1020px;margin:0 auto;padding:80px 28px}
.sec-eyebrow{display:inline-block;font-family:'Coustard',Georgia,serif;font-size:9.5px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:var(--aksen);background:rgba(90,120,99,.09);border-radius:20px;padding:4px 13px;margin-bottom:12px}
.sec-title{font-family:'Arvo',Georgia,serif;font-size:clamp(22px,3vw,36px);font-weight:700;color:var(--aksen-tua);line-height:1.2;margin-bottom:12px}
.sec-desc{font-size:14.5px;color:var(--teks-mid);line-height:1.8;max-width:520px}
.divider{height:1px;background:var(--border);margin:0 28px}
.reveal{opacity:0;transform:translateY(26px);transition:opacity .6s ease,transform .6s ease}
.reveal.visible{opacity:1;transform:translateY(0)}
.d1{transition-delay:.1s}.d2{transition-delay:.18s}.d3{transition-delay:.26s}.d4{transition-delay:.34s}.d5{transition-delay:.42s}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
@keyframes cardIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}

/* ─── FEATURE SECTION LAYOUT ─────────────── */
.feat-section{padding:80px 0}
.feat-section:nth-child(even){background:var(--bg)}
.feat-section:nth-child(odd){background:var(--surface)}

/* ─── HERO FEATURE CARD (full-width) ────── */
.feat-hero-card{
  border-radius:var(--radius-lg);overflow:hidden;
  border:1px solid var(--border);
  display:grid;grid-template-columns:1fr 1.1fr;
  box-shadow:var(--shadow-lg);
  margin-top:40px;
}
.feat-hero-visual{
  background:linear-gradient(140deg,var(--aksen-tua) 0%,var(--aksen) 100%);
  padding:48px 40px;display:flex;flex-direction:column;justify-content:space-between;
  position:relative;overflow:hidden;min-height:380px;
}
.feat-hero-visual::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.03) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.03) 1px,transparent 1px);background-size:32px 32px}
.feat-visual-icon{width:60px;height:60px;border-radius:16px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;position:relative;z-index:1}
.feat-visual-icon svg{width:28px;height:28px;stroke:#fff;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.feat-visual-title{font-family:'Arvo',Georgia,serif;font-size:28px;font-weight:700;color:#fff;line-height:1.2;position:relative;z-index:1}
.feat-visual-title em{font-style:italic;color:var(--emas-muda)}
.feat-visual-badge{display:inline-flex;align-items:center;gap:6px;padding:4px 12px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.18);border-radius:20px;font-size:9.5px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.6);position:relative;z-index:1}
.feat-hero-content{padding:48px 44px;display:flex;flex-direction:column;justify-content:center;gap:20px}
.feat-hero-content .sec-desc{max-width:none}
.step-flow{display:flex;flex-direction:column;gap:12px;margin-top:8px}
.step-row{display:flex;align-items:flex-start;gap:14px}
.step-dot{width:28px;height:28px;border-radius:8px;flex-shrink:0;background:rgba(90,120,99,.1);display:flex;align-items:center;justify-content:center;font-family:'Arvo',Georgia,serif;font-size:11px;font-weight:700;color:var(--aksen);margin-top:1px}
.step-row-title{font-size:13.5px;font-weight:700;color:var(--teks);margin-bottom:2px}
.step-row-desc{font-size:12px;color:var(--teks-mid);line-height:1.6}
.feat-tag{display:inline-flex;align-items:center;gap:6px;padding:5px 12px;background:rgba(90,120,99,.08);border:1px solid rgba(90,120,99,.15);border-radius:8px;font-size:10.5px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--aksen)}
.feat-tag svg{width:11px;height:11px;stroke:var(--aksen);fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}
.feat-tags{display:flex;gap:8px;flex-wrap:wrap;margin-top:8px}

/* ─── SPLIT LAYOUT ───────────────────────── */
.feat-split{display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center;margin-top:0}
.feat-split.reverse{direction:rtl}
.feat-split.reverse>*{direction:ltr}
.feat-visual-box{
  border-radius:var(--radius-lg);overflow:hidden;
  border:1px solid var(--border);box-shadow:var(--shadow);
}
.feat-visual-header{
  background:linear-gradient(135deg,var(--aksen-tua),var(--aksen));
  padding:28px 28px 20px;display:flex;align-items:flex-start;gap:16px;
}
.feat-visual-header .icon{width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,.12);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.feat-visual-header .icon svg{width:22px;height:22px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.feat-visual-header h3{font-family:'Arvo',Georgia,serif;font-size:18px;font-weight:700;color:#fff;line-height:1.25;margin-bottom:4px}
.feat-visual-header p{font-size:11.5px;color:rgba(255,255,255,.5)}
.feat-visual-body{background:var(--surface);padding:20px 24px}

/* mock UI elements */
.mock-row{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:9px;background:var(--bg);border:1px solid var(--border);margin-bottom:8px;transition:all .2s}
.mock-row:last-child{margin-bottom:0}
.mock-row:hover{border-color:var(--primer)}
.mock-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}
.dot-green{background:#4caf7d}.dot-yellow{background:#f0b429}.dot-red{background:#e5534b}.dot-blue{background:#4a90d9}
.mock-label{font-size:12px;font-weight:600;color:var(--teks);flex:1}
.mock-badge{padding:2px 9px;border-radius:5px;font-size:10px;font-weight:700;letter-spacing:.5px}
.badge-green{background:rgba(76,175,125,.12);color:#2d8a5e}
.badge-yellow{background:rgba(240,180,41,.12);color:#9a6f00}
.badge-red{background:rgba(229,83,75,.12);color:#c0392b}
.badge-blue{background:rgba(74,144,217,.12);color:#2563a8}
.mock-chevron{width:14px;height:14px;stroke:var(--teks-mute);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

.mock-table-head{display:grid;font-size:9.5px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--teks-mute);padding:8px 12px;margin-bottom:6px}
.mock-table-row{display:grid;padding:10px 12px;border-radius:9px;background:var(--bg);border:1px solid var(--border);margin-bottom:6px;align-items:center;font-size:12px}
.mock-table-row:last-child{margin-bottom:0}

/* ─── ROLE GRID ──────────────────────────── */
.role-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:16px;margin-top:36px}
.role-card{border-radius:var(--radius-lg);overflow:hidden;border:1px solid var(--border);box-shadow:var(--shadow);opacity:0;transform:translateY(18px)}
.role-card.visible{animation:cardIn .5s ease forwards}
.role-card:hover{box-shadow:var(--shadow-lg);transform:translateY(-3px)}
.role-header{padding:26px 28px 20px;display:flex;align-items:flex-start;gap:16px}
.role-icon{width:48px;height:48px;border-radius:13px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.role-icon svg{width:23px;height:23px;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.role-title{font-family:'Arvo',Georgia,serif;font-size:17px;font-weight:700;margin-bottom:4px}
.role-subtitle{font-size:11px;font-weight:600;letter-spacing:1px;text-transform:uppercase;opacity:.55}
.role-body{padding:0 28px 28px;display:flex;flex-direction:column;gap:8px}
.role-perm{display:flex;align-items:flex-start;gap:10px;font-size:12.5px;color:var(--teks-mid);line-height:1.55}
.role-check{width:18px;height:18px;border-radius:5px;flex-shrink:0;display:flex;align-items:center;justify-content:center;margin-top:1px}
.role-check svg{width:10px;height:10px;stroke:#fff;fill:none;stroke-width:3;stroke-linecap:round;stroke-linejoin:round}

/* main admin */
.role-card-main .role-header{background:linear-gradient(135deg,#2d4a38,#3b5244)}
.role-card-main .role-icon{background:rgba(201,166,106,.15)}
.role-card-main .role-icon svg{stroke:var(--emas-muda)}
.role-card-main .role-title{color:#fff}
.role-card-main .role-subtitle{color:rgba(255,255,255,.5)}
.role-card-main .role-check{background:var(--aksen)}

/* sub admin */
.role-card-sub .role-header{background:linear-gradient(135deg,#3b5244,#4f7060)}
.role-card-sub .role-icon{background:rgba(255,255,255,.12)}
.role-card-sub .role-icon svg{stroke:#c0ddc8}
.role-card-sub .role-title{color:#fff}
.role-card-sub .role-subtitle{color:rgba(255,255,255,.5)}
.role-card-sub .role-check{background:var(--primer)}

/* wali kelas */
.role-card-wali .role-header{background:var(--bg)}
.role-card-wali .role-icon{background:rgba(90,120,99,.1)}
.role-card-wali .role-icon svg{stroke:var(--aksen)}
.role-card-wali .role-title{color:var(--aksen-tua)}
.role-card-wali .role-subtitle{color:var(--teks-mute)}
.role-card-wali .role-check{background:var(--aksen)}

/* kesiswaan */
.role-card-kesiswaan .role-header{background:var(--bg)}
.role-card-kesiswaan .role-icon{background:rgba(74,144,217,.1)}
.role-card-kesiswaan .role-icon svg{stroke:#4a90d9}
.role-card-kesiswaan .role-title{color:var(--aksen-tua)}
.role-card-kesiswaan .role-subtitle{color:var(--teks-mute)}
.role-card-kesiswaan .role-check{background:#4a90d9}

/* ─── PWA VISUAL ─────────────────────────── */
.pwa-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-top:36px}
.pwa-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:26px;transition:all .24s;opacity:0;transform:translateY(18px)}
.pwa-card.visible{animation:cardIn .5s ease forwards}
.pwa-card:hover{border-color:var(--primer);box-shadow:var(--shadow);transform:translateY(-4px)}
.pwa-icon{width:46px;height:46px;border-radius:12px;background:rgba(90,120,99,.1);display:flex;align-items:center;justify-content:center;margin-bottom:16px}
.pwa-icon svg{width:22px;height:22px;stroke:var(--aksen);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.pwa-title{font-size:14px;font-weight:700;color:var(--teks);margin-bottom:7px}
.pwa-desc{font-size:12px;color:var(--teks-mid);line-height:1.7}
.pwa-platform{display:flex;gap:6px;margin-top:12px;flex-wrap:wrap}
.pwa-plat-tag{padding:2px 8px;border-radius:5px;font-size:9.5px;font-weight:700;letter-spacing:.5px;text-transform:uppercase}
.pt-android{background:rgba(76,175,125,.1);color:#2d8a5e}
.pt-ios{background:rgba(74,144,217,.1);color:#2563a8}
.pt-desktop{background:rgba(90,120,99,.08);color:var(--aksen)}

/* phone mockup */
.phone-wrap{display:flex;justify-content:center;align-items:center;padding:32px 0}
.phone{
  width:180px;height:320px;
  background:var(--aksen-tua);
  border-radius:28px;border:3px solid rgba(255,255,255,.15);
  overflow:hidden;position:relative;
  box-shadow:0 24px 60px rgba(59,82,68,.35),0 0 0 8px rgba(59,82,68,.08);
}
.phone-status{height:28px;background:rgba(0,0,0,.2);display:flex;align-items:center;justify-content:space-between;padding:0 14px;font-size:8px;color:rgba(255,255,255,.5)}
.phone-screen{padding:10px}
.phone-app-icon{width:48px;height:48px;border-radius:14px;background:linear-gradient(135deg,var(--aksen),var(--aksen-tua));margin:0 auto 8px;display:flex;align-items:center;justify-content:center}
.phone-app-icon svg{width:24px;height:24px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.phone-app-name{text-align:center;font-size:9px;color:rgba(255,255,255,.7);font-weight:600}
.phone-notif{background:rgba(255,255,255,.08);border-radius:8px;padding:8px;margin-top:12px}
.phone-notif-title{font-size:8px;font-weight:700;color:rgba(255,255,255,.7);margin-bottom:2px}
.phone-notif-body{font-size:7px;color:rgba(255,255,255,.4);line-height:1.4}
.phone-home-bar{height:4px;background:rgba(255,255,255,.2);border-radius:2px;width:40px;margin:auto;position:absolute;bottom:8px;left:50%;transform:translateX(-50%)}

/* ─── EXPORT VISUAL ──────────────────────── */
.export-options{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:32px}
.export-opt{
  background:var(--bg);border:1px solid var(--border);
  border-radius:var(--radius);padding:20px 18px;
  text-align:center;transition:all .22s;cursor:pointer;
}
.export-opt:hover{background:var(--surface);border-color:var(--primer);box-shadow:var(--shadow);transform:translateY(-2px)}
.export-opt-icon{width:44px;height:44px;border-radius:11px;margin:0 auto 12px;display:flex;align-items:center;justify-content:center}
.export-opt svg{width:21px;height:21px;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.export-opt-name{font-size:13px;font-weight:700;color:var(--teks);margin-bottom:4px}
.export-opt-desc{font-size:11px;color:var(--teks-mute);line-height:1.5}
.export-xlsx .export-opt-icon{background:rgba(30,130,76,.1)}
.export-xlsx svg{stroke:#1e824c}
.export-csv .export-opt-icon{background:rgba(74,144,217,.1)}
.export-csv svg{stroke:#2563a8}
.export-print .export-opt-icon{background:rgba(90,120,99,.1)}
.export-print svg{stroke:var(--aksen)}

/* pdf preview card */
.pdf-preview{
  background:var(--surface);border:1px solid var(--border);
  border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-lg);
  margin-top:0;
}
.pdf-toolbar{background:#f0f0f0;border-bottom:1px solid var(--border);padding:10px 16px;display:flex;align-items:center;gap:10px}
.pdf-dot{width:10px;height:10px;border-radius:50%}
.d-red{background:#e5534b}.d-yellow{background:#f0b429}.d-green{background:#4caf7d}
.pdf-name{font-size:11px;color:var(--teks-mute);margin-left:auto;margin-right:auto;font-weight:500}
.pdf-body{padding:24px;background:var(--bg)}
.pdf-page{background:#fff;border-radius:8px;padding:24px;border:1px solid var(--border);box-shadow:0 4px 16px rgba(0,0,0,.06)}
.pdf-kop{display:flex;align-items:center;gap:14px;padding-bottom:16px;border-bottom:2.5px solid var(--aksen-tua);margin-bottom:16px}
.pdf-kop-logo{width:44px;height:44px;border-radius:10px;background:linear-gradient(135deg,var(--aksen-tua),var(--aksen));display:flex;align-items:center;justify-content:center;flex-shrink:0}
.pdf-kop-logo svg{width:22px;height:22px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.pdf-kop-school{font-size:10.5px;font-weight:700;color:var(--aksen-tua);line-height:1.4}
.pdf-kop-sub{font-size:9px;color:var(--teks-mute)}
.pdf-judul{font-size:13px;font-weight:700;color:var(--teks);text-align:center;margin-bottom:14px;text-transform:uppercase;letter-spacing:.5px}
.pdf-row{display:flex;gap:8px;font-size:11px;margin-bottom:6px}
.pdf-row-key{width:110px;flex-shrink:0;color:var(--teks-mute);font-weight:600}
.pdf-row-val{color:var(--teks);font-weight:500}
.pdf-status-stamp{
  margin-top:16px;border-top:1px solid var(--border);padding-top:16px;
  display:flex;align-items:center;justify-content:space-between;
}
.pdf-stamp{
  padding:6px 14px;border-radius:8px;
  border:2px solid #2d8a5e;color:#2d8a5e;
  font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;
  transform:rotate(-3deg);opacity:.8;
}
.pdf-ttd{font-size:9px;color:var(--teks-mute);text-align:right}

/* ─── FITUR SUMMARY ──────────────────────── */
.summary-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:40px}
.summary-card{
  background:var(--bg);border:1px solid var(--border);
  border-radius:var(--radius-lg);padding:24px;
  display:flex;flex-direction:column;gap:12px;
  transition:all .22s;opacity:0;transform:translateY(18px);
}
.summary-card.visible{animation:cardIn .5s ease forwards}
.summary-card:hover{background:var(--surface);border-color:var(--primer);box-shadow:var(--shadow);transform:translateY(-3px)}
.sum-icon{width:42px;height:42px;border-radius:11px;background:rgba(90,120,99,.1);display:flex;align-items:center;justify-content:center}
.sum-icon svg{width:20px;height:20px;stroke:var(--aksen);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.sum-title{font-size:13.5px;font-weight:700;color:var(--teks)}
.sum-desc{font-size:12px;color:var(--teks-mid);line-height:1.65}
.sum-tag{align-self:flex-start;padding:2px 9px;border-radius:5px;font-size:9.5px;font-weight:700;letter-spacing:.5px;text-transform:uppercase;background:rgba(90,120,99,.08);color:var(--aksen)}

/* ─── CTA STRIP ──────────────────────────── */
.cta-strip{
  background:linear-gradient(150deg,var(--aksen-tua) 0%,var(--aksen) 100%);
  padding:72px 28px;text-align:center;
  position:relative;overflow:hidden;
}
.cta-strip::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px);background-size:48px 48px}
.cta-inner{position:relative;z-index:1}
.cta-eyebrow{display:inline-block;padding:4px 14px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14);border-radius:20px;font-size:9.5px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.55);margin-bottom:16px}
.cta-title{font-family:'Arvo',Georgia,serif;font-size:clamp(24px,4vw,42px);font-weight:700;color:#fff;margin-bottom:12px}
.cta-desc{font-size:15px;color:rgba(255,255,255,.5);max-width:440px;margin:0 auto 36px;line-height:1.8}
.cta-btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
.btn-white{display:inline-flex;align-items:center;gap:9px;padding:14px 30px;background:#fff;color:var(--aksen-tua);border-radius:var(--radius);font-size:14px;font-weight:700;text-decoration:none;transition:all .2s;box-shadow:0 4px 20px rgba(0,0,0,.15)}
.btn-white:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(0,0,0,.2)}
.btn-white svg{width:15px;height:15px;stroke:var(--aksen-tua);fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}
.btn-outline{display:inline-flex;align-items:center;gap:9px;padding:14px 28px;background:rgba(255,255,255,.1);border:1.5px solid rgba(255,255,255,.25);color:#fff;border-radius:var(--radius);font-size:14px;font-weight:600;text-decoration:none;transition:all .2s}
.btn-outline:hover{background:rgba(255,255,255,.18)}
.btn-outline svg{width:15px;height:15px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}

/* ─── FOOTER ─────────────────────────────── */
footer{background:var(--aksen-tua);border-top:1px solid rgba(255,255,255,.06);padding:56px 48px 28px}
.footer-top{display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:48px;margin-bottom:44px}
.f-brand .f-logo{display:flex;align-items:center;gap:12px;margin-bottom:14px}
.f-logo-icon{width:40px;height:40px;border-radius:11px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center}
.f-logo-icon img{width:26px;height:26px;object-fit:contain}
.f-logo-name{font-family:'Coustard',Georgia,serif;font-size:18px;font-weight:700;color:#fff}
.f-logo-sub{font-size:9px;color:rgba(255,255,255,.35);letter-spacing:2px;text-transform:uppercase}
.f-brand-desc{font-size:13px;color:rgba(255,255,255,.4);line-height:1.8;max-width:260px}
.f-brand-addr{margin-top:14px;font-size:12px;color:rgba(255,255,255,.28);line-height:1.7}
.f-col-title{font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.45);margin-bottom:14px}
.f-links{list-style:none;display:flex;flex-direction:column;gap:9px}
.f-links a{font-size:13px;color:rgba(255,255,255,.5);text-decoration:none;transition:color .18s}
.f-links a:hover{color:#fff}
.f-kontak-item{display:flex;align-items:flex-start;gap:9px;margin-bottom:10px}
.f-kontak-item svg{width:14px;height:14px;stroke:rgba(255,255,255,.3);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0;margin-top:2px}
.f-kontak-item span{font-size:12px;color:rgba(255,255,255,.4);line-height:1.6}
.f-divider{height:1px;background:rgba(255,255,255,.06);margin-bottom:24px}
.footer-bottom{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px}
.f-copy{font-size:12px;color:rgba(255,255,255,.28)}
.f-copy span{color:rgba(255,255,255,.55)}
.f-dev{font-size:11px;color:rgba(255,255,255,.2)}

/* ─── RESPONSIVE ─────────────────────────── */
@media(max-width:900px){
  .feat-hero-card{grid-template-columns:1fr}
  .feat-hero-visual{min-height:200px}
  .feat-split{grid-template-columns:1fr;gap:36px}
  .feat-split.reverse{direction:ltr}
  .role-grid{grid-template-columns:1fr}
  .pwa-grid{grid-template-columns:1fr 1fr}
  .export-options{grid-template-columns:1fr}
  .summary-grid{grid-template-columns:1fr 1fr}
  .footer-top{grid-template-columns:1fr 1fr;gap:28px}
  .tab-nav{padding:0 20px}
}
@media(max-width:640px){
  .navbar{padding:0 20px}
  .nav-links,.btn-nav-login{display:none}
  .hamburger{display:flex}
  .pwa-grid{grid-template-columns:1fr}
  .summary-grid{grid-template-columns:1fr}
  .footer-top{grid-template-columns:1fr}
  .cta-btns{flex-direction:column;align-items:center}
  .footer-bottom{flex-direction:column;text-align:center}
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
  <a href="{{ route('beranda') }}" class="nav-brand">
    <div class="nav-logo"><img src="{{ asset('logo.ico') }}" alt="DISKA"></div>
    <div>
      <div class="nav-brand-name">DISKA</div>
      <div class="nav-brand-sub">SMKN 11 Bandung</div>
    </div>
  </a>
  <ul class="nav-links">
    <li><a href="{{ route('beranda') }}">Beranda</a></li>
    <li><a href="{{ route('fitur') }}" class="active">Fitur</a></li>
    <li><a href="{{ route('panduan') }}">Panduan</a></li>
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

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="ring r1"></div>
  <div class="ring r2"></div>
  <div class="page-eyebrow"><div class="eyebrow-dot"></div> Fitur Lengkap</div>
  <h1 class="page-title">Semua yang Kamu<br>Butuhkan di <em>DISKA</em></h1>
  <p class="page-desc">Dari import data massal hingga PDF surat resmi — setiap fitur dirancang untuk menyederhanakan alur dispensasi akademik dari ujung ke ujung.</p>
</section>

<!-- TAB NAV -->
<div class="tab-nav" id="tabNav">
  <button class="tab-btn active" onclick="scrollTo('import')">
    <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
    Import Data
  </button>
  <button class="tab-btn" onclick="scrollTo('admin')">
    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    Sistem Admin
  </button>
  <button class="tab-btn" onclick="scrollTo('role')">
    <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
    Role & Akses
  </button>
  <button class="tab-btn" onclick="scrollTo('pwa')">
    <svg viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
    PWA Mobile
  </button>
  <button class="tab-btn" onclick="scrollTo('export')">
    <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
    Export Data
  </button>
  <button class="tab-btn" onclick="scrollTo('pdf')">
    <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
    PDF Resmi
  </button>
</div>

<!-- ══════════════════════════════════════════
     SECTION 1 — IMPORT DATA USER
══════════════════════════════════════════ -->
<section id="import" class="feat-section">
  <div class="wrap">
    <div class="reveal">
      <span class="sec-eyebrow">Import Data User</span>
      <h2 class="sec-title">Upload Ribuan Akun<br>Sekaligus</h2>
      <p class="sec-desc">Admin tidak perlu input data siswa dan guru satu per satu. Cukup siapkan file Excel atau CSV, upload, dan semua akun langsung terbuat otomatis.</p>
    </div>

    <div class="feat-hero-card reveal d2">
      <div class="feat-hero-visual">
        <div class="feat-visual-icon">
          <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
        </div>
        <div class="feat-visual-title">Import<br><em>Massal</em><br>Satu Klik</div>
        <div class="feat-visual-badge">Excel · CSV · Validasi Otomatis</div>
      </div>
      <div class="feat-hero-content">
        <div>
          <span class="sec-eyebrow">Cara Kerja</span>
          <div class="step-flow" style="margin-top:12px">
            <div class="step-row">
              <div class="step-dot">01</div>
              <div>
                <div class="step-row-title">Download Template</div>
                <div class="step-row-desc">Unduh template Excel resmi DISKA berisi kolom NISN, nama, kelas, email, dan role.</div>
              </div>
            </div>
            <div class="step-row">
              <div class="step-dot">02</div>
              <div>
                <div class="step-row-title">Isi Data & Upload</div>
                <div class="step-row-desc">Isi file dengan data siswa/guru dari dapodik atau administrasi sekolah, lalu upload ke sistem.</div>
              </div>
            </div>
            <div class="step-row">
              <div class="step-dot">03</div>
              <div>
                <div class="step-row-title">Validasi & Preview</div>
                <div class="step-row-desc">Sistem otomatis mendeteksi baris bermasalah (duplikat, format salah) sebelum data disimpan.</div>
              </div>
            </div>
            <div class="step-row">
              <div class="step-dot">04</div>
              <div>
                <div class="step-row-title">Akun Langsung Aktif</div>
                <div class="step-row-desc">Seluruh akun dibuat sekaligus. Siswa bisa langsung login dengan NISN sebagai password default.</div>
              </div>
            </div>
          </div>
        </div>
        <div class="feat-tags">
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Format .xlsx & .csv</span>
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Validasi duplikat</span>
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Preview sebelum simpan</span>
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Log hasil import</span>
        </div>
      </div>
    </div>

    <!-- mock table preview -->
    <div style="margin-top:28px;background:var(--bg);border-radius:var(--radius-lg);border:1px solid var(--border);overflow:hidden" class="reveal d3">
      <div style="padding:16px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
        <div style="font-size:13px;font-weight:700;color:var(--teks)">Preview Import — <span style="color:var(--teks-mute);font-weight:500">siswa_kelas_xi.xlsx</span></div>
        <div style="display:flex;gap:8px">
          <span style="padding:3px 10px;border-radius:5px;font-size:10px;font-weight:700;background:rgba(76,175,125,.12);color:#2d8a5e">✓ 142 valid</span>
          <span style="padding:3px 10px;border-radius:5px;font-size:10px;font-weight:700;background:rgba(229,83,75,.12);color:#c0392b">✗ 3 error</span>
        </div>
      </div>
      <div style="padding:16px 22px;overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;font-size:12px">
          <thead>
            <tr style="text-align:left">
              <th style="padding:6px 12px;color:var(--teks-mute);font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:1px;white-space:nowrap">#</th>
              <th style="padding:6px 12px;color:var(--teks-mute);font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:1px;white-space:nowrap">NISN</th>
              <th style="padding:6px 12px;color:var(--teks-mute);font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:1px;white-space:nowrap">Nama Lengkap</th>
              <th style="padding:6px 12px;color:var(--teks-mute);font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:1px;white-space:nowrap">Kelas</th>
              <th style="padding:6px 12px;color:var(--teks-mute);font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:1px;white-space:nowrap">Role</th>
              <th style="padding:6px 12px;color:var(--teks-mute);font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:1px;white-space:nowrap">Status</th>
            </tr>
          </thead>
          <tbody>
            <tr style="background:var(--surface);border-radius:8px">
              <td style="padding:9px 12px;color:var(--teks-mute)">1</td>
              <td style="padding:9px 12px;font-weight:600;color:var(--teks)">0072841923</td>
              <td style="padding:9px 12px;color:var(--teks)">Andi Permana</td>
              <td style="padding:9px 12px;color:var(--teks-mid)">XI RPL 1</td>
              <td style="padding:9px 12px"><span class="mock-badge badge-blue">Siswa</span></td>
              <td style="padding:9px 12px"><span class="mock-badge badge-green">✓ Valid</span></td>
            </tr>
            <tr>
              <td style="padding:9px 12px;color:var(--teks-mute)">2</td>
              <td style="padding:9px 12px;font-weight:600;color:var(--teks)">0081234567</td>
              <td style="padding:9px 12px;color:var(--teks)">Budi Santoso</td>
              <td style="padding:9px 12px;color:var(--teks-mid)">XI RPL 2</td>
              <td style="padding:9px 12px"><span class="mock-badge badge-blue">Siswa</span></td>
              <td style="padding:9px 12px"><span class="mock-badge badge-green">✓ Valid</span></td>
            </tr>
            <tr style="background:rgba(229,83,75,.04);border-left:3px solid #e5534b">
              <td style="padding:9px 12px;color:var(--teks-mute)">3</td>
              <td style="padding:9px 12px;font-weight:600;color:#c0392b">0072841923</td>
              <td style="padding:9px 12px;color:var(--teks)">Ahmad Rizky</td>
              <td style="padding:9px 12px;color:var(--teks-mid)">XI TKJ 1</td>
              <td style="padding:9px 12px"><span class="mock-badge badge-blue">Siswa</span></td>
              <td style="padding:9px 12px"><span class="mock-badge badge-red">✗ NISN duplikat</span></td>
            </tr>
            <tr style="background:var(--surface)">
              <td style="padding:9px 12px;color:var(--teks-mute)">4</td>
              <td style="padding:9px 12px;font-weight:600;color:var(--teks)">0093847261</td>
              <td style="padding:9px 12px;color:var(--teks)">Dewi Rahayu</td>
              <td style="padding:9px 12px;color:var(--teks-mid)">X RPL 3</td>
              <td style="padding:9px 12px"><span class="mock-badge badge-blue">Siswa</span></td>
              <td style="padding:9px 12px"><span class="mock-badge badge-green">✓ Valid</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ══════════════════════════════════════════
     SECTION 2 — SISTEM ADMIN (MAIN & SUB)
══════════════════════════════════════════ -->
<section id="admin" class="feat-section">
  <div class="wrap">
    <div class="reveal" style="text-align:center;max-width:560px;margin:0 auto">
      <span class="sec-eyebrow">Sistem Admin</span>
      <h2 class="sec-title">Main Admin &<br>Sub Admin</h2>
      <p class="sec-desc" style="margin:0 auto">Hierarki admin dua tingkat memastikan kontrol terpusat di tangan kepala sekolah atau TU, sementara operasional bisa didelegasikan ke staf.</p>
    </div>

    <div class="feat-split" style="margin-top:48px">
      <div class="reveal">
        <span class="sec-eyebrow">Perbedaan Hak Akses</span>
        <h3 style="font-family:'Arvo',Georgia,serif;font-size:22px;font-weight:700;color:var(--aksen-tua);margin-bottom:12px">Kontrol Penuh vs Terbatas</h3>
        <p class="sec-desc" style="margin-bottom:24px">Main Admin punya akses penuh ke seluruh sistem — termasuk manajemen sub admin. Sub Admin menjalankan tugas operasional harian tanpa bisa mengubah konfigurasi sistem.</p>
        <div class="feat-tags">
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Delegasi tugas</span>
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Audit log aktivitas</span>
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Pembatasan akses menu</span>
        </div>
      </div>
      <div class="feat-visual-box reveal d2">
        <div class="feat-visual-header">
          <div class="icon"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
          <div><h3>Manajemen Admin</h3><p>Daftar pengguna admin sistem</p></div>
        </div>
        <div class="feat-visual-body">
          <div class="mock-row">
            <div class="mock-dot dot-yellow"></div>
            <div class="mock-label">Pak Hendra — TU</div>
            <span class="mock-badge badge-yellow">Main Admin</span>
            <svg class="mock-chevron" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
          </div>
          <div class="mock-row">
            <div class="mock-dot dot-green"></div>
            <div class="mock-label">Bu Siti — Staf TU</div>
            <span class="mock-badge badge-green">Sub Admin</span>
            <svg class="mock-chevron" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
          </div>
          <div class="mock-row">
            <div class="mock-dot dot-green"></div>
            <div class="mock-label">Pak Roni — Staf TU</div>
            <span class="mock-badge badge-green">Sub Admin</span>
            <svg class="mock-chevron" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
          </div>
          <div style="margin-top:12px;padding:10px 12px;border-radius:9px;background:rgba(240,180,41,.06);border:1px solid rgba(240,180,41,.2)">
            <div style="font-size:10.5px;font-weight:700;color:#9a6f00;margin-bottom:2px">Main Admin saja yang bisa:</div>
            <div style="font-size:11.5px;color:var(--teks-mid)">Tambah/hapus sub admin · Reset password · Lihat log audit · Konfigurasi sistem</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ══════════════════════════════════════════
     SECTION 3 — ROLE & AKSES
══════════════════════════════════════════ -->
<section id="role" class="feat-section">
  <div class="wrap">
    <div class="reveal" style="text-align:center;max-width:560px;margin:0 auto">
      <span class="sec-eyebrow">Role & Hak Akses</span>
      <h2 class="sec-title">Setiap Pengguna<br>Punya Perannya</h2>
      <p class="sec-desc" style="margin:0 auto">DISKA memiliki 5 role berbeda, masing-masing dengan hak akses yang presisi sesuai tanggung jawabnya dalam alur dispensasi.</p>
    </div>

    <div class="role-grid">
      <!-- Main Admin -->
      <div class="role-card role-card-main">
        <div class="role-header">
          <div class="role-icon"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
          <div>
            <div class="role-title">Main Admin</div>
            <div class="role-subtitle">Kepala / TU Senior</div>
          </div>
        </div>
        <div class="role-body">
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Akses penuh seluruh modul sistem</div>
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Buat, edit, nonaktifkan sub admin</div>
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Import & export data massal</div>
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Lihat audit log seluruh aktivitas</div>
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Konfigurasi kelas dan template surat</div>
        </div>
      </div>

      <!-- Sub Admin -->
      <div class="role-card role-card-sub">
        <div class="role-header">
          <div class="role-icon"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
          <div>
            <div class="role-title">Sub Admin</div>
            <div class="role-subtitle">Staf TU</div>
          </div>
        </div>
        <div class="role-body">
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Kelola data siswa dan guru</div>
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Import data via Excel/CSV</div>
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Pantau status semua pengajuan</div>
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Export laporan izin ke Excel</div>
          <div style="padding:8px 10px;border-radius:8px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);font-size:11px;color:rgba(255,255,255,.35);margin-top:4px">Tidak bisa: hapus admin · ubah konfigurasi sistem</div>
        </div>
      </div>

      <!-- Wali Kelas -->
      <div class="role-card role-card-wali">
        <div class="role-header">
          <div class="role-icon"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <div>
            <div class="role-title">Wali Kelas</div>
            <div class="role-subtitle">Guru</div>
          </div>
        </div>
        <div class="role-body">
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Terima notifikasi pengajuan siswa kelasnya</div>
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Review, setujui, atau tolak pengajuan</div>
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Tambahkan catatan/alasan penolakan</div>
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Lihat histori izin siswa di kelasnya</div>
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Hanya akses siswa kelas yang diampu</div>
        </div>
      </div>

      <!-- Kesiswaan -->
      <div class="role-card role-card-kesiswaan">
        <div class="role-header">
          <div class="role-icon"><svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div>
          <div>
            <div class="role-title">Kesiswaan</div>
            <div class="role-subtitle">Staf Kesiswaan</div>
          </div>
        </div>
        <div class="role-body">
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Proses pengajuan yang sudah disetujui wali</div>
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Persetujuan final dan penerbitan surat</div>
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Lihat seluruh pengajuan lintas kelas</div>
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Generate & download PDF surat resmi</div>
          <div class="role-perm"><div class="role-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>Export rekap data izin bulanan</div>
        </div>
      </div>
    </div>

    <!-- Siswa row -->
    <div style="margin-top:16px;background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-lg);padding:24px 28px;display:flex;align-items:center;gap:20px" class="reveal">
      <div style="width:48px;height:48px;border-radius:13px;background:rgba(90,120,99,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0">
        <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="var(--aksen)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </div>
      <div style="flex:1">
        <div style="font-family:'Arvo',Georgia,serif;font-size:16px;font-weight:700;color:var(--aksen-tua);margin-bottom:4px">Siswa — Pengguna Akhir</div>
        <div style="font-size:12.5px;color:var(--teks-mid);line-height:1.65">Ajukan izin sakit / dispensasi / pulang · Upload surat lampiran · Pantau status real-time · Download PDF setelah disetujui · Hanya akses data milik sendiri · Login via aplikasi PWA</div>
      </div>
      <span style="padding:4px 12px;border-radius:6px;font-size:10px;font-weight:700;letter-spacing:.5px;text-transform:uppercase;background:rgba(90,120,99,.08);color:var(--aksen);flex-shrink:0">Via PWA</span>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ══════════════════════════════════════════
     SECTION 4 — PWA MOBILE
══════════════════════════════════════════ -->
<section id="pwa" class="feat-section">
  <div class="wrap">
    <div class="feat-split">
      <div class="reveal">
        <span class="sec-eyebrow">PWA — Progressive Web App</span>
        <h2 class="sec-title">Aplikasi Native<br>Tanpa App Store</h2>
        <p class="sec-desc" style="margin-bottom:28px">Siswa cukup buka browser, install sekali, dan DISKA sudah ada di layar utama HP. Tampil dan terasa seperti aplikasi asli — tanpa harus masuk Google Play atau App Store.</p>
        <div class="feat-tags" style="margin-bottom:28px">
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Android Chrome</span>
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> iOS Safari</span>
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Desktop Browser</span>
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Notifikasi Push</span>
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Offline support</span>
        </div>

        <div style="background:var(--bg);border:1px solid var(--border);border-radius:var(--radius);padding:18px 20px">
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:var(--teks-mute);margin-bottom:12px">Cara Install di Android</div>
          <div class="step-flow">
            <div class="step-row">
              <div class="step-dot">1</div>
              <div><div class="step-row-desc">Buka <strong style="color:var(--teks)">diska.smkn11bdg.sch.id</strong> di Chrome</div></div>
            </div>
            <div class="step-row">
              <div class="step-dot">2</div>
              <div><div class="step-row-desc">Ketuk notifikasi <strong style="color:var(--teks)">"Tambah ke Layar Utama"</strong> yang muncul otomatis</div></div>
            </div>
            <div class="step-row">
              <div class="step-dot">3</div>
              <div><div class="step-row-desc">DISKA muncul di homescreen — siap digunakan!</div></div>
            </div>
          </div>
        </div>
      </div>

      <div class="reveal d2">
        <div class="phone-wrap">
          <div class="phone">
            <div class="phone-status">
              <span>09:41</span>
              <span>▐▐▐ ◀ ■</span>
            </div>
            <div class="phone-screen">
              <div style="text-align:center;padding:20px 0 12px">
                <div class="phone-app-icon">
                  <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </div>
                <div class="phone-app-name">DISKA</div>
              </div>
              <div style="background:rgba(255,255,255,.06);border-radius:8px;padding:10px;margin-bottom:8px">
                <div style="font-size:8.5px;font-weight:700;color:rgba(255,255,255,.8);margin-bottom:4px">Halo, Andi! 👋</div>
                <div style="font-size:7.5px;color:rgba(255,255,255,.45)">XI RPL 1 · SMKN 11 Bandung</div>
              </div>
              <div class="phone-notif">
                <div class="phone-notif-title">🔔 Status Izin Diperbarui</div>
                <div class="phone-notif-body">Izin sakit Anda telah disetujui oleh Wali Kelas. Menunggu persetujuan Kesiswaan.</div>
              </div>
              <div class="phone-notif" style="margin-top:8px">
                <div class="phone-notif-title">✅ Izin Disetujui</div>
                <div class="phone-notif-body">Surat dispensasi Anda sudah bisa diunduh sebagai PDF.</div>
              </div>
            </div>
            <div class="phone-home-bar"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="pwa-grid" style="margin-top:48px">
      <div class="pwa-card">
        <div class="pwa-icon"><svg viewBox="0 0 24 24"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg></div>
        <div class="pwa-title">Notifikasi Push</div>
        <div class="pwa-desc">Siswa dan guru terima notifikasi real-time saat ada perubahan status — bahkan saat browser tertutup.</div>
        <div class="pwa-platform"><span class="pwa-plat-tag pt-android">Android</span><span class="pwa-plat-tag pt-ios">iOS</span></div>
      </div>
      <div class="pwa-card">
        <div class="pwa-icon"><svg viewBox="0 0 24 24"><path d="M1 6v16l7-4 8 4 7-4V2l-7 4-8-4-7 4z"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg></div>
        <div class="pwa-title">Offline Support</div>
        <div class="pwa-desc">Halaman yang sudah dikunjungi tetap bisa dibuka meski tanpa koneksi internet berkat Service Worker.</div>
        <div class="pwa-platform"><span class="pwa-plat-tag pt-android">Android</span><span class="pwa-plat-tag pt-ios">iOS</span><span class="pwa-plat-tag pt-desktop">Desktop</span></div>
      </div>
      <div class="pwa-card">
        <div class="pwa-icon"><svg viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg></div>
        <div class="pwa-title">Tampilan Native</div>
        <div class="pwa-desc">Fullscreen tanpa address bar browser, splash screen, icon di homescreen — persis seperti aplikasi asli.</div>
        <div class="pwa-platform"><span class="pwa-plat-tag pt-android">Android</span><span class="pwa-plat-tag pt-ios">iOS</span></div>
      </div>
      <div class="pwa-card">
        <div class="pwa-icon"><svg viewBox="0 0 24 24"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></div>
        <div class="pwa-title">Ringan & Cepat</div>
        <div class="pwa-desc">Ukuran install sangat kecil. Tidak membebani storage HP dibanding aplikasi native biasa.</div>
        <div class="pwa-platform"><span class="pwa-plat-tag pt-android">Android</span><span class="pwa-plat-tag pt-ios">iOS</span><span class="pwa-plat-tag pt-desktop">Desktop</span></div>
      </div>
      <div class="pwa-card">
        <div class="pwa-icon"><svg viewBox="0 0 24 24"><path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242"/><path d="M12 12v9"/><path d="m8 17 4 4 4-4"/></svg></div>
        <div class="pwa-title">Update Otomatis</div>
        <div class="pwa-desc">Tidak perlu update manual. Setiap ada pembaruan dari server, aplikasi langsung memuat versi terbaru.</div>
        <div class="pwa-platform"><span class="pwa-plat-tag pt-android">Android</span><span class="pwa-plat-tag pt-ios">iOS</span><span class="pwa-plat-tag pt-desktop">Desktop</span></div>
      </div>
      <div class="pwa-card">
        <div class="pwa-icon"><svg viewBox="0 0 24 24"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg></div>
        <div class="pwa-title">Upload Kamera</div>
        <div class="pwa-desc">Akses kamera HP langsung dari PWA untuk foto dan upload surat dokter atau lampiran pengajuan.</div>
        <div class="pwa-platform"><span class="pwa-plat-tag pt-android">Android</span><span class="pwa-plat-tag pt-ios">iOS</span></div>
      </div>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ══════════════════════════════════════════
     SECTION 5 — EXPORT DATA IZIN
══════════════════════════════════════════ -->
<section id="export" class="feat-section">
  <div class="wrap">
    <div class="feat-split reverse">
      <div class="feat-visual-box reveal">
        <div class="feat-visual-header">
          <div class="icon"><svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg></div>
          <div><h3>Export Data Izin</h3><p>Laporan siap analisis</p></div>
        </div>
        <div class="feat-visual-body">
          <div style="margin-bottom:12px">
            <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--teks-mute);margin-bottom:8px">Filter Sebelum Export</div>
            <div style="display:flex;gap:6px;flex-wrap:wrap">
              <span style="padding:4px 10px;background:var(--aksen);color:#fff;border-radius:6px;font-size:10.5px;font-weight:600">Semua Kelas</span>
              <span style="padding:4px 10px;background:var(--bg);border:1px solid var(--border);color:var(--teks-mid);border-radius:6px;font-size:10.5px;font-weight:500">Mei 2026</span>
              <span style="padding:4px 10px;background:var(--bg);border:1px solid var(--border);color:var(--teks-mid);border-radius:6px;font-size:10.5px;font-weight:500">Semua Jenis</span>
            </div>
          </div>
          <div class="mock-row">
            <div class="mock-dot dot-green"></div>
            <div class="mock-label">Data_Izin_Mei_2026.xlsx</div>
            <span class="mock-badge badge-green">Excel</span>
          </div>
          <div class="mock-row">
            <div class="mock-dot dot-blue"></div>
            <div class="mock-label">Data_Izin_Mei_2026.csv</div>
            <span class="mock-badge badge-blue">CSV</span>
          </div>
          <div style="margin-top:12px;padding:10px 12px;border-radius:9px;background:rgba(90,120,99,.06);border:1px solid var(--border)">
            <div style="font-size:10.5px;font-weight:600;color:var(--teks-mute)">Kolom tersedia dalam export:</div>
            <div style="font-size:11px;color:var(--teks-mid);margin-top:4px;line-height:1.6">Nama · NISN · Kelas · Jenis Izin · Tanggal · Durasi · Status · Disetujui Oleh · Lampiran</div>
          </div>
        </div>
      </div>

      <div class="reveal d2">
        <span class="sec-eyebrow">Export Data Izin</span>
        <h2 class="sec-title">Rekap Izin Siap<br>Analisis & Laporan</h2>
        <p class="sec-desc" style="margin-bottom:28px">Kesiswaan dan admin bisa export seluruh data pengajuan izin ke format Excel atau CSV kapan saja. Cocok untuk rekap bulanan, laporan ke kepala sekolah, atau analisis kehadiran siswa.</p>

        <div class="export-options">
          <div class="export-opt export-xlsx">
            <div class="export-opt-icon"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
            <div class="export-opt-name">Excel (.xlsx)</div>
            <div class="export-opt-desc">Dengan format tabel, warna status, dan filter otomatis</div>
          </div>
          <div class="export-opt export-csv">
            <div class="export-opt-icon"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/><line x1="8" y1="9" x2="10" y2="9"/></svg></div>
            <div class="export-opt-name">CSV</div>
            <div class="export-opt-desc">Format universal untuk diolah di sistem lain</div>
          </div>
          <div class="export-opt export-print">
            <div class="export-opt-icon"><svg viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg></div>
            <div class="export-opt-name">Cetak</div>
            <div class="export-opt-desc">Print tabel rekap langsung dari browser</div>
          </div>
        </div>

        <div class="feat-tags" style="margin-top:20px">
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Filter per kelas</span>
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Filter per periode</span>
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Filter per jenis izin</span>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ══════════════════════════════════════════
     SECTION 6 — PDF SURAT RESMI
══════════════════════════════════════════ -->
<section id="pdf" class="feat-section">
  <div class="wrap">
    <div style="text-align:center;max-width:560px;margin:0 auto" class="reveal">
      <span class="sec-eyebrow">PDF Surat Resmi</span>
      <h2 class="sec-title">Surat Dispensasi<br>Berkop Sekolah Otomatis</h2>
      <p class="sec-desc" style="margin:0 auto">Setelah pengajuan disetujui oleh kesiswaan, sistem otomatis membuat surat dispensasi resmi dalam format PDF berlogo dan berkop SMKN 11 Bandung — siap unduh dan cetak.</p>
    </div>

    <div class="feat-split" style="margin-top:48px;align-items:start">
      <div class="pdf-preview reveal">
        <div class="pdf-toolbar">
          <div class="pdf-dot d-red"></div>
          <div class="pdf-dot d-yellow"></div>
          <div class="pdf-dot d-green"></div>
          <div class="pdf-name">Surat_Dispensasi_AndiPermana_20260521.pdf</div>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--teks-mute)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        </div>
        <div class="pdf-body">
          <div class="pdf-page">
            <div class="pdf-kop">
              <div class="pdf-kop-logo"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div>
              <div>
                <div class="pdf-kop-school">PEMERINTAH PROVINSI JAWA BARAT<br>DINAS PENDIDIKAN<br>SMK NEGERI 11 BANDUNG</div>
                <div class="pdf-kop-sub">Jl. Budhi Cilember No.7, Kota Bandung · Telp. (022) 6629683</div>
              </div>
            </div>
            <div class="pdf-judul">Surat Keterangan Dispensasi</div>
            <div class="pdf-row"><span class="pdf-row-key">Nomor Surat</span><span class="pdf-row-val">421.3/DISP/053/V/2026</span></div>
            <div class="pdf-row"><span class="pdf-row-key">Nama Siswa</span><span class="pdf-row-val">Andi Permana</span></div>
            <div class="pdf-row"><span class="pdf-row-key">NISN</span><span class="pdf-row-val">0072841923</span></div>
            <div class="pdf-row"><span class="pdf-row-key">Kelas</span><span class="pdf-row-val">XI RPL 1</span></div>
            <div class="pdf-row"><span class="pdf-row-key">Jenis Izin</span><span class="pdf-row-val">Sakit</span></div>
            <div class="pdf-row"><span class="pdf-row-key">Tanggal</span><span class="pdf-row-val">21 Mei 2026 (1 hari)</span></div>
            <div class="pdf-row"><span class="pdf-row-key">Keterangan</span><span class="pdf-row-val">Demam, disertai surat dokter</span></div>
            <div class="pdf-status-stamp">
              <div class="pdf-stamp">✓ DISETUJUI</div>
              <div class="pdf-ttd">Bandung, 21 Mei 2026<br><strong style="color:var(--teks)">Bagian Kesiswaan</strong><br>SMKN 11 Bandung</div>
            </div>
          </div>
        </div>
      </div>

      <div class="reveal d2">
        <span class="sec-eyebrow">Isi Surat PDF</span>
        <h3 style="font-family:'Arvo',Georgia,serif;font-size:22px;font-weight:700;color:var(--aksen-tua);margin-bottom:12px">Dihasilkan Otomatis<br>oleh Sistem</h3>
        <p class="sec-desc" style="margin-bottom:28px">Tidak perlu ketik ulang — semua data dari formulir pengajuan otomatis terisi ke dalam template surat resmi sekolah.</p>

        <div class="step-flow" style="margin-bottom:28px">
          <div class="step-row">
            <div class="step-dot">✓</div>
            <div>
              <div class="step-row-title">Kop surat resmi berlogo SMKN 11</div>
              <div class="step-row-desc">Lengkap dengan alamat, telepon, dan nomor surat otomatis berurutan.</div>
            </div>
          </div>
          <div class="step-row">
            <div class="step-dot">✓</div>
            <div>
              <div class="step-row-title">Data siswa & detail izin</div>
              <div class="step-row-desc">Nama, NISN, kelas, jenis izin, tanggal, durasi, dan keterangan lengkap.</div>
            </div>
          </div>
          <div class="step-row">
            <div class="step-dot">✓</div>
            <div>
              <div class="step-row-title">Tanda tangan & stempel digital</div>
              <div class="step-row-desc">Stempel "Disetujui" beserta nama pejabat dan tanggal pengesahan.</div>
            </div>
          </div>
          <div class="step-row">
            <div class="step-dot">✓</div>
            <div>
              <div class="step-row-title">Nomor surat berurutan</div>
              <div class="step-row-desc">Format nomor surat otomatis mengikuti standar administrasi sekolah.</div>
            </div>
          </div>
        </div>

        <div class="feat-tags">
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Unduh siswa</span>
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Unduh kesiswaan</span>
          <span class="feat-tag"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> Siap cetak</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ CTA STRIP ═══════════════════ -->
<div class="cta-strip">
  <div class="cta-inner reveal">
    <div class="cta-eyebrow">Mulai Sekarang</div>
    <h2 class="cta-title">Siap Gunakan DISKA?</h2>
    <p class="cta-desc">Admin langsung bisa masuk dan mulai setup. Siswa cukup install aplikasi di HP.</p>
    <div class="cta-btns">
      <a href="{{ route('login') }}" class="btn-white">
        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        Login Admin
      </a>
      <a href="{{ route('panduan') }}" class="btn-outline">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        Lihat Panduan
      </a>
    </div>
  </div>
</div>

<!-- ═══════════════════ FOOTER ═══════════════════ -->
<footer>
  <div class="footer-top">
    <div class="f-brand">
      <div class="f-logo">
        <div class="f-logo-icon"><img src="{{ asset('logo.ico') }}" alt="DISKA"></div>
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
      </ul>
    </div>
    <div>
      <div class="f-col-title">Kontak</div>
      <div class="f-kontak-item"><svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg><span>info@smkn11bandung.sch.id</span></div>
      <div class="f-kontak-item"><svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.64 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.6a16 16 0 0 0 6 6l.97-.97a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg><span>(022) 6629683</span></div>
      <div class="f-kontak-item"><svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg><span>Jl. Budhi Cilember No.7, Bandung</span></div>
    </div>
  </div>
  <div class="f-divider"></div>
  <div class="footer-bottom">
    <div class="f-copy">© {{ date('Y') }} <span>DISKA</span> · SMK Negeri 11 Bandung</div>
    <div class="f-dev">Dikembangkan oleh siswa RPL SMKN 11 Bandung 2026</div>
  </div>
</footer>

<script>
/* Navbar scroll */
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 20);
}, { passive: true });

/* Hamburger */
function toggleMenu() {
  document.getElementById('hamburger').classList.toggle('open');
  document.getElementById('mobileMenu').classList.toggle('open');
}

/* Tab scroll */
function scrollTo(id) {
  document.getElementById(id).scrollIntoView({ behavior: 'smooth', block: 'start' });
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  event.currentTarget.classList.add('active');
}

/* Active tab on scroll */
const sections = ['import','admin','role','pwa','export','pdf'];
const tabBtns = document.querySelectorAll('.tab-btn');
window.addEventListener('scroll', () => {
  let current = '';
  sections.forEach(id => {
    const el = document.getElementById(id);
    if (el && window.scrollY >= el.offsetTop - 140) current = id;
  });
  tabBtns.forEach((btn, i) => {
    btn.classList.toggle('active', sections[i] === current);
  });
}, { passive: true });

/* Reveal */
const revObs = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); revObs.unobserve(e.target); } });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
document.querySelectorAll('.reveal').forEach(el => revObs.observe(el));

const cardObs = new IntersectionObserver(entries => {
  entries.forEach((e, i) => {
    if (e.isIntersecting) { setTimeout(() => e.target.classList.add('visible'), i * 100); cardObs.unobserve(e.target); }
  });
}, { threshold: 0.1 });
document.querySelectorAll('.role-card, .pwa-card, .summary-card').forEach(el => cardObs.observe(el));

if ('serviceWorker' in navigator) navigator.serviceWorker.register('/service-worker.js').catch(() => {});
</script>
</body>
</html>