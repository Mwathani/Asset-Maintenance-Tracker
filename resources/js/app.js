import './bootstrap';
import Dexie from 'dexie';
import Alpine from 'alpinejs';

/**
 * Global Dependency Bindings
 * Exposing tools safely to legacy inline public scripts while isolating core scopes.
 */
window.Dexie = Dexie;
window.Alpine = Alpine;

/**
 * Production-Safe Engine Initialization Loop
 * Wraps booting sequences in DOM state safety checks to prevent race conditions.
 */
const initializeAppCore = () => {
    if (window.Alpine && !window.Alpine['initialized']) {
        // Initialize reactive component variables before booting Alpine
        window.Alpine.start();
        console.log('DLP Core: Reactive UI layers compiled and active.');
    }
};

// Ensure DOM parsing completes fully before kicking off high-overhead engine components
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeAppCore);
} else {
    initializeAppCore();
}

/**
 * Production Network Synchronization Matrix Interceptor
 * Listens for hardware telemetry connection states and broadcasts to your Dexie database loop.
 */
window.addEventListener('online', () => {
    document.body.classList.remove('offline-mode');
    console.log('Telemetry: Network interface back online. Broadcaster waking sync worker threads...');
    
    // Dispatches a native browser event that app-database.js can securely listen for
    window.dispatchEvent(new CustomEvent('dlp-network-online'));
});

window.addEventListener('offline', () => {
    document.body.classList.add('offline-mode');
    console.warn('Telemetry: Device interface dropped offline. Deflecting submission payloads to IndexedDB.');
});