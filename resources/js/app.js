/**
 * Appearance is stored by Flux, but reached two different ways depending on
 * what is loaded.
 *
 * `@fluxAppearance` puts `window.Flux = { applyAppearance }` in the head. On
 * admin pages `@fluxScripts` then runs and does `window.Flux = <reactive
 * store>` — it keeps the original function internally and drives it from an
 * Alpine effect, but the method is gone from `window.Flux`. So the public site
 * has the method and no store; the admin has the store and no method.
 *
 * Writing to `appearance` on the store triggers that effect, which applies the
 * class and persists the choice, exactly as the settings page does via
 * `x-model="$flux.appearance"`.
 *
 * @param {'light'|'dark'|'system'} value
 */
function setAppearance(value) {
    const flux = window.Flux;

    if (! flux) {
        return;
    }

    if (typeof flux.applyAppearance === 'function') {
        flux.applyAppearance(value);
    } else {
        flux.appearance = value;
    }
}

/**
 * The appearance currently in effect, however it is stored.
 *
 * @returns {'light'|'dark'|'system'}
 */
function currentAppearance() {
    try {
        return window.Flux?.appearance ?? window.localStorage.getItem('flux.appearance') ?? 'system';
    } catch {
        // Storage can be denied; fall back to the default.
        return 'system';
    }
}

window.devRyan = { setAppearance, currentAppearance };

/**
 * `@fluxAppearance` resolves `system` once, on load, so a tab left open goes
 * stale when the OS switches. Flux's own scripts cover this on admin pages;
 * the public site only has the inline snippet, so it needs this. Guarded on
 * there being no explicit stored choice, which must win over the OS.
 */
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
    let stored = null;

    try {
        stored = window.localStorage.getItem('flux.appearance');
    } catch {
        // Storage can be denied; treat that as no explicit choice.
    }

    if (! stored) {
        setAppearance('system');
    }
});


/**
 * Register the service worker, which is what makes the site installable on
 * Android. iOS installs without one, but keeps the offline fallback.
 *
 * Skipped while the Vite dev server is running: a worker sitting in front of
 * hot module reloads causes confusing, hard-to-attribute staleness.
 */
if ('serviceWorker' in navigator && ! document.querySelector('script[src*=":5173"], script[src*=":5174"]')) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {
            // An unregistered worker only costs installability, so fail quietly.
        });
    });
}
