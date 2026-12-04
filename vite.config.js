import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    server: {
        host: '0.0.0.0', // Izinkan akses dari semua network
        hmr: {
            host: ' https://joan-uniramous-singingly.ngrok-free.dev', // Ganti dengan link ngrok
            protocol: 'wss', // Wajib pakai wss (WebSocket Secure) untuk HTTPS ngrok
        },
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});