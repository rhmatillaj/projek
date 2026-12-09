import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/games.css',
                'resources/js/games/kenali-benda.js',
                'resources/js/games/mengenal-warna.js',
                'resources/js/games/rutinitas-sehari-hari.js',
                'resources/js/games/cocokkan-gambar.js',
                'resources/js/games/ayo-duduk.js',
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
