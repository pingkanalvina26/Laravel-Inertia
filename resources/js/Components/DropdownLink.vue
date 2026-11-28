<script setup>
// Mengimpor tautan Inertia untuk navigasi tanpa memuat ulang seluruh halaman.
import { Link } from '@inertiajs/vue3';

// Menerima alamat tujuan navigasi dari komponen induk.
defineProps({
    href: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <!-- Membungkus isi slot dengan tautan yang memiliki gaya dropdown. -->
    <Link
        :href="href"
        class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 transition duration-150 ease-in-out hover:bg-gray-100 focus:bg-gray-100 focus:outline-none"
    >
        <slot />
    </Link>
</template>
