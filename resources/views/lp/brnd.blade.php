<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#3B5244">
<title>DISKA — Beranda</title>
<link rel="manifest" href="/manifest.json">
<link rel="icon" type="image/x-icon" href="{{ asset('logo.ico') }}">
<link rel="apple-touch-icon" href="/icons/icon-192x192.png">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="DISKA">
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
  height:66px;
  background:transparent;
  border-bottom:1px solid transparent;
  display:flex;align-items:center;
  padding:0 48px;gap:16px;
  transition:background 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
}
.navbar.scrolled{
  background:rgba(28,44,34,0.96);
  border-bottom-color:rgba(255,255,255,0.07);
  box-shadow:0 6px 32px rgba(0,0,0,0.2);
  backdrop-filter:blur(18px);
}
.nav-brand{display:flex;align-items:center;gap:12px;text-decoration:none}
.nav-logo{
  width:38px;height:38px;border-radius:11px;
  background:rgba(255,255,255,0.12);
  display:flex;align-items:center;justify-content:center;
  border:1px solid rgba(255,255,255,0.18);
  flex-shrink:0;
}
.nav-logo img{width:24px;height:24px;object-fit:contain}
.nav-brand-name{font-family:'Coustard',Georgia,serif;font-size:16px;font-weight:700;color:#fff;letter-spacing:0.3px}
.nav-brand-sub{font-size:9px;color:rgba(255,255,255,0.45);letter-spacing:2px;text-transform:uppercase;margin-top:1px}
.nav-links{display:flex;align-items:center;gap:2px;list-style:none;margin-left:auto}
.nav-links a{
  padding:7px 15px;font-size:13px;font-weight:500;
  color:rgba(255,255,255,0.75);text-decoration:none;
  border-radius:9px;transition:all 0.18s;
}
.nav-links a:hover,.nav-links a.active{color:#fff;background:rgba(255,255,255,0.1)}
.btn-nav-login{
  display:inline-flex;align-items:center;gap:7px;
  padding:9px 20px;
  background:rgba(255,255,255,0.1);
  border:1px solid rgba(255,255,255,0.22);
  color:#fff;border-radius:10px;
  font-size:13px;font-weight:600;
  text-decoration:none;flex-shrink:0;
  transition:all 0.2s;margin-left:12px;
}
.btn-nav-login:hover{background:rgba(255,255,255,0.2)}
.btn-nav-login svg{width:13px;height:13px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}

/* hamburger */
.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;background:none;border:none;margin-left:auto;padding:4px}
.hamburger span{width:22px;height:2px;background:rgba(255,255,255,0.8);border-radius:2px;transition:all 0.25s;display:block}
.hamburger.open span:nth-child(1){transform:translateY(7px) rotate(45deg)}
.hamburger.open span:nth-child(2){opacity:0}
.hamburger.open span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
.mobile-menu{
  display:none;position:fixed;top:66px;left:0;right:0;z-index:499;
  background:rgba(28,44,34,0.97);backdrop-filter:blur(20px);
  border-bottom:1px solid rgba(255,255,255,0.08);
  padding:12px 20px 24px;flex-direction:column;gap:4px;
}
.mobile-menu.open{display:flex}
.mobile-menu a{padding:12px 16px;font-size:14px;font-weight:500;color:rgba(255,255,255,0.8);text-decoration:none;border-radius:10px;transition:all 0.17s}
.mobile-menu a:hover{background:rgba(255,255,255,0.08);color:#fff}
.mobile-menu .m-login{background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);color:#fff!important;font-weight:600;text-align:center;margin-top:8px}

/* ─── HERO ───────────────────────────────── */
.hero{
  min-height:100vh;
  background:linear-gradient(150deg,#2d4a38 0%,#3b5244 40%,#4f7060 75%,#5a7863 100%);
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  text-align:center;padding:120px 24px 100px;
  position:relative;overflow:hidden;
}
/* decorative mesh */
.hero::before{
  content:'';position:absolute;inset:0;
  background-image:
    radial-gradient(circle at 20% 30%, rgba(201,166,106,0.07) 0%, transparent 55%),
    radial-gradient(circle at 80% 70%, rgba(144,171,139,0.1) 0%, transparent 55%);
  pointer-events:none;
}
.hero-grid-lines{
  position:absolute;inset:0;pointer-events:none;
  background-image:
    linear-gradient(rgba(255,255,255,0.02) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,255,255,0.02) 1px,transparent 1px);
  background-size:60px 60px;
}
/* rings */
.ring{position:absolute;border-radius:50%;border:1px solid rgba(255,255,255,0.04);pointer-events:none}
.r1{width:700px;height:700px;top:-280px;right:-200px}
.r2{width:420px;height:420px;top:-120px;right:-60px}
.r3{width:500px;height:500px;bottom:-200px;left:-150px;border-color:rgba(255,255,255,0.03)}

.hero-eyebrow{
  display:inline-flex;align-items:center;gap:8px;
  padding:5px 16px;
  background:rgba(255,255,255,0.07);
  border:1px solid rgba(255,255,255,0.14);
  border-radius:20px;
  font-size:10px;font-weight:600;letter-spacing:2.5px;text-transform:uppercase;
  color:rgba(255,255,255,0.65);
  margin-bottom:28px;
  position:relative;z-index:1;
  animation:fadeUp 0.7s 0.1s ease both;
}
.eyebrow-dot{width:5px;height:5px;background:var(--emas-muda);border-radius:50%;animation:blink 2s infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:0.25}}

.hero-school{
  font-size:11px;letter-spacing:3px;text-transform:uppercase;
  color:rgba(255,255,255,0.4);margin-bottom:20px;
  position:relative;z-index:1;
  animation:fadeUp 0.7s 0.2s ease both;
}
.hero-title{
  font-family:'Arvo',Georgia,serif;
  font-size:clamp(42px,6.5vw,76px);
  line-height:1.08;font-weight:700;
  color:#fff;margin-bottom:10px;
  position:relative;z-index:1;
  animation:fadeUp 0.7s 0.3s ease both;
}
.hero-title em{font-style:italic;color:var(--emas-muda)}
.hero-sub{
  font-size:12px;letter-spacing:3px;text-transform:uppercase;
  color:rgba(255,255,255,0.45);margin-bottom:24px;
  position:relative;z-index:1;
  animation:fadeUp 0.7s 0.38s ease both;
}
.hero-desc{
  font-size:15.5px;line-height:1.85;
  color:rgba(255,255,255,0.6);
  max-width:520px;margin-bottom:44px;
  position:relative;z-index:1;
  animation:fadeUp 0.7s 0.48s ease both;
}

/* CTA */
.hero-cta{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;position:relative;z-index:1;animation:fadeUp 0.7s 0.56s ease both}
.btn-primary{
  display:inline-flex;align-items:center;gap:10px;
  padding:14px 30px;
  background:#fff;color:var(--aksen-tua);
  border-radius:var(--radius);font-size:14.5px;font-weight:700;
  text-decoration:none;transition:all 0.22s;
  box-shadow:0 4px 24px rgba(0,0,0,0.15);
}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 8px 32px rgba(0,0,0,0.2)}
.btn-primary svg{width:16px;height:16px;stroke:var(--aksen-tua);fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}
.btn-ghost{
  display:inline-flex;align-items:center;gap:10px;
  padding:14px 28px;
  background:rgba(255,255,255,0.08);
  border:1.5px solid rgba(255,255,255,0.22);
  color:#fff;border-radius:var(--radius);
  font-size:14.5px;font-weight:600;
  text-decoration:none;cursor:pointer;font-family:inherit;
  transition:all 0.22s;
}
.btn-ghost:hover{background:rgba(255,255,255,0.16);transform:translateY(-2px)}
.btn-ghost svg{width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}

