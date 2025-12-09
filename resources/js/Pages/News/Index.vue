<template>
    <AppLayout :title="`${community.name} - Novedades`">
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Novedades de {{ community.name }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Mantente al día con las últimas actualizaciones
                    </p>
                </div>
                <div v-if="canCreateNews">
                    <Link :href="route('communities.news.create', { community: community.id })">
                        <PrimaryButton>
                            Nueva Publicación
                        </PrimaryButton>
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Lista de Noticias -->
                <div class="space-y-8">
                    <div v-for="item in news.data" :key="item.id"
                         class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <!-- Encabezado de la Noticia -->
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center">
                                    <!-- Foto del Autor -->
                                    <div v-if="item.author.profile_photo_url" class="flex-shrink-0">
                                        <img :src="item.author.profile_photo_url"
                                             :alt="item.author.name"
                                             class="h-10 w-10 rounded-full object-cover">
                                    </div>
                                    <div v-else class="flex-shrink-0">
                                        <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                                            <span class="text-sm font-medium text-purple-700">
                                                {{ item.author.name.charAt(0) }}
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Nombre y Fecha del Autor -->
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ item.author.name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ formatDate(item.created_at) }}
                                        </div>
                                    </div>
                                </div>
                                <!-- Estado de la Noticia -->
                                <div v-if="item.is_published"
                                     class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Publicado
                                </div>
                                <div v-else
                                     class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Borrador
                                </div>
                            </div>

                            <!-- Contenido de la Noticia -->
                            <Link :href="route('communities.news.show', { community: community.id, news: item.id })"
                                  class="block group">
                                <h3 class="text-xl font-semibold text-gray-900 group-hover:text-gray-600">
                                    {{ item.title }}
                                </h3>
                                <!-- Imagen de la Noticia -->
                                <div v-if="item.image_path" class="mt-4">
                                    <img :src="`/storage/${item.image_path}`"
                                         :alt="item.title"
                                         class="w-full h-64 object-cover rounded-lg">
                                </div>
                                <!-- Resumen de la Noticia -->
                                <p class="mt-3 text-base text-gray-500 line-clamp-3">
                                    {{ item.content }}
                                </p>
                                <!-- Enlace para Leer Más -->
                                <div class="mt-4 flex items-center text-sm text-gray-500">
                                    <span class="hover:text-gray-700">Leer más →</span>
                                </div>
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Paginación -->
                <div v-if="news.data.length" class="mt-6">
                    <template v-for="(link, key) in news.links" :key="key">
                        <Link v-if="link.url"
                              :href="link.url"
                              class="relative inline-flex items-center px-4 py-2 border text-sm font-medium"
                              :class="[
                                  link.active
                                      ? 'z-10 bg-purple-50 border-purple-500 text-purple-600'
                                      : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'
                              ]"
                              >{{ link.label.replace(/&laquo;|&raquo;/g, '') }}</Link>
                    </template>
                </div>

                <!-- Estado Vacío -->
                <div v-else class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No hay novedades</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Sé el primero en crear una publicación para esta comunidad.
                    </p>
                    <div v-if="canCreateNews" class="mt-6">
                        <Link :href="route('communities.news.create', { community: community.id })">
                            <PrimaryButton>
                                Nueva Publicación
                            </PrimaryButton>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    community: {
        type: Object,
        required: true
    },
    news: {
        type: Object,
        required: true
    },
    canCreateNews: {
        type: Boolean,
        default: false
    }
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};
</script>
