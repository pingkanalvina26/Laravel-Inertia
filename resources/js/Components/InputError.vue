<script setup>
// Menerima pesan validasi yang akan ditampilkan di bawah field formulir.
defineProps({
    message: {
        type: String,
    },
});
</script>

<template>
    <!-- Menyembunyikan pesan ketika tidak ada error dan menampilkannya saat tersedia. -->
    <div v-show="message">
        <p class="text-sm text-red-600">
            {{ message }}
        </p>
    </div>
</template>
