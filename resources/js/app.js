import '../css/app.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

// Menggunakan nama aplikasi dari environment, dengan Laravel sebagai nilai cadangan.
const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

// Menginisialisasi Inertia, memetakan halaman Vue, dan mengatur judul serta indikator progres.
createInertiaApp({
    // Menambahkan nama aplikasi pada judul setiap halaman.
    title: (title) => `${title} - ${appName}`,
    // Memuat komponen halaman Vue sesuai nama halaman yang dikirim Laravel.
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    // Membuat aplikasi Vue dan memasang plugin Inertia serta Ziggy pada elemen root.
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .mount(el);
    },
    // Menentukan warna indikator progres saat navigasi Inertia berlangsung.
    progress: {
        color: '#4B5563',
    },
});