/* stats */
.hero-stats{
  display:flex;gap:0;margin-top:60px;
  background:rgba(255,255,255,0.06);
  border:1px solid rgba(255,255,255,0.1);
  border-radius:var(--radius);overflow:hidden;
  position:relative;z-index:1;
  animation:fadeUp 0.7s 0.7s ease both;
}
.stat{padding:20px 28px;text-align:center;flex:1;border-right:1px solid rgba(255,255,255,0.07)}
.stat:last-child{border-right:none}
.stat-num{font-family:'Arvo',Georgia,serif;font-size:26px;font-weight:700;color:var(--emas-muda);line-height:1}
.stat-lbl{font-size:9.5px;font-weight:600;color:rgba(255,255,255,0.38);letter-spacing:1.5px;text-transform:uppercase;margin-top:6px}

@keyframes fadeUp{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:translateY(0)}}

/* ─── SHARED ─────────────────────────────── */
.wrap{max-width:1000px;margin:0 auto;padding:90px 28px}
.sec-eyebrow{
  display:inline-block;
  font-family:'Coustard',Georgia,serif;
  font-size:9.5px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;
  color:var(--aksen);background:rgba(90,120,99,0.09);
  border-radius:20px;padding:4px 13px;margin-bottom:12px;
}
.sec-title{
  font-family:'Arvo',Georgia,serif;
  font-size:clamp(24px,3.2vw,40px);font-weight:700;
  color:var(--aksen-tua);line-height:1.2;margin-bottom:14px;
}
.sec-desc{font-size:14.5px;color:var(--teks-mid);line-height:1.8;max-width:520px}
.divider{height:1px;background:var(--border);margin:0 28px}

