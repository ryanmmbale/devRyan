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

/**
 * Flux resolves `system` once, on load. Without this, switching the OS between
 * light and dark leaves an open tab on the stale appearance until it reloads.
 * Only applies while the viewer is actually on `system` — an explicit light or
 * dark choice is stored, and must win over the OS.
 */
function followSystemAppearance() {
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        let stored = null;

        try {
            stored = window.localStorage.getItem('flux.appearance');
        } catch {
            // Storage can be denied; treat that as no explicit choice.
        }

        if (! stored) {
            window.Flux?.applyAppearance('system');
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    bootSplashCursors();
    followSystemAppearance();
});

document.addEventListener('livewire:navigated', bootSplashCursors);
