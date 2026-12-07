import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            // Fonts are downloaded at build time and self-hosted (no runtime CDN request).
            fonts: [
                bunny('Instrument Sans', { weights: [400, 500, 600, 700], optimizedFallbacks: false }),
                bunny('Instrument Serif', { weights: [400], styles: ['normal', 'italic'], optimizedFallbacks: false }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