/* reveal */
.reveal{opacity:0;transform:translateY(28px);transition:opacity 0.6s ease,transform 0.6s ease}
.reveal.visible{opacity:1;transform:translateY(0)}
.d1{transition-delay:0.1s}.d2{transition-delay:0.2s}.d3{transition-delay:0.3s}.d4{transition-delay:0.4s}

/* ─── KENAPA DISKA ───────────────────────── */
#kenapa{background:var(--bg)}
.kenapa-wrap{display:grid;grid-template-columns:1fr 1.15fr;gap:72px;align-items:center}
.kenapa-kiri .sec-desc{margin-bottom:32px}
.kenapa-img{
  border-radius:var(--radius-lg);
  background:linear-gradient(135deg,var(--aksen-tua),var(--aksen));
  aspect-ratio:4/3;
  display:flex;align-items:center;justify-content:center;
  position:relative;overflow:hidden;
  box-shadow:0 20px 60px rgba(59,82,68,0.25);
}
.kenapa-img-inner{position:relative;z-index:1;text-align:center}
.kenapa-img-inner p{font-size:12px;color:rgba(255,255,255,0.45);letter-spacing:1.5px;text-transform:uppercase;margin-top:10px}
.kenapa-img::before{
  content:'';position:absolute;inset:0;
  background:radial-gradient(circle at 30% 30%,rgba(201,166,106,0.12) 0%,transparent 60%);
}
/* big icon in placeholder */
.kenapa-icon-big svg{width:72px;height:72px;stroke:rgba(255,255,255,0.3);fill:none;stroke-width:1.2;stroke-linecap:round;stroke-linejoin:round}

.reason-list{display:flex;flex-direction:column;gap:12px}
.reason-item{
  display:flex;align-items:flex-start;gap:14px;
  background:var(--surface);border:1px solid var(--border);
  border-radius:var(--radius);padding:16px;
  transition:all 0.22s;
}
.reason-item:hover{border-color:var(--primer);transform:translateX(4px);box-shadow:var(--shadow)}
.reason-num{
  width:32px;height:32px;border-radius:9px;flex-shrink:0;
  background:rgba(90,120,99,0.1);
  display:flex;align-items:center;justify-content:center;
  font-family:'Arvo',Georgia,serif;font-size:13px;font-weight:700;color:var(--aksen);
}
.reason-title{font-size:13.5px;font-weight:700;color:var(--teks);margin-bottom:3px}
.reason-desc{font-size:12px;color:var(--teks-mid);line-height:1.65}

