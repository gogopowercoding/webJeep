import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // ─── JS ─────────────────────────────────
                'resources/js/app.js',

                // ─── CSS global (semua halaman) ──────────
                'resources/css/app.css',

                // ─── CSS per-halaman ─────────────────────
                'resources/css/home.css',
                'resources/css/jeep.css',
                'resources/css/kontak.css',
                'resources/css/detailjeep.css',
                'resources/css/trip.css',       
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});