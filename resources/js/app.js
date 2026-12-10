/**
 * Flux resolves the `system` appearance once, on load. Without this, switching
 * the OS between light and dark leaves an open tab on the stale appearance
 * until it reloads. Only applies while the viewer is actually on `system` — an
 * explicit light or dark choice is stored, and must win over the OS.
 *
 * Lives here rather than in site.js so the admin follows along too.
 */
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