/* ─── KEUNGGULAN ─────────────────────────── */
#keunggulan{background:var(--surface)}
.keunggulan-head{text-align:center;margin-bottom:52px}
.keunggulan-head .sec-desc{margin:0 auto}
.ung-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.ung-card{
  background:var(--bg);border:1px solid var(--border);
  border-radius:var(--radius-lg);padding:28px;
  transition:all 0.24s;
  opacity:0;transform:translateY(20px);
}
.ung-card.visible{animation:cardIn 0.5s ease forwards}
.ung-card:hover{background:var(--surface);border-color:var(--primer);box-shadow:var(--shadow);transform:translateY(-4px)}
@keyframes cardIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.ung-icon{
  width:46px;height:46px;border-radius:12px;
  background:rgba(90,120,99,0.1);
  display:flex;align-items:center;justify-content:center;margin-bottom:16px;
}
.ung-icon svg{width:22px;height:22px;stroke:var(--aksen);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.ung-title{font-size:14px;font-weight:700;color:var(--teks);margin-bottom:8px}
.ung-desc{font-size:12.5px;color:var(--teks-mid);line-height:1.7}
.ung-tag{
  display:inline-block;margin-top:14px;
  font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;
  color:var(--aksen);background:rgba(90,120,99,0.08);
  border-radius:20px;padding:3px 10px;
}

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
.angka-item{
  padding:32px 20px;text-align:center;
  border-right:1px solid rgba(255,255,255,0.08);
}
.angka-item:last-child{border-right:none}
.angka-num{font-family:'Arvo',Georgia,serif;font-size:36px;font-weight:700;color:var(--emas-muda);line-height:1}
.angka-lbl{font-size:10.5px;font-weight:600;color:rgba(255,255,255,0.4);letter-spacing:1.5px;text-transform:uppercase;margin-top:8px}

/* ─── CTA SECTION ───────────────────────── */
#cta{
  background:linear-gradient(155deg,var(--aksen) 0%,var(--aksen-tua) 100%);
  padding:80px 28px;text-align:center;
  position:relative;overflow:hidden;
}
#cta::before{
  content:'';position:absolute;inset:0;
  background-image:linear-gradient(rgba(255,255,255,0.025) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,255,255,0.025) 1px,transparent 1px);
  background-size:56px 56px;
}
.cta-inner{position:relative;z-index:1}
.cta-inner .sec-eyebrow{background:rgba(255,255,255,0.1);color:rgba(255,255,255,0.6)}
.cta-title{font-family:'Arvo',Georgia,serif;font-size:clamp(26px,4vw,44px);font-weight:700;color:#fff;margin-bottom:14px}
.cta-desc{font-size:15px;color:rgba(255,255,255,0.55);max-width:460px;margin:0 auto 36px;line-height:1.8}
.cta-btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
.btn-cta-white{
  display:inline-flex;align-items:center;gap:9px;
  padding:14px 30px;background:#fff;color:var(--aksen-tua);
  border-radius:var(--radius);font-size:14px;font-weight:700;
  text-decoration:none;transition:all 0.2s;
  box-shadow:0 4px 20px rgba(0,0,0,0.15);
}
.btn-cta-white:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(0,0,0,0.2)}
.btn-cta-white svg{width:15px;height:15px;stroke:var(--aksen-tua);fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}
.btn-cta-ghost{
  display:inline-flex;align-items:center;gap:9px;
  padding:14px 28px;
  background:rgba(255,255,255,0.1);border:1.5px solid rgba(255,255,255,0.25);
  color:#fff;border-radius:var(--radius);font-size:14px;font-weight:600;
  text-decoration:none;transition:all 0.2s;
}
.btn-cta-ghost:hover{background:rgba(255,255,255,0.18)}
.btn-cta-ghost svg{width:15px;height:15px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round}

