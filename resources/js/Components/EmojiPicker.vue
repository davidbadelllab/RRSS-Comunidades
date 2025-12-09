<script setup>
import { ref } from 'vue';
import { onClickOutside } from '@vueuse/core';
import emojis from '../../../data/emojis';

const emit = defineEmits(['select', 'click-outside']);
const pickerRef = ref(null);

onClickOutside(pickerRef, () => emit('click-outside'));
</script>

<template>
    <div
        ref="pickerRef"
        class="emoji-picker bg-white border border-gray-200 rounded-xl shadow-lg p-4 w-64 max-h-64 overflow-y-auto"
    >
        <div class="grid grid-cols-8 gap-1">
            <button
                v-for="emoji in emojis"
                :key="emoji"
                @click="$emit('select', emoji)"
                class="emoji-button p-2 hover:bg-gray-100 rounded-lg text-lg transition-transform transform hover:scale-125 focus:outline-none"
            >
                {{ emoji }}
            </button>
        </div>
    </div>
</template>

<style scoped>
.emoji-picker {
    scrollbar-width: thin; /* Para navegadores que soportan scrollbar-width */
    scrollbar-color: #cbd5e0 #f3f4f6; /* Color del scrollbar */
}

.emoji-picker::-webkit-scrollbar {
    width: 6px; /* Ancho del scrollbar */
}

.emoji-picker::-webkit-scrollbar-track {
    background: #f3f4f6; /* Color de fondo del track */
    border-radius: 4px;
}

.emoji-picker::-webkit-scrollbar-thumb {
    background: #cbd5e0; /* Color del thumb */
    border-radius: 4px;
}

.emoji-button {
    transition: transform 0.1s ease, background-color 0.2s ease;
}

.emoji-button:hover {
    background-color: #f3f4f6; /* Color de fondo al hacer hover */
}

.emoji-button:active {
    transform: scale(0.9); /* Efecto de escala al hacer clic */
}
</style>
