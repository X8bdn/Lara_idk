import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
// import tailwindcss from '@tailwindcss/vite'; // disabled: Tailwind + daisyUI come from the CDN (see layout.blade.php)

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/scss/reset.scss', 'resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        // tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
