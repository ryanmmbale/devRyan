/**
 * Service worker for the installable app.
 *
 * Deliberately network-first for pages. A portfolio's content changes from the
 * admin, and a cache-first worker would happily serve yesterday's hero to
 * someone who just edited it. The cache exists so the app opens to something
 * when the network is gone — not to make it faster.
 */

const VERSION = 'v1';
const SHELL = `shell-${VERSION}`;
const OFFLINE = '/offline.html';

const PRECACHE = [
    OFFLINE,
    '/images/icon-192.png',
    '/images/icon-512.png',
    '/favicon-32.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(SHELL)
            .then((cache) => cache.addAll(PRECACHE))
            .then(() => self.skipWaiting()),
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(
                keys.filter((key) => key !== SHELL).map((key) => caches.delete(key)),
            ))
            .then(() => self.clients.claim()),
    );
});

self.addEventListener('fetch', (event) => {
    const { request } = event;

    // Anything that changes state is never the worker's business.
    if (request.method !== 'GET' || new URL(request.url).origin !== self.location.origin) {
        return;
    }

    // Pages: always try the network, fall back to the offline card.
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request).catch(() => caches.match(OFFLINE)),
        );

        return;
    }

    // Build assets are content-hashed, so a hit is always the right file.
    if (/\/build\/|\.(?:png|ico|woff2?)$/.test(request.url)) {
        event.respondWith(
            caches.match(request).then((hit) => hit || fetch(request).then((response) => {
                if (response.ok) {
                    const copy = response.clone();
                    caches.open(SHELL).then((cache) => cache.put(request, copy));
                }

                return response;
            })),
        );
    }
});
