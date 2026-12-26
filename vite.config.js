import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Public site: original design system + Framer Motion layer.
                // Deliberately Tailwind-free so preflight never touches styles.css.
                'resources/css/site.css',
                'resources/js/site.js',
                // Super admin panel: Tailwind v4 + Alpine-free vanilla controls.
                'resources/css/admin.css',
                'resources/js/admin.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**', '**/public/assets/**', '**/legacy/**'],
        },
    },
});