/* ─── FOOTER ─────────────────────────────── */
footer{
  background:var(--aksen-tua);
  border-top:1px solid rgba(255,255,255,0.06);
  padding:60px 48px 32px;
}
.footer-top{
  display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;
  gap:48px;margin-bottom:48px;
}
.f-brand .f-logo{display:flex;align-items:center;gap:12px;margin-bottom:16px}
.f-logo-icon{
  width:40px;height:40px;border-radius:11px;
  background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.15);
  display:flex;align-items:center;justify-content:center;
}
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
.footer-bottom{
  display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;
}
.f-copy{font-size:12px;color:rgba(255,255,255,0.3)}
.f-copy span{color:rgba(255,255,255,0.6)}
.f-dev{font-size:11px;color:rgba(255,255,255,0.2)}
.f-badges{display:flex;align-items:center;gap:10px}
.f-badge{
  display:inline-flex;align-items:center;gap:6px;
  padding:5px 12px;
  background:rgba(255,255,255,0.06);
  border:1px solid rgba(255,255,255,0.1);
  border-radius:7px;font-size:10.5px;color:rgba(255,255,255,0.35);
}
.f-badge svg{width:12px;height:12px;stroke:rgba(255,255,255,0.35);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

/* ─── MODAL PWA ──────────────────────────── */
.modal-backdrop{
  position:fixed;inset:0;z-index:1000;
  background:rgba(27,40,30,0.7);backdrop-filter:blur(8px);
  display:flex;align-items:flex-end;justify-content:center;
  opacity:0;pointer-events:none;transition:opacity 0.3s;
}
.modal-backdrop.open{opacity:1;pointer-events:auto}
.modal-sheet{
  background:var(--surface);width:100%;max-width:500px;
  border-radius:22px 22px 0 0;padding:24px 24px 44px;
  transform:translateY(100%);transition:transform 0.4s cubic-bezier(0.34,1.2,0.64,1);
}
.modal-backdrop.open .modal-sheet{transform:translateY(0)}
.modal-handle{width:36px;height:3px;background:var(--border);border-radius:2px;margin:0 auto 22px}
.modal-title{font-size:18px;font-weight:700;color:var(--teks);text-align:center;margin-bottom:8px}
.modal-desc{font-size:13px;color:var(--teks-mute);text-align:center;line-height:1.6;margin-bottom:22px}
.modal-steps{display:flex;flex-direction:column;gap:10px;margin-bottom:22px}
.modal-step{display:flex;align-items:center;gap:12px;padding:12px 14px;background:var(--bg);border-radius:11px;border:1px solid var(--border)}
.modal-step-num{width:24px;height:24px;border-radius:50%;background:var(--aksen);color:#fff;display:flex;align-items:center;justify-content:center;font-size:10.5px;font-weight:700;flex-shrink:0}
.modal-step-text{font-size:12.5px;color:var(--teks-mid);font-weight:500}
.modal-btn-install{width:100%;padding:14px;background:var(--aksen);color:#fff;border:none;border-radius:var(--radius);font-size:14px;font-weight:700;cursor:pointer;font-family:inherit;margin-bottom:10px;transition:all 0.2s}
.modal-btn-install:hover{background:var(--hover)}
.modal-btn-close{width:100%;padding:12px;background:none;border:1.5px solid var(--border);border-radius:var(--radius);font-size:13.5px;font-weight:600;color:var(--teks-mute);cursor:pointer;font-family:inherit}
.ios-hint{background:var(--bg);border:1px solid var(--border);border-radius:11px;padding:14px;margin-bottom:16px;font-size:12.5px;color:var(--teks-mid);line-height:1.65;text-align:center}
.ios-hint strong{color:var(--aksen)}

/* ─── RESPONSIVE ─────────────────────────── */
@media(max-width:900px){
  .kenapa-wrap{grid-template-columns:1fr}
  .kenapa-img{display:none}
  .ung-grid{grid-template-columns:1fr 1fr}
  .footer-top{grid-template-columns:1fr 1fr;gap:32px}
  .angka-inner{grid-template-columns:1fr 1fr}
  .angka-item:nth-child(2){border-right:none}
}
@media(max-width:640px){
  .navbar{padding:0 20px}
  .nav-links,.btn-nav-login{display:none}
  .hamburger{display:flex}
  .ung-grid{grid-template-columns:1fr}
  .footer-top{grid-template-columns:1fr}
  .hero-stats{flex-wrap:wrap}
  .stat{padding:16px 14px}
  .cta-btns{flex-direction:column;align-items:center}
  .footer-bottom{flex-direction:column;text-align:center}
}
</style>
</head>
<body>

<!-- ═══════════════════ NAVBAR ═══════════════════ -->
<nav class="navbar" id="navbar">
  <a href="#" class="nav-brand">
    <div class="nav-logo">
      <img src="{{ asset('logo.ico') }}" alt="DISKA">
    </div>
    <div>
      <div class="nav-brand-name">DISKA</div>
      <div class="nav-brand-sub">SMKN 11 Bandung</div>
    </div>
  </a>

  <ul class="nav-links">
    <li><a href="#" class="active">Beranda</a></li>
    <li><a href="{{ route('fitur') }}">Fitur</a></li>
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
  <a href="#" onclick="toggleMenu()">Beranda</a>
  <a href="{{ route('fitur') }}" onclick="toggleMenu()">Fitur</a>
  <a href="{{ route('panduan') }}" onclick="toggleMenu()">Panduan</a>
  <a href="{{ route('kontak') }}" onclick="toggleMenu()">Kontak</a>
  <a href="{{ route('login') }}" class="m-login" onclick="toggleMenu()">Login Admin</a>
</div>

<!-- ═══════════════════ HERO ═══════════════════ -->
<section class="hero">
  <div class="hero-grid-lines"></div>
  <div class="ring r1"></div>
  <div class="ring r2"></div>
  <div class="ring r3"></div>

  <div class="hero-eyebrow">
    <div class="eyebrow-dot"></div>
    Sistem Dispensasi Digital
  </div>
  <div class="hero-school">SMK Negeri 11 Bandung · Rekayasa Perangkat Lunak</div>
  <h1 class="hero-title"><em>DISKA</em><br>Dispensasi Akademik<br>Siswa</h1>
  <p class="hero-sub">Pengajuan Izin Tanpa Kertas</p>
  <p class="hero-desc">Platform digital untuk pengajuan izin dan dispensasi siswa SMKN 11 Bandung. Proses persetujuan bertahap — transparan, cepat, dan terdokumentasi.</p>

  <div class="hero-cta">
    <a href="{{ route('login') }}" class="btn-primary">
      <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
      Login Admin
    </a>
    <button class="btn-ghost" onclick="bukaModal()">
      <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
      Pasang Aplikasi Siswa
    </button>
  </div>

  <div class="hero-stats">
    <div class="stat"><div class="stat-num">3</div><div class="stat-lbl">Tahap Approval</div></div>
    <div class="stat"><div class="stat-num">0</div><div class="stat-lbl">Kertas Dipakai</div></div>
    <div class="stat"><div class="stat-num">24/7</div><div class="stat-lbl">Bisa Diakses</div></div>
    <div class="stat"><div class="stat-num">PDF</div><div class="stat-lbl">Surat Resmi</div></div>
  </div>
</section>

<!-- ═══════════════════ KENAPA DISKA ═══════════════════ -->
<section id="kenapa">
  <div class="wrap">
    <div class="kenapa-wrap">
      <div class="kenapa-kiri reveal">
        <span class="sec-eyebrow">Kenapa DISKA?</span>
        <h2 class="sec-title">Solusi Nyata untuk<br>Administrasi Sekolah</h2>
        <p class="sec-desc">Proses izin manual membuang waktu dan rawan hilang. DISKA hadir sebagai solusi digital yang menggantikan form kertas dengan alur yang jelas dan terverifikasi.</p>

        <div class="reason-list" style="margin-top:28px">
          <div class="reason-item">
            <div class="reason-num">01</div>
            <div>
              <div class="reason-title">Hemat Waktu Guru & Siswa</div>
              <div class="reason-desc">Tidak perlu lagi berburu tanda tangan secara fisik. Semua proses persetujuan bisa dilakukan dari mana saja.</div>
            </div>
          </div>
          <div class="reason-item">
            <div class="reason-num">02</div>
            <div>
              <div class="reason-title">Terdokumentasi & Transparan</div>
              <div class="reason-desc">Setiap pengajuan tercatat dengan histori status lengkap. Tidak ada pengajuan yang hilang atau terlewat.</div>
            </div>
          </div>
          <div class="reason-item">
            <div class="reason-num">03</div>
            <div>
              <div class="reason-title">Surat Resmi Berlogo Sekolah</div>
              <div class="reason-desc">Setelah disetujui, surat dispensasi langsung bisa diunduh dalam format PDF resmi siap cetak.</div>
            </div>
          </div>
          <div class="reason-item">
            <div class="reason-num">04</div>
            <div>
              <div class="reason-title">Ramah Lingkungan</div>
              <div class="reason-desc">Nol penggunaan kertas dalam proses pengajuan hingga persetujuan. Lebih hijau, lebih modern.</div>
            </div>
          </div>
        </div>
      </div>

      <div class="kenapa-img reveal d2">
        <div class="kenapa-icon-big">
          <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
        </div>
        <div class="kenapa-img-inner">
          <p>Ilustrasi Aplikasi</p>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ═══════════════════ KEUNGGULAN ═══════════════════ -->
<section id="keunggulan">
  <div class="wrap">
    <div class="keunggulan-head reveal">
      <span class="sec-eyebrow">Keunggulan</span>
      <h2 class="sec-title">Dirancang untuk Kemudahan</h2>
      <p class="sec-desc">Fitur-fitur DISKA dirancang bersama siswa dan guru agar benar-benar menjawab kebutuhan sehari-hari.</p>
    </div>
    <div class="ung-grid">
      <div class="ung-card">
        <div class="ung-icon"><svg viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg></div>
        <div class="ung-title">Aplikasi Mobile (PWA)</div>
        <div class="ung-desc">Dipasang di layar utama seperti aplikasi native. Tidak perlu download dari Play Store, cukup install lewat browser.</div>
        <span class="ung-tag">Mobile-first</span>
      </div>
      <div class="ung-card">
        <div class="ung-icon"><svg viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
        <div class="ung-title">Approval Bertahap</div>
        <div class="ung-desc">Alur persetujuan dari wali kelas ke kesiswaan berjalan otomatis. Setiap tahap terpantau real-time.</div>
        <span class="ung-tag">Transparan</span>
      </div>
      <div class="ung-card">
        <div class="ung-icon"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg></div>
        <div class="ung-title">Export PDF Resmi</div>
        <div class="ung-desc">Surat dispensasi dihasilkan otomatis dengan kop surat resmi SMKN 11 Bandung, siap cetak atau simpan.</div>
        <span class="ung-tag">Resmi</span>
      </div>
      <div class="ung-card">
        <div class="ung-icon"><svg viewBox="0 0 24 24"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg></div>
        <div class="ung-title">Upload Lampiran</div>
        <div class="ung-desc">Lampirkan surat dokter atau surat keterangan langsung dari kamera atau galeri HP dalam hitungan detik.</div>
        <span class="ung-tag">Mudah</span>
      </div>
      <div class="ung-card">
        <div class="ung-icon"><svg viewBox="0 0 24 24"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg></div>
        <div class="ung-title">Notifikasi Push</div>
        <div class="ung-desc">Siswa dan guru mendapat pemberitahuan otomatis setiap ada perubahan status pengajuan izin.</div>
        <span class="ung-tag">Real-time</span>
      </div>
      <div class="ung-card">
        <div class="ung-icon"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
        <div class="ung-title">Aman & Terpercaya</div>
        <div class="ung-desc">Data siswa terlindungi dengan autentikasi yang ketat. Hanya pihak berwenang yang dapat mengakses dan memproses.</div>
        <span class="ung-tag">Aman</span>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ STRIP ANGKA ═══════════════════ -->
<div class="strip-angka reveal">
  <div class="angka-inner">
    <div class="angka-item"><div class="angka-num">3</div><div class="angka-lbl">Tahap Persetujuan</div></div>
    <div class="angka-item"><div class="angka-num">0</div><div class="angka-lbl">Kertas Terpakai</div></div>
    <div class="angka-item"><div class="angka-num">24/7</div><div class="angka-lbl">Akses Kapanpun</div></div>
    <div class="angka-item"><div class="angka-num">100%</div><div class="angka-lbl">Digital & Resmi</div></div>
  </div>
</div>

<!-- ═══════════════════ CTA ═══════════════════ -->
<section id="cta">
  <div class="cta-inner reveal">
    <span class="sec-eyebrow">Mulai Sekarang</span>
    <h2 class="cta-title">Siap Beralih ke Dispensasi Digital?</h2>
    <p class="cta-desc">Guru dan admin bisa langsung masuk melalui browser. Siswa cukup install aplikasi DISKA di HP untuk mulai mengajukan izin.</p>
    <div class="cta-btns">
      <a href="{{ route('login') }}" class="btn-cta-white">
        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        Login Admin
      </a>
      <button class="btn-cta-ghost" onclick="bukaModal()">
        <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
        Pasang Aplikasi Siswa
      </button>
    </div>
  </div>
</section>

<!-- ═══════════════════ FOOTER ═══════════════════ -->
<footer>
  <div class="footer-top">
    <!-- Kolom brand -->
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

    <!-- Kolom navigasi -->
    <div>
      <div class="f-col-title">Navigasi</div>
      <ul class="f-links">
        <li><a href="#">Beranda</a></li>
        <li><a href="{{ route('fitur') }}">Fitur</a></li>
        <li><a href="{{ route('panduan') }}">Panduan</a></li>
        <li><a href="{{ route('kontak') }}">Kontak</a></li>
      </ul>
    </div>

    <!-- Kolom akses -->
    <div>
      <div class="f-col-title">Akses</div>
      <ul class="f-links">
        <li><a href="{{ route('login') }}">Login Admin</a></li>
        <li><a href="{{ route('login') }}">Login Guru</a></li>
        <li><a href="/login-siswa">Login Siswa</a></li>
        <li><a href="#" onclick="bukaModal();return false;">Install Aplikasi</a></li>
      </ul>
    </div>

    <!-- Kolom kontak -->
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

<!-- ═══════════════════ MODAL PWA ═══════════════════ -->
<div class="modal-backdrop" id="modalBackdrop" onclick="tutupModal(event)">
  <div class="modal-sheet">
    <div class="modal-handle"></div>
    <div class="modal-title">Pasang Aplikasi DISKA</div>
    <div class="modal-desc" id="modalDesc">Install DISKA di HP-mu agar bisa mengakses fitur siswa langsung dari layar utama.</div>

    <div id="modalAndroid">
      <div class="modal-steps">
        <div class="modal-step"><div class="modal-step-num">1</div><div class="modal-step-text">Ketuk tombol <strong>Pasang Sekarang</strong> di bawah ini</div></div>
        <div class="modal-step"><div class="modal-step-num">2</div><div class="modal-step-text">Konfirmasi pemasangan di dialog yang muncul</div></div>
        <div class="modal-step"><div class="modal-step-num">3</div><div class="modal-step-text">Buka DISKA langsung dari layar utama HP-mu</div></div>
      </div>
      <button class="modal-btn-install" onclick="installPwa()">Pasang Sekarang</button>
    </div>

    <div id="modalIos" style="display:none">
      <div class="ios-hint">Di Safari, ketuk ikon <strong>Bagikan</strong> (kotak + panah ke atas),<br>lalu pilih <strong>"Tambahkan ke Layar Utama"</strong></div>
    </div>

    <button class="modal-btn-close" onclick="tutupModal()">Nanti Saja</button>
  </div>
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

const cardObs = new IntersectionObserver(entries => {
  entries.forEach((e, i) => {
    if (e.isIntersecting) {
      setTimeout(() => e.target.classList.add('visible'), i * 90);
      cardObs.unobserve(e.target);
    }
  });
}, { threshold: 0.1 });
document.querySelectorAll('.ung-card').forEach(el => cardObs.observe(el));

/* ── PWA ── */
let deferredPrompt = null;
const isIos = /iphone|ipad|ipod/i.test(navigator.userAgent);
const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone;

window.addEventListener('beforeinstallprompt', e => {
  e.preventDefault();
  deferredPrompt = e;
  // Tampilkan indikator bahwa install tersedia (opsional)
  document.querySelectorAll('[data-install-btn]').forEach(btn => {
    btn.style.display = 'inline-flex';
  });
});

window.addEventListener('appinstalled', () => {
  deferredPrompt = null;
  tutupModal();
  // Feedback sukses
  showInstallToast('DISKA berhasil dipasang! Buka dari layar utama HP-mu.');
});

async function installPwa() {
  if (deferredPrompt) {
    // Trigger prompt native browser
    deferredPrompt.prompt();
    const { outcome } = await deferredPrompt.userChoice;
    deferredPrompt = null;
    if (outcome === 'accepted') {
      tutupModal();
    }
    return;
  }

  // Sudah terinstall
  if (isStandalone) {
    tutupModal();
    showInstallToast('DISKA sudah terpasang di perangkat ini!');
    return;
  }

  // Browser tidak support (selain iOS yang sudah punya instruksi sendiri)
  if (!isIos) {
    showInstallToast('Buka halaman ini di Chrome atau Edge untuk memasang aplikasi.');
  }
}

function showInstallToast(msg) {
  let toast = document.getElementById('installToast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'installToast';
    toast.style.cssText = `
      position:fixed;bottom:28px;left:50%;transform:translateX(-50%) translateY(80px);
      background:#3B5244;color:#fff;padding:12px 22px;border-radius:12px;
      font-size:13px;font-weight:500;z-index:2000;
      transition:transform 0.35s cubic-bezier(0.34,1.2,0.64,1),opacity 0.3s;
      opacity:0;white-space:nowrap;max-width:90vw;text-align:center;
      box-shadow:0 8px 28px rgba(0,0,0,0.2);
    `;
    document.body.appendChild(toast);
  }
  toast.textContent = msg;
  toast.style.opacity = '1';
  toast.style.transform = 'translateX(-50%) translateY(0)';
  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(-50%) translateY(80px)';
  }, 3500);
}
function bukaModal() {
  if (isIos) {
    document.getElementById('modalAndroid').style.display = 'none';
    document.getElementById('modalIos').style.display = 'block';
    document.getElementById('modalDesc').textContent = 'Di iPhone/iPad, gunakan Safari untuk menambahkan ke layar utama.';
  }
  document.getElementById('modalBackdrop').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function tutupModal(e) {
  if (!e || e.target === document.getElementById('modalBackdrop')) {
    document.getElementById('modalBackdrop').classList.remove('open');
    document.body.style.overflow = '';
  }
}

/* ── Service Worker ── */
if ('serviceWorker' in navigator) {
  navigator.serviceWorker.register('/service-worker.js').catch(() => {});
}
</script>
</body>
</html>