import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

// Menghubungkan Vite dengan Laravel dan mengaktifkan transformasi komponen Vue.
export default defineConfig({
    // Menentukan entry point frontend dan plugin untuk hot reload Laravel.
    plugins: [
        laravel({
            input: 'resources/js/app.js',
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
});
