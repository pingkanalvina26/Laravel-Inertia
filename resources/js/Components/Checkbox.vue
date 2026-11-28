<script setup>
// Menghitung nilai checkbox dan mengirim perubahan nilainya ke komponen induk.
import { computed } from 'vue';

// Mendefinisikan event dan properti agar checkbox dapat dipakai dengan v-model.
const emit = defineEmits(['update:checked']);

const props = defineProps({
    checked: {
        type: [Array, Boolean],
        required: true,
    },
    value: {
        default: null,
    },
});

// Menjembatani properti checked dengan event update:checked untuk v-model.
const proxyChecked = computed({
    get() {
        return props.checked;
    },

    set(val) {
        emit('update:checked', val);
    },
});
</script>

<template>
    <input
        type="checkbox"
        :value="value"
        v-model="proxyChecked"
        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
    />
</template>
