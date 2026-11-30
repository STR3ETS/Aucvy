import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            // De home (ontwerp D) heeft een eigen stylesheet en script: los van de rest van de site.
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/css/home-d.css', 'resources/js/home-d.js', 'resources/css/brandbook.css'],
            refresh: true,
            // Manrope laadt via de Google Fonts-link in de layout, exact zoals
            // aucvy-home.html doet. Google serveert het variabele font; een
            // self-host-pakket levert statische instanties die dikker renderen.
            fonts: false,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
