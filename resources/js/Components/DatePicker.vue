<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    start: {
        type: Date,
        required: true
    },
    end: {
        type: Date,
        required: true
    }
});

const emit = defineEmits(['update:start', 'update:end']);

const date = ref({
    from: props.start,
    to: props.end
});

// Observar cambios en el rango de fechas
watch(() => date.value, (newDate) => {
    if (newDate.from) {
        emit('update:start', newDate.from);
    }
    if (newDate.to) {
        emit('update:end', newDate.to);
    }
}, { deep: true });

// Rangos predefinidos
const presets = [
    {
        name: 'Hoy',
        dates: () => ({
            from: new Date(),
            to: new Date()
        })
    },
    {
        name: 'Últimos 7 días',
        dates: () => ({
            from: new Date(Date.now() - 7 * 24 * 60 * 60 * 1000),
            to: new Date()
        })
    },
    {
        name: 'Últimos 30 días',
        dates: () => ({
            from: new Date(Date.now() - 30 * 24 * 60 * 60 * 1000),
            to: new Date()
        })
    },
    {
        name: 'Este mes',
        dates: () => {
            const now = new Date();
            return {
                from: new Date(now.getFullYear(), now.getMonth(), 1),
                to: new Date(now.getFullYear(), now.getMonth() + 1, 0)
            };
        }
    }
];

const selectPreset = (preset) => {
    const { from, to } = preset.dates();
    date.value = { from, to };
};

const formatDateForInput = (date) => {
    if (!date) return '';
    const d = new Date(date);
    return d.toISOString().split('T')[0];
};
</script>

<template>
    <div class="bg-white p-4 rounded-lg shadow">
        <!-- Etiqueta del rango de fechas -->
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-700">Seleccionar rango de fechas</h3>
        </div>

        <!-- Contenedor de inputs -->
        <div class="flex gap-4 mb-4">
            <!-- Input Desde -->
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Desde
                </label>
                <input
                    type="date"
                    :value="formatDateForInput(date.from)"
                    @input="e => date.from = e.target.value"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                />
            </div>

            <!-- Input Hasta -->
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Hasta
                </label>
                <input
                    type="date"
                    :value="formatDateForInput(date.to)"
                    @input="e => date.to = e.target.value"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                />
            </div>
        </div>

        <!-- Botones de presets -->
        <div class="flex flex-wrap gap-2">
            <button
                v-for="preset in presets"
                :key="preset.name"
                @click="selectPreset(preset)"
                class="px-3 py-1 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                {{ preset.name }}
            </button>
        </div>
    </div>
</template>

<style scoped>
input[type="date"] {
    min-height: 38px;
}
</style>
