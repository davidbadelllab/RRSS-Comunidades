<template>
    <div class="bg-white shadow-xl sm:rounded-lg p-6 mb-8">
      <h3 class="text-lg font-medium text-gray-900 mb-4">Exportar Datos de Comunidad</h3>

      <div class="space-y-4">
        <!-- Selector de Comunidad -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Seleccionar Comunidad
          </label>
          <select
            v-model="selectedCommunity"
            class="w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500"
          >
            <option value="">Seleccione una comunidad</option>
            <option
              v-for="community in props.communities"
              :key="community.id"
              :value="community.id"
            >
              {{ community.name }}
            </option>
          </select>
        </div>

        <!-- Selector de Fechas -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Fecha Inicio
            </label>
            <input
              type="date"
              v-model="startDate"
              class="w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500"
            >
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Fecha Fin
            </label>
            <input
              type="date"
              v-model="endDate"
              class="w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500"
            >
          </div>
        </div>

        <!-- Mensaje de Error -->
        <div v-if="error" class="text-red-600 text-sm">
          {{ error }}
        </div>

        <!-- Botón de Exportar -->
        <div class="flex justify-end">
          <button
            @click="exportToExcel"
            :disabled="!canExport || isLoading"
            :class="[
              'px-4 py-2 rounded-md text-sm font-medium',
              canExport && !isLoading
                ? 'bg-purple-600 text-white hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500'
                : 'bg-gray-300 text-gray-500 cursor-not-allowed'
            ]"
          >
            <div class="flex items-center space-x-2">
              <svg
                v-if="isLoading"
                class="animate-spin h-4 w-4 text-white"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
              >
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
              </svg>
              <span>{{ isLoading ? 'Exportando...' : 'Exportar a Excel' }}</span>
            </div>
          </button>
        </div>
      </div>
    </div>
  </template>

  <script setup>
  import { ref, computed } from 'vue';
  import * as XLSX from 'xlsx';
  import { format } from 'date-fns';
  import { es } from 'date-fns/locale';
  import axios from 'axios';

  const props = defineProps({
    communities: {
      type: Array,
      default: () => []
    }
  });

  // Estado
  const selectedCommunity = ref('');
  const startDate = ref('');
  const endDate = ref('');
  const isLoading = ref(false);
  const error = ref('');

  // Computed
  const canExport = computed(() => {
    return selectedCommunity.value && startDate.value && endDate.value;
  });

  // Métodos
  const formatDateTime = (date) => {
    return format(new Date(date), 'PPpp', { locale: es });
  };

  const exportToExcel = async () => {
  if (!canExport.value) return;
  error.value = '';

  try {
    isLoading.value = true;

    // Usar la ruta correcta
    const response = await axios.post(route('export.community-data'), {
      communityId: selectedCommunity.value,
      startDate: startDate.value,
      endDate: endDate.value
    });

      if (!response.data.success) {
        throw new Error('Error al obtener los datos');
      }

      const data = response.data.data;

      // Preparar datos para Excel
      const excelData = data.map(item => ({
            'Usuario': item.user_name,
            'Fecha': formatDateTime(item.created_at),
            'Comentario': item.content,
            'URL de Imagen': item.image_url || ''
        }));

      // Crear libro de Excel
      const wb = XLSX.utils.book_new();
      const ws = XLSX.utils.json_to_sheet(excelData);

      // Ajustar anchos de columna
      const colWidths = [
    { wch: 20 }, // Usuario
    { wch: 25 }, // Fecha
    { wch: 50 }, // Comentario
    { wch: 50 }  // URL de Imagen
];
      ws['!cols'] = colWidths;

      // Añadir la hoja al libro
      const selectedCommunityName = props.communities.find(c => c.id === selectedCommunity.value)?.name;
      const fileName = `${selectedCommunityName}_${startDate.value}_${endDate.value}.xlsx`;

      XLSX.utils.book_append_sheet(wb, ws, 'Datos');
      XLSX.writeFile(wb, fileName);

    } catch (error) {
      console.error('Error al exportar:', error);
      error.value = 'Ocurrió un error al exportar los datos. Por favor, intente nuevamente.';
    } finally {
      isLoading.value = false;
    }
  };
  </script>
