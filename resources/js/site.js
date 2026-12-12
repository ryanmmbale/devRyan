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
 * The bottom bar shrinks while you scroll down and returns when you scroll up,
 * so the content gets the screen while reading and the navigation is a flick
 * away. Reads scroll position inside requestAnimationFrame and never writes
 * layout from the listener itself, which is what keeps it off the main thread's
 * critical path.
 */
function bottomNav() {
    return {
        compact: false,
        lastY: 0,
        ticking: false,

        init() {
            this.lastY = window.scrollY;

            this.onScroll = () => {
                if (this.ticking) {
                    return;
                }

                this.ticking = true;

                requestAnimationFrame(() => {
                    const y = window.scrollY;
                    const delta = y - this.lastY;

                    // Near the top it is always open; a few pixels of jitter
                    // should not flip it back and forth.
                    if (y < 80) {
                        this.compact = false;
                    } else if (delta > 6) {
                        this.compact = true;
                    } else if (delta < -6) {
                        this.compact = false;
                    }

                    this.lastY = y;
                    this.ticking = false;
                });
            };

            window.addEventListener('scroll', this.onScroll, { passive: true });
        },

        destroy() {
            window.removeEventListener('scroll', this.onScroll);
        },
    };
}

/**
 * Sections ease in as they come into view. Deliberately not a scroll hijack:
 * the page keeps the browser's own momentum and the scrollbar keeps telling
 * the truth — only the arrival of each section is animated.
 *
 * Anything already on screen at load is revealed immediately, so the first
 * paint is never blank.
 */
function revealOnScroll() {
    const targets = document.querySelectorAll('[data-reveal]:not([data-revealed])');

    if (!targets.length) {
        return;
    }

    if (!('IntersectionObserver' in window) ||
        window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        targets.forEach((el) => el.setAttribute('data-revealed', ''));

        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.setAttribute('data-revealed', '');
                observer.unobserve(entry.target);
            }
        });
    }, { rootMargin: '0px 0px -12% 0px', threshold: 0.05 });

    targets.forEach((el) => observer.observe(el));
}

document.addEventListener('alpine:init', () => {
    window.Alpine.data('bottomNav', bottomNav);
});

function boot() {
    bootSplashCursors();
    revealOnScroll();
}

document.addEventListener('DOMContentLoaded', boot);
document.addEventListener('livewire:navigated', boot);
