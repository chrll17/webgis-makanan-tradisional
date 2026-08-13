import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        // allowedHosts: ['convent-rebound-sanction.ngrok-free.dev'], // untuk deploy ngrok
        // taskkill /F /IM ngrok.exe
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});


// import { defineConfig } from 'vite';
// import laravel from 'laravel-vite-plugin';

// export default defineConfig({
//     plugins: [
//         laravel({
//             input: ['resources/css/app.css', 'resources/js/app.js'],
//             refresh: true,
//         }),
//     ],
//     server: {
//         host: '0.0.0.0',
//         hmr: {
//             host: 'convent-rebound-sanction.ngrok-free.dev',
//             protocol: 'wss'
//         },
//         cors: true,
//     },
// });