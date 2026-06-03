/**
 * CR Tools — Service Worker
 * Estrategia: Cache First para assets, Network First para API
 * 
 * @version 1.0.0
 */

'use strict';

const CACHE_NAME    = 'cr-tools-v1.0.0';
const OFFLINE_URL   = '/';

// Assets estáticos a pre-cachear
const STATIC_ASSETS = [
    '/',
    '/assets/css/main.css',
    '/assets/js/app.js',
    '/assets/js/tools.js',
    '/assets/js/charts.js',
    '/manifest.json',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
    'https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
];

// Rutas de herramientas
const TOOL_PAGES = [
    '/tools/iva',
    '/tools/honorarios',
    '/tools/sueldo',
    '/tools/uf',
    '/tools/utm',
    '/tools/dolar',
    '/tools/ipc',
    '/tools/interes-simple',
    '/tools/interes-compuesto',
];

// ── Install ────────────────────────────────────────────────────
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll([...STATIC_ASSETS, ...TOOL_PAGES]).catch((err) => {
                console.warn('[SW] Pre-cache parcial:', err);
            });
        }).then(() => self.skipWaiting())
    );
});

// ── Activate ───────────────────────────────────────────────────
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys.filter(k => k !== CACHE_NAME).map(k => caches.delete(k))
            )
        ).then(() => self.clients.claim())
    );
});

// ── Fetch ──────────────────────────────────────────────────────
self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    // Ignorar peticiones que no son GET
    if (request.method !== 'GET') return;

    // Ignorar peticiones admin
    if (url.pathname.startsWith('/admin')) return;

    // API endpoints → Network First con fallback de cache
    if (url.pathname.startsWith('/api/')) {
        event.respondWith(networkFirst(request));
        return;
    }

    // Assets estáticos → Cache First
    if (isStaticAsset(url)) {
        event.respondWith(cacheFirst(request));
        return;
    }

    // Páginas HTML → Stale While Revalidate
    event.respondWith(staleWhileRevalidate(request));
});

// ── Strategies ─────────────────────────────────────────────────

async function cacheFirst(request) {
    const cached = await caches.match(request);
    if (cached) return cached;
    try {
        const response = await fetch(request);
        if (response.ok) {
            const cache = await caches.open(CACHE_NAME);
            cache.put(request, response.clone());
        }
        return response;
    } catch {
        return new Response('Sin conexión', { status: 503 });
    }
}

async function networkFirst(request) {
    try {
        const response = await fetch(request, { signal: AbortSignal.timeout(5000) });
        if (response.ok) {
            const cache = await caches.open(CACHE_NAME);
            cache.put(request, response.clone());
        }
        return response;
    } catch {
        const cached = await caches.match(request);
        return cached || new Response(
            JSON.stringify({ error: 'Sin conexión. Datos en cache pueden no estar actualizados.', offline: true }),
            { headers: { 'Content-Type': 'application/json' }, status: 503 }
        );
    }
}

async function staleWhileRevalidate(request) {
    const cached = await caches.match(request);
    const networkPromise = fetch(request).then(async (response) => {
        if (response.ok) {
            const cache = await caches.open(CACHE_NAME);
            cache.put(request, response.clone());
        }
        return response;
    }).catch(() => cached);

    return cached || networkPromise;
}

function isStaticAsset(url) {
    const ext = url.pathname.split('.').pop()?.toLowerCase();
    return ['css', 'js', 'woff', 'woff2', 'ttf', 'svg', 'png', 'webp', 'ico'].includes(ext)
        || url.hostname !== location.hostname;
}
