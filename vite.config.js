import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css',
                'resources/css/profile.css', 
                'resources/css/createaddresses.css',
                'resources/css/editaddresses.css',
                'resources/css/cart.css',
                'resources/css/minhas-compras.css',
                'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
