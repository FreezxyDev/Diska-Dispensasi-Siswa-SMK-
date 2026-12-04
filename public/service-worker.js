

const APP_VERSION   = 'diska-v1.1';
const CACHE_SHELL   = `${APP_VERSION}-shell`;
const CACHE_STATIC  = `${APP_VERSION}-static`;
const CACHE_PAGES   = `${APP_VERSION}-pages`;
const OFFLINE_URL   = '/offline.html';

const PRECACHE_SHELL = [
    OFFLINE_URL,
    '/css/diska.css',
    '/manifest.json',
    '/icons/icon-192x192.png',
    '/icons/icon-512x512.png',
];

const SISWA_PAGE_PATTERNS = [
    /^\/siswa\/home/,
    /^\/siswa\/izin$/,
    /^\/siswa\/izin\/create/,
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_SHELL)
            .then(cache => cache.addAll(PRECACHE_SHELL))
            .then(() => self.skipWaiting())
            .catch(err => console.warn('[SW] Precache gagal:', err))
    );
});

self.addEventListener('activate', event => {
    const currentCaches = [CACHE_SHELL, CACHE_STATIC, CACHE_PAGES];
    event.waitUntil(
        caches.keys().then(keys =>
            Promise.all(
                keys
                    .filter(key => !currentCaches.includes(key))
                    .map(key => {
                        console.log('[SW] Hapus cache lama:', key);
                        return caches.delete(key);
                    })
            )
        ).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', event => {
    const { request } = event;
    const url = new URL(request.url);

    if (!url.protocol.startsWith('http')) return;

    if (request.method !== 'GET') return;

    if (request.headers.get('Accept')?.includes('application/json')) return;

    if (isStaticAsset(url)) {
        event.respondWith(staleWhileRevalidate(request, CACHE_STATIC));
        return;
    }

    if (isSiswaPage(url)) {
        event.respondWith(networkFirstWithOfflineFallback(request));
        return;
    }

});


function isStaticAsset(url) {
    return (
        url.pathname.startsWith('/css/') ||
        url.pathname.startsWith('/js/') ||
        url.pathname.startsWith('/build/') ||
        url.pathname.startsWith('/fonts/') ||
        url.pathname.startsWith('/icons/') ||
        /\.(woff2?|ttf|eot|svg|png|jpg|jpeg|gif|webp|ico)$/.test(url.pathname)
    );
}

function isSiswaPage(url) {
    return SISWA_PAGE_PATTERNS.some(p => p.test(url.pathname));
}

async function staleWhileRevalidate(request, cacheName) {
    const cache    = await caches.open(cacheName);
    const cached   = await cache.match(request);

    const fetchPromise = fetch(request).then(response => {
        if (response && response.status === 200) {
            cache.put(request, response.clone());
        }
        return response;
    }).catch(() => null);

    return cached || await fetchPromise;
}

async function networkFirstWithOfflineFallback(request) {
    const cache = await caches.open(CACHE_PAGES);

    try {
        const response = await fetch(request);
        if (response && response.status === 200) {
            cache.put(request, response.clone());
        }
        return response;
    } catch {
        const cached = await cache.match(request);
        if (cached) return cached;

        const shellCache = await caches.open(CACHE_SHELL);
        return shellCache.match(OFFLINE_URL);
    }
}

self.addEventListener('push', event => {
    if (!event.data) return;

    let data;
    try {
        data = event.data.json();
    } catch {
        data = { title: 'DISKA', body: event.data.text() };
    }

    const title   = data.title || 'DISKA';
    const options = {
        body:    data.body    || 'Ada notifikasi baru.',
        icon:    data.icon    || '/icons/icon-192x192.png',
        badge:   data.badge   || '/icons/icon-72x72.png',
        tag:     data.tag     || 'diska-notif',
        data:    { url: data.url || '/siswa/home' },
        vibrate: [200, 100, 200],
        actions: data.actions || [
            { action: 'open',   title: 'Buka DISKA' },
            { action: 'close',  title: 'Tutup' },
        ],
    };

    event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', event => {
    event.notification.close();

    if (event.action === 'close') return;

    const targetUrl = event.notification.data?.url || '/siswa/home';

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true })
            .then(windowClients => {
                for (const client of windowClients) {
                    if (client.url.includes(self.location.origin) && 'focus' in client) {
                        client.navigate(targetUrl);
                        return client.focus();
                    }
                }
                // Buka tab baru
                if (clients.openWindow) {
                    return clients.openWindow(targetUrl);
                }
            })
    );
});

self.addEventListener('sync', event => {
    if (event.tag === 'sync-izin') {
        event.waitUntil(syncPendingIzin());
    }
});

async function syncPendingIzin() {
    console.log('[SW] Background sync: sync-izin dipicu');
}