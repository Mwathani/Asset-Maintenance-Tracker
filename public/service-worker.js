const CACHE_NAME = 'dlp-tracker-cache-v1';
const ASSETS_TO_CACHE = [
    '/',
    '/dashboard',
    '/devices/create',
    '/build/assets/app.css', // Update these paths if your Vite manifest names differ
    '/build/assets/app.js'
];

// Install Event - Caching the structural layout shells
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(ASSETS_TO_CACHE);
        })
    );
});

// Intercept Network Requests
self.addEventListener('fetch', (event) => {
    event.respondWith(
        caches.match(event.request).then((cachedResponse) => {
            // Serve from cache if found, otherwise hit the network natively
            return cachedResponse || fetch(event.request).catch(() => {
                // Optional: Return a dedicated custom offline blade if both fail
                return caches.match('/offline');
            });
        })
    );
});