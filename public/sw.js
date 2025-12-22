/**
 * Service Worker - PWA Offline Support
 * Cache Strategy: Network First with Cache Fallback
 */

const CACHE_VERSION = 'barber-v1.0.0';
const CACHE_STATIC = `${CACHE_VERSION}-static`;
const CACHE_DYNAMIC = `${CACHE_VERSION}-dynamic`;
const CACHE_IMAGES = `${CACHE_VERSION}-images`;

// Ressources à mettre en cache immédiatement
const STATIC_ASSETS = [
    '/',
    '/css/premium-design.css',
    '/css/toast-notifications.css',
    '/js/toast-notifications.js',
    '/js/ripple-effect.js',
    '/js/page-transitions.js',
    '/offline.html'
];

// Taille maximale du cache dynamique
const MAX_CACHE_SIZE = 50;

/**
 * Installation du Service Worker
 */
self.addEventListener('install', (event) => {
    console.log('[SW] Installing Service Worker...', event);

    event.waitUntil(
        caches.open(CACHE_STATIC)
            .then((cache) => {
                console.log('[SW] Precaching static assets');
                return cache.addAll(STATIC_ASSETS);
            })
            .then(() => {
                console.log('[SW] Installation complete');
                return self.skipWaiting();
            })
            .catch((error) => {
                console.error('[SW] Installation failed:', error);
            })
    );
});

/**
 * Activation du Service Worker
 */
self.addEventListener('activate', (event) => {
    console.log('[SW] Activating Service Worker...', event);

    event.waitUntil(
        caches.keys()
            .then((cacheNames) => {
                return Promise.all(
                    cacheNames
                        .filter((cacheName) => {
                            // Supprimer les anciens caches
                            return cacheName.startsWith('barber-') &&
                                   cacheName !== CACHE_STATIC &&
                                   cacheName !== CACHE_DYNAMIC &&
                                   cacheName !== CACHE_IMAGES;
                        })
                        .map((cacheName) => {
                            console.log('[SW] Deleting old cache:', cacheName);
                            return caches.delete(cacheName);
                        })
                );
            })
            .then(() => {
                console.log('[SW] Activation complete');
                return self.clients.claim();
            })
    );
});

/**
 * Interception des requêtes réseau
 */
self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    // Ignorer les requêtes non-HTTP/HTTPS
    if (!request.url.startsWith('http')) {
        return;
    }

    // Ignorer les requêtes API pour la réservation (toujours du réseau)
    if (url.pathname.includes('/api/') ||
        url.pathname.includes('/booking/store') ||
        url.pathname.includes('/csrf-token')) {
        event.respondWith(fetch(request));
        return;
    }

    // Stratégie pour les images: Cache First
    if (request.destination === 'image') {
        event.respondWith(cacheFirstStrategy(request, CACHE_IMAGES));
        return;
    }

    // Stratégie pour les pages HTML: Network First
    if (request.destination === 'document') {
        event.respondWith(networkFirstStrategy(request, CACHE_DYNAMIC));
        return;
    }

    // Stratégie pour les assets statiques: Cache First
    if (request.destination === 'style' ||
        request.destination === 'script' ||
        request.destination === 'font') {
        event.respondWith(cacheFirstStrategy(request, CACHE_STATIC));
        return;
    }

    // Par défaut: Network First
    event.respondWith(networkFirstStrategy(request, CACHE_DYNAMIC));
});

/**
 * Stratégie Network First (réseau en priorité, cache en fallback)
 */
async function networkFirstStrategy(request, cacheName) {
    try {
        const networkResponse = await fetch(request);

        // Mettre en cache la réponse si elle est valide
        if (networkResponse && networkResponse.status === 200) {
            const cache = await caches.open(cacheName);
            cache.put(request, networkResponse.clone());
            limitCacheSize(cacheName, MAX_CACHE_SIZE);
        }

        return networkResponse;
    } catch (error) {
        // En cas d'échec, essayer le cache
        const cachedResponse = await caches.match(request);

        if (cachedResponse) {
            return cachedResponse;
        }

        // Si c'est une page HTML et qu'on n'a pas de cache, afficher la page offline
        if (request.destination === 'document') {
            return caches.match('/offline.html');
        }

        throw error;
    }
}

/**
 * Stratégie Cache First (cache en priorité, réseau en fallback)
 */
async function cacheFirstStrategy(request, cacheName) {
    const cachedResponse = await caches.match(request);

    if (cachedResponse) {
        return cachedResponse;
    }

    try {
        const networkResponse = await fetch(request);

        if (networkResponse && networkResponse.status === 200) {
            const cache = await caches.open(cacheName);
            cache.put(request, networkResponse.clone());
            limitCacheSize(cacheName, MAX_CACHE_SIZE);
        }

        return networkResponse;
    } catch (error) {
        console.error('[SW] Fetch failed:', error);
        throw error;
    }
}

/**
 * Limiter la taille du cache
 */
async function limitCacheSize(cacheName, maxSize) {
    const cache = await caches.open(cacheName);
    const keys = await cache.keys();

    if (keys.length > maxSize) {
        // Supprimer les entrées les plus anciennes
        const keysToDelete = keys.slice(0, keys.length - maxSize);
        await Promise.all(keysToDelete.map(key => cache.delete(key)));
    }
}

/**
 * Messages depuis l'application
 */
self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }

    if (event.data && event.data.type === 'CLEAR_CACHE') {
        event.waitUntil(
            caches.keys().then((cacheNames) => {
                return Promise.all(
                    cacheNames.map((cacheName) => caches.delete(cacheName))
                );
            })
        );
    }
});

/**
 * Notifications Push (pour future implémentation)
 */
self.addEventListener('push', (event) => {
    const options = {
        body: event.data ? event.data.text() : 'Nouvelle notification',
        icon: '/images/icons/icon-192x192.png',
        badge: '/images/icons/badge-72x72.png',
        vibrate: [200, 100, 200],
        tag: 'barber-notification',
        requireInteraction: false
    };

    event.waitUntil(
        self.registration.showNotification('Barber Shop', options)
    );
});

/**
 * Click sur notification
 */
self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    event.waitUntil(
        clients.openWindow('/')
    );
});
