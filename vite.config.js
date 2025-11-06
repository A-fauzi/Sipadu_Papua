import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    server: {
        // SOLUSI UNTUK ERROR ENOSPC
        watch: {
            // Abaikan folder vendor dan node_modules agar tidak membebani file watcher OS
            ignored: [
                '**/vendor/**', 
                '**/node_modules/**'
            ],
        },
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
