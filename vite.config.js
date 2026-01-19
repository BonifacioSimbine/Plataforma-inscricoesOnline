import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/style.css', 'resources/css/admin.css',
                'resources/css/dashboard.css',
                'resources/css/candidato.css',
                'resources/css/register.css'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
