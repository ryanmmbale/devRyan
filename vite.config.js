import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import { defineConfig, lazyPlugins } from 'vite-plus';

/**
 * Every typeface the project downloads, and the weights of each.
 *
 * This decides what is fetched; resources/css/app.css decides where each one
 * is used, via the --font-* tokens. Changing a family means editing both —
 * nothing else anywhere names a font.
 *
 * --font-mono is deliberately absent: code falls back to system monospace
 * rather than costing a download.
 */
const typefaces = {
    'Inter': [400, 500, 600],          // --font-sans    body, UI
    'Anton': [400],                    // --font-display headlines
    'Pinyon Script': [400],            // --font-script  accent words
    'Fraunces': [500, 600],            // --font-label   eyebrows, meta
};

export default defineConfig({
    plugins: lazyPlugins(() => [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/site.js',
                'resources/js/passkeys.js',
            ],
            refresh: true,
            fonts: Object.entries(typefaces).map(([family, weights]) => bunny(family, { weights })),
        }),
        tailwindcss(),
    ]),
    server: {
        cors: true,
        watch: {
            ignored: [
                '**/.agents/**',
                '**/.claude/**',
                '**/.cursor/**',
                '**/.junie/**',
                '**/storage/framework/views/**',
                '**/vendor/**',
            ],
        },
    },
});
