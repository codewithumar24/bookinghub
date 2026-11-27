import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

// OPTIONAL. Only needed if you compile assets instead of using the CDN.
export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
