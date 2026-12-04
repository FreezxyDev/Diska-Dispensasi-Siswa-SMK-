{{--
    partials/pwa-scripts.blade.php
    Sisipkan sebelum </body> di semua halaman siswa:
        @include('partials.pwa-scripts')

    Menangani:
    - Registrasi service worker
    - Banner install ke layar utama (A2HS)
    - Deteksi online/offline dengan toast notifikasi
    - Update tersedia → prompt reload
--}}

<style>
/* ── Toast notifikasi PWA ── */
#pwa-toast {
    position: fixed;
    bottom: calc(80px + max(16px, env(safe-area-inset-bottom)) + 10px);
    left: 50%; transform: translateX(-50%) translateY(20px);
    background: #1a1a2e; color: white;
    padding: 12px 18px; border-radius: 14px;
    font-family: 'Segoe UI', sans-serif;
    font-size: 13px; font-weight: 600;
    white-space: nowrap;
    box-shadow: 0 8px 30px rgba(0,0,0,.3);
    opacity: 0; transition: all .35s cubic-bezier(.34,1.56,.64,1);
    z-index: 9999; pointer-events: none;
    display: flex; align-items: center; gap: 8px;
}
#pwa-toast.show {
    opacity: 1; transform: translateX(-50%) translateY(0);
}
#pwa-toast.offline { background: #dc2626; }
#pwa-toast.online  { background: #16a34a; }
#pwa-toast.update  { background: #5A7863; pointer-events: auto; cursor: pointer; white-space: normal; max-width: 300px; }

/* ── Banner Install ── */
#pwa-install-banner {
    position: fixed;
    bottom: calc(80px + max(16px, env(safe-area-inset-bottom)) + 10px);
    left: 16px; right: 16px;
    background: white;
    border-radius: 18px;
    padding: 16px;
    box-shadow: 0 12px 40px rgba(0,0,0,.15);
    border: 1px solid #D6E2CF;
    display: none;
    z-index: 9998;
    animation: slideUp .4s cubic-bezier(.34,1.56,.64,1);
}
@keyframes slideUp {
    from { transform: translateY(30px); opacity: 0; }
    to   { transform: translateY(0);    opacity: 1; }
}
#pwa-install-banner .banner-inner {
    display: flex; align-items: center; gap: 12px;
}
#pwa-install-banner .banner-icon {
    width: 48px; height: 48px; flex-shrink: 0;
    background: linear-gradient(135deg, #90AB8B, #5A7863);
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
}
#pwa-install-banner .banner-text { flex: 1; }
#pwa-install-banner .banner-text .t1 { font-size: 14px; font-weight: 800; color: #3B4953; font-family: 'Segoe UI', sans-serif; }
#pwa-install-banner .banner-text .t2 { font-size: 12px; color: #9ca3af; margin-top: 2px; font-family: 'Segoe UI', sans-serif; }
#pwa-install-banner .banner-actions { display: flex; gap: 8px; margin-top: 12px; }
#pwa-install-banner .btn-install {
    flex: 1; padding: 10px;
    background: linear-gradient(135deg, #90AB8B, #5A7863);
    color: white; border: none; border-radius: 10px;
    font-size: 13px; font-weight: 700; cursor: pointer;
    font-family: 'Segoe UI', sans-serif;
}
#pwa-install-banner .btn-dismiss {
    padding: 10px 14px;
    background: #f3f4f6; color: #6b7280;
    border: none; border-radius: 10px;
    font-size: 13px; cursor: pointer;
    font-family: 'Segoe UI', sans-serif;
}
</style>

{{-- Banner Install --}}
<div id="pwa-install-banner">
    <div class="banner-inner">
        <div class="banner-icon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
        </div>
        <div class="banner-text">
            <div class="t1">Pasang DISKA di HP-mu</div>
            <div class="t2">Akses lebih cepat tanpa buka browser</div>
        </div>
    </div>
    <div class="banner-actions">
        <button class="btn-install" id="btnInstall">
            Pasang Sekarang
        </button>
        <button class="btn-dismiss" id="btnDismiss">Nanti</button>
    </div>
</div>

{{-- Toast --}}
<div id="pwa-toast"></div>

<script>
(function () {
    'use strict';

    /* ── Service Worker registration ─────────────────────────────────────── */
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/service-worker.js', { scope: '/' })
                .then(reg => {
                    console.log('[PWA] SW terdaftar:', reg.scope);

                    // Deteksi update tersedia
                    reg.addEventListener('updatefound', () => {
                        const newWorker = reg.installing;
                        newWorker.addEventListener('statechange', () => {
                            if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                                showToast(
                                    'Versi baru tersedia — ketuk untuk memuat ulang',
                                    'update',
                                    0
                                );
                                document.getElementById('pwa-toast').addEventListener('click', () => {
                                    newWorker.postMessage({ type: 'SKIP_WAITING' });
                                    window.location.reload();
                                });
                            }
                        });
                    });
                })
                .catch(err => console.warn('[PWA] SW gagal:', err));

            // Reload otomatis saat SW baru mengambil alih
            let refreshing = false;
            navigator.serviceWorker.addEventListener('controllerchange', () => {
                if (!refreshing) { refreshing = true; window.location.reload(); }
            });
        });
    }

    /* ── Online / Offline toast ───────────────────────────────────────────── */
    function showToast(msg, type, duration = 3000) {
        const el = document.getElementById('pwa-toast');
        el.innerHTML = msg;
        el.className = 'show ' + (type || '');
        if (duration > 0) {
            setTimeout(() => el.classList.remove('show'), duration);
        }
    }

    window.addEventListener('offline', () => {
        showToast(
            '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="1" y1="1" x2="23" y2="23"/><path d="M16.72 11.06A10.94 10.94 0 0 1 19 12.55"/><path d="M5 12.55a10.94 10.94 0 0 1 5.17-2.39"/></svg> Kamu sedang offline',
            'offline', 5000
        );
    });

    window.addEventListener('online', () => {
        showToast(
            '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Koneksi kembali',
            'online', 3000
        );
    });

    /* ── Install Banner (Add to Home Screen) ────────────────────────────── */
    let deferredPrompt = null;
    const DISMISS_KEY  = 'diska_pwa_dismiss';

    window.addEventListener('beforeinstallprompt', e => {
        e.preventDefault();
        deferredPrompt = e;

        // Jangan tampilkan jika sudah pernah dismiss dalam 7 hari
        const dismissed = localStorage.getItem(DISMISS_KEY);
        if (dismissed && Date.now() - parseInt(dismissed) < 7 * 24 * 3600 * 1000) return;

        // Delay sedikit agar tidak langsung muncul
        setTimeout(() => {
            document.getElementById('pwa-install-banner').style.display = 'block';
        }, 3000);
    });

    document.getElementById('btnInstall')?.addEventListener('click', async () => {
        if (!deferredPrompt) return;
        document.getElementById('pwa-install-banner').style.display = 'none';
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;
        if (outcome === 'accepted') {
            showToast('DISKA berhasil dipasang!', 'online', 3000);
        }
        deferredPrompt = null;
    });

    document.getElementById('btnDismiss')?.addEventListener('click', () => {
        document.getElementById('pwa-install-banner').style.display = 'none';
        localStorage.setItem(DISMISS_KEY, Date.now().toString());
    });

    // Sembunyikan banner jika sudah terinstall
    window.addEventListener('appinstalled', () => {
        document.getElementById('pwa-install-banner').style.display = 'none';
        deferredPrompt = null;
    });

})();
</script>