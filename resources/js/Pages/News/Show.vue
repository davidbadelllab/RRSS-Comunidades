<script setup>
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import DialogModal from '@/Components/DialogModal.vue';
import { ref } from 'vue';

const props = defineProps({
    community: Object,
    news: Object,
    canEdit: Boolean,
    canDelete: Boolean,
    canPublish: Boolean
});

const deleteModal = ref(false);

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const confirmDelete = () => {
    deleteModal.value = true;
};

const deleteNews = () => {
    router.delete(route('communities.news.destroy', [props.community.id, props.news.id]), {
        onSuccess: () => {
            deleteModal.value = false;
        },
    });
};

const publish = () => {
    router.post(route('communities.news.publish', [props.community.id, props.news.id]));
};

const unpublish = () => {
    router.post(route('communities.news.unpublish', [props.community.id, props.news.id]));
};
</script>

<template>
    <AppLayout :title="news.title">
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ news.title }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ community.name }}
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    <Link v-if="canEdit"
                          :href="route('communities.news.edit', [community.id, news.id])"
                          class="inline-flex items-center px-4 py-2 bg-gray-100 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-200">
                        Editar
                    </Link>
                    <DangerButton v-if="canDelete" @click="confirmDelete">
                        Eliminar
                    </DangerButton>
                    <PrimaryButton v-if="canPublish && !news.is_published" @click="publish">
                        Publicar
                    </PrimaryButton>
                    <PrimaryButton v-if="canPublish && news.is_published" @click="unpublish">
                        Despublicar
                    </PrimaryButton>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6">
                        <!-- Autor y fecha -->
                        <div class="flex items-center mb-8">
                            <div v-if="news.author.profile_photo_url" class="flex-shrink-0">
                                <img :src="news.author.profile_photo_url"
                                     :alt="news.author.name"
                                     class="h-12 w-12 rounded-full object-cover">
                            </div>
                            <div v-else class="flex-shrink-0">
                                <div class="h-12 w-12 rounded-full bg-purple-100 flex items-center justify-center">
                                    <span class="text-lg font-medium text-purple-700">
                                        {{ news.author.name.charAt(0) }}
                                    </span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ news.author.name }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ formatDate(news.created_at) }}
                                </div>
                            </div>
                            <div v-if="news.is_published"
                                 class="ml-4 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Publicado
                            </div>
                            <div v-else
                                 class="ml-4 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                Borrador
                            </div>
                        </div>

                        <!-- Imagen -->
                        <div v-if="news.image_path" class="mb-8">
                            <img :src="`/storage/${news.image_path}`"
                                 :alt="news.title"
                                 class="w-full max-h-96 object-cover rounded-lg">
                        </div>

                        <!-- Contenido -->
                        <div class="prose max-w-none">
                            <p class="text-gray-700 whitespace-pre-wrap">{{ news.content }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de confirmación de eliminación -->
        <DialogModal :show="deleteModal" @close="deleteModal = false">
            <template #title>
                Eliminar Publicación
            </template>

            <template #content>
                ¿Estás seguro de que quieres eliminar esta publicación? Esta acción no se puede deshacer.
            </template>

            <template #footer>
                <button
                    type="button"
                    class="inline-flex justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2"
                    @click="deleteModal = false"
                >
                    Cancelar
                </button>
                <DangerButton
                    class="ml-3"
                    @click="deleteNews"
                >
                    Eliminar
                </DangerButton>
            </template>
        </DialogModal>
    </AppLayout>
</template>
