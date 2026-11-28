<script setup>
// Mengimpor lifecycle dan referensi agar input dapat difokuskan secara programatis.
import { onMounted, ref } from 'vue';

// Membuat nilai input tersinkron dengan v-model komponen induk.
const model = defineModel({
    type: String,
    required: true,
});

// Menyimpan elemen input untuk autofocus dan pemanggilan focus dari induk.
const input = ref(null);

// Memberi fokus otomatis jika atribut autofocus dipasang pada input.
onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

// Membuka fungsi focus agar komponen induk dapat memfokuskan input.
defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <!-- Input teks reusable yang meneruskan atribut dan nilai v-model. -->
    <input
        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        v-model="model"
        ref="input"
    />
</template>
