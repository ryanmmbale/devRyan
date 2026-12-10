import { createSplashCursor } from './splash-cursor';

/** @type {Set<{host: Element, stop: () => void}>} */
const running = new Set();

/**
 * Boot the splash cursor for every hero on the page. Livewire navigation swaps
 * the page without a reload, so hosts that are no longer in the document are
 * torn down first to release their WebGL context.
 */
function bootSplashCursors() {
    for (const entry of running) {
        if (!entry.host.isConnected) {
            entry.stop();
            running.delete(entry);
        }
    }

    document.querySelectorAll('[data-splash-host]').forEach((host) => {
        for (const entry of running) {
            if (entry.host === host) {
                return;
            }
        }

        const stop = createSplashCursor(host, host.querySelector('[data-splash-canvas]'));

        if (stop) {
            running.add({ host, stop });
        }
    });
}

document.addEventListener('DOMContentLoaded', bootSplashCursors);
document.addEventListener('livewire:navigated', bootSplashCursors);
