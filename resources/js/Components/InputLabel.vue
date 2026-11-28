<script setup>
// Menerima teks label opsional; isi slot digunakan jika value tidak diberikan.
defineProps({
    value: {
        type: String,
    },
});
</script>

<template>
    <!-- Menghubungkan label visual dengan field yang dibungkus atau dituju. -->
    <label class="block text-sm font-medium text-gray-700">
        <span v-if="value">{{ value }}</span>
        <span v-else><slot /></span>
    </label>
</template>
