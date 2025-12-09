<script setup>
import { ref, computed, onMounted } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import CreateNewsModal from '@/Components/CreateNewsModal.vue';
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { XMarkIcon, HeartIcon, ChatBubbleLeftIcon, ArrowPathIcon, ShareIcon } from '@heroicons/vue/24/outline';
import { HeartIcon as HeartIconSolid } from '@heroicons/vue/24/solid';
import axios from '@/utils/api';
import ReactionButton from '@/Components/ReactionButton.vue';

const props = defineProps({
    news: Object,
    communityUsers: {
        type: Array,
        default: () => []
    },
    userCommunity: {
        type: Object,
        required: true
    }
});


// Referencias para el modal
const isImageModalOpen = ref(false);
const selectedImage = ref('');
const selectedImageAlt = ref('');

// Funciones para el modal
const openImageModal = (imagePath, imageAlt) => {
    selectedImage.value = `/storage/${imagePath}`;
    selectedImageAlt.value = imageAlt;
    isImageModalOpen.value = true;
};

const closeImageModal = () => {
    isImageModalOpen.value = false;
    selectedImage.value = '';
    selectedImageAlt.value = '';
};


// Estados
const isModalOpen = ref(false);
const isCommentModalOpen = ref(false);
const selectedNews = ref(null);
const newComment = ref('');
const comments = ref([]);
const showMentionsDropdown = ref(false);
const mentionSearch = ref('');
const lastCursorPosition = ref(0);

const searchQuery = ref('');

// Funciones de formato
const formatDate = (date) => {
    const now = new Date();
    const postDate = new Date(date);
    const diff = now - postDate;
    const seconds = Math.floor(diff / 1000);
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);

    if (days > 7) {
        return postDate.toLocaleDateString('es-ES', {
            day: 'numeric',
            month: 'short'
        });
    } else if (days > 0) {
        return `${days}d`;
    } else if (hours > 0) {
        return `${hours}h`;
    } else if (minutes > 0) {
        return `${minutes}m`;
    } else {
        return 'ahora';
    }
};

// Manejo de comentarios
const openCommentModal = (news) => {
    selectedNews.value = news;
    isCommentModalOpen.value = true;
    loadComments(news.id);
};

const closeCommentModal = () => {
    isCommentModalOpen.value = false;
    newComment.value = '';
    selectedNews.value = null;
    showMentionsDropdown.value = false;
};

const loadComments = async (newsId) => {
    try {
        const response = await axios.get(`/news/${newsId}/comments`);
        comments.value = response.data.comments;
    } catch (error) {
        console.error('Error al cargar comentarios:', error);
    }
};

const handleCommentInput = (event) => {
    const text = event.target.value;
    const cursorPosition = event.target.selectionStart;
    lastCursorPosition.value = cursorPosition;

    const lastAtSymbol = text.lastIndexOf('@', cursorPosition);
    if (lastAtSymbol !== -1) {
        const textAfterAt = text.slice(lastAtSymbol + 1, cursorPosition);
        if (!textAfterAt.includes(' ')) {
            mentionSearch.value = textAfterAt;
            showMentionsDropdown.value = true;
            return;
        }
    }
    showMentionsDropdown.value = false;
};

const selectUser = (user) => {
    const text = newComment.value;
    const beforeMention = text.slice(0, text.lastIndexOf('@'));
    const afterMention = text.slice(lastCursorPosition.value);
    newComment.value = `${beforeMention}@${user.name} ${afterMention}`;
    showMentionsDropdown.value = false;
};

const submitComment = async () => {
    if (!newComment.value.trim() || !selectedNews.value) return;

    try {
        const response = await axios.post(`/news/${selectedNews.value.id}/comments`, {
            content: newComment.value
        });

        if (response.data.success) {
            comments.value = [...comments.value, response.data.comment];
            newComment.value = '';
            if (window.$toast) {
                window.$toast.success('Comentario publicado exitosamente');
            }
        }
    } catch (error) {
        console.error('Error al publicar comentario:', error);
        if (window.$toast) {
            window.$toast.error('Error al publicar el comentario');
        }
    }
};

// Reemplaza el toggleLike por handleReaction
const handleReaction = async (itemId, emoji) => {
    try {
        const response = await axios.post(`/news/${itemId}/react`, {
            emoji_type: emoji
        });

        if (response.data.success) {
            // Actualizar las reacciones en el estado local
            props.news.data = props.news.data.map(item => {
                if (item.id === itemId) {
                    // Asegúrate de que las reacciones existentes se mantengan
                    return {
                        ...item,
                        reactions_summary: response.data.reactions_summary // Debería contener todas las reacciones actualizadas
                    };
                }
                return item;
            });
        }
    } catch (error) {
        console.error('Error al reaccionar:', error);
        if (window.$toast) {
            window.$toast.error('Error al procesar la reacción');
        }
    }
};



// Computed properties
const filteredUsers = computed(() => {
    if (!mentionSearch.value) return [];
    return props.communityUsers.filter(user =>
        user.name.toLowerCase().includes(mentionSearch.value.toLowerCase())
    );
});
</script>

<template>
    <AppLayout title="Todas las Novedades">
        <div class="min-h-screen bg-gray-50">
            <div class="container mx-auto py-6 px-4 max-w-3xl">
                <!-- Barra de búsqueda -->
                <div class="mb-6 sticky top-0 z-10 bg-gray-50 pt-2">
                    <div class="relative">
                        <input v-model="searchQuery" type="text" placeholder="Buscar novedades..."
                            class="w-full bg-white rounded-full pl-12 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-200">
                        <svg class="w-5 h-5 text-gray-400 absolute left-4 top-3.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Card de creación de noticia -->
                <div class="bg-white rounded-xl shadow-sm mb-4">
                    <div class="p-4">
                        <div class="flex items-center space-x-4">
                            <img :src="$page.props.auth.user.profile_photo_url" :alt="$page.props.auth.user.name"
                                class="w-12 h-12 rounded-full border border-gray-200">
                            <div class="flex-1">
                                <button @click="isModalOpen = true"
                                    class="w-full text-left px-4 py-2 bg-gray-50 rounded-full text-gray-500 hover:bg-gray-100 transition-colors">
                                    ¿Qué está sucediendo?
                                </button>
                            </div>
                        </div>
                        <div class="flex justify-between items-center mt-4">
                            <div class="flex space-x-4 text-blue-500">
                                <button class="hover:bg-blue-50 p-2 rounded-full transition-colors">

                                </button>
                            </div>
                            <button @click="isModalOpen = true"
                                class="px-4 py-2 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition-colors">
                                Publicar
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Lista de noticias -->
                <div class="space-y-6">
                    <div v-for="item in news.data" :key="item.id"
                        class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-all duration-300">
                        <div class="flex gap-4">
                            <!-- Avatar del autor -->
                            <div class="flex-shrink-0">
                                <img :src="item.author.profile_photo_url" :alt="item.author.name"
                                    class="w-12 h-12 rounded-full ring-2 ring-gray-50 hover:ring-blue-100 transition-all">
                            </div>

                            <!-- Contenido principal -->
                            <div class="flex-1 min-w-0">
                                <!-- Header: Autor, Tiempo y Comunidad -->
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-gray-900 hover:text-blue-600 transition-colors">
                                            {{ item.author.name }}
                                        </span>
                                        <span class="text-gray-400">·</span>
                                        <span class="text-gray-500 text-sm">
                                            {{ formatDate(item.created_at) }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-sm text-blue-600 hover:text-blue-700 transition-colors">
                                            {{ item.community.name }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Contenido del post -->
                                <div class="mt-4 space-y-3">
                                    <h3 class="font-bold text-gray-900 text-lg">{{ item.title }}</h3>
                                    <p class="text-gray-600 leading-relaxed">{{ item.content }}</p>
                                </div>

                                <!-- Imagen -->
                                <div v-if="item.image_path"
                                    class="mt-4 rounded-xl overflow-hidden bg-gray-50 cursor-pointer"
                                    @click="openImageModal(item.image_path, item.title)">
                                    <img :src="`/storage/${item.image_path}`" :alt="item.title"
                                        class="w-full h-[300px] object-cover hover:scale-105 transition-transform duration-500">
                                </div>

                                <!-- Modal de imagen -->
                                <TransitionRoot appear :show="isImageModalOpen" as="template">
                                    <Dialog as="div" @close="closeImageModal" class="relative z-50">
                                        <!-- Overlay -->
                                        <TransitionChild enter="ease-out duration-300" enter-from="opacity-0"
                                            enter-to="opacity-100" leave="ease-in duration-200" leave-from="opacity-100"
                                            leave-to="opacity-0">
                                            <div class="fixed inset-0 bg-black bg-opacity-80" />
                                        </TransitionChild>

                                        <!-- Modal -->
                                        <div class="fixed inset-0 overflow-y-auto">
                                            <div class="flex min-h-full items-center justify-center p-4">
                                                <TransitionChild enter="ease-out duration-300"
                                                    enter-from="opacity-0 scale-95" enter-to="opacity-100 scale-100"
                                                    leave="ease-in duration-200" leave-from="opacity-100 scale-100"
                                                    leave-to="opacity-0 scale-95">
                                                    <DialogPanel class="relative">
                                                        <!-- Botón cerrar -->
                                                        <button @click="closeImageModal"
                                                            class="absolute top-4 right-4 text-white hover:text-gray-300 z-10">
                                                            <XMarkIcon class="h-6 w-6" />
                                                        </button>

                                                        <!-- Imagen -->
                                                        <img :src="selectedImage" :alt="selectedImageAlt"
                                                            class="max-h-[80vh] max-w-[90vw] object-contain rounded-lg">
                                                    </DialogPanel>
                                                </TransitionChild>
                                            </div>
                                        </div>
                                    </Dialog>
                                </TransitionRoot>

                                <!-- Separador -->
                                <div class="h-px bg-gray-100 my-4"></div>

                                <!-- Footer con acciones -->
                                <div class="flex items-center justify-between">
                                    <button @click="openCommentModal(item)" class="flex items-center gap-2 px-4 py-2 rounded-full hover:bg-gray-50
                                   text-gray-500 hover:text-blue-600 transition-all group">
                                        <ChatBubbleLeftIcon
                                            class="w-5 h-5 group-hover:scale-110 transition-transform" />
                                        <span class="text-sm font-medium">{{ item.comments_count || 0 }}</span>
                                    </button>

                                    <ReactionButton :item-id="item.id" :initial-reactions="item.reactions_summary || {}"
                                        @reaction="handleReaction"
                                        class="px-4 py-2 rounded-full hover:bg-gray-50 transition-colors" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de creación -->
        <CreateNewsModal
            :show="isModalOpen"
            :community-id="userCommunity.id"
            @close="isModalOpen = false"
        />

        <!-- Modal de comentarios -->
        <TransitionRoot appear :show="isCommentModalOpen" as="template">
            <Dialog as="div" @close="closeCommentModal" class="relative z-50">
                <TransitionChild enter="duration-300 ease-out" enter-from="opacity-0" enter-to="opacity-100"
                    leave="duration-200 ease-in" leave-from="opacity-100" leave-to="opacity-0">
                    <div class="fixed inset-0 bg-black bg-opacity-25" />
                </TransitionChild>

                <div class="fixed inset-0 overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        <TransitionChild enter="duration-300 ease-out" enter-from="opacity-0 scale-95"
                            enter-to="opacity-100 scale-100" leave="duration-200 ease-in"
                            leave-from="opacity-100 scale-100" leave-to="opacity-0 scale-95">
                            <DialogPanel
                                class="w-full max-w-md transform overflow-hidden rounded-2xl bg-white p-6 shadow-xl transition-all">
                                <div class="relative">
                                    <DialogTitle as="h3" class="text-lg font-medium text-gray-900">
                                        Comentarios
                                    </DialogTitle>
                                    <button @click="closeCommentModal"
                                        class="absolute top-0 right-0 text-gray-400 hover:text-gray-500">
                                        <XMarkIcon class="h-6 w-6" />
                                    </button>
                                </div>

                                <!-- Lista de comentarios -->
                                <div class="mt-4 space-y-4 max-h-96 overflow-y-auto">
                                    <div v-for="comment in comments" :key="comment.id"
                                        class="flex space-x-3 p-3 hover:bg-gray-50 rounded-lg">
                                        <img :src="comment.author.profile_photo_url" :alt="comment.author.name"
                                            class="w-8 h-8 rounded-full">
                                        <div class="flex-1">
                                            <div class="flex items-center">
                                                <span class="font-medium text-gray-900">{{ comment.author.name }}</span>
                                                <span class="mx-1 text-gray-500">·</span>
                                                <span class="text-gray-500 text-sm">{{ formatDate(comment.created_at)
                                                    }}</span>
                                            </div>
                                            <p class="text-gray-600 mt-1">{{ comment.content }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Área de nuevo comentario -->
                                <div class="mt-4">
                                    <div class="relative">
                                        <textarea v-model="newComment"
                                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 resize-none"
                                            rows="3" placeholder="Escribe un comentario..."
                                            @input="handleCommentInput"></textarea>

                                        <!-- Dropdown de menciones -->
                                        <div v-if="showMentionsDropdown && filteredUsers.length > 0"
                                            class="absolute z-10 mt-1 w-full bg-white rounded-md shadow-lg max-h-60 overflow-auto border border-gray-200">
                                            <div v-for="user in filteredUsers" :key="user.id" @click="selectUser(user)"
                                                class="px-4 py-2 hover:bg-gray-100 cursor-pointer flex items-center space-x-2">
                                                <img :src="user.profile_photo_url" :alt="user.name"
                                                    class="w-6 h-6 rounded-full">
                                                <span class="text-gray-900">{{ user.name }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4 flex justify-between items-center">
                                        <div class="text-sm text-gray-500">
                                            Menciona a alguien usando @
                                        </div>
                                        <button @click="submitComment" :disabled="!newComment.trim()"
                                            class="inline-flex justify-center rounded-full px-4 py-2 text-sm font-medium text-white bg-blue-500 hover:bg-blue-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                            Comentar
                                        </button>
                                    </div>
                                </div>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </Dialog>
        </TransitionRoot>
    </AppLayout>
</template>

<style scoped>
.container {
    max-width: 1200px;
}

.hover\:shadow-md:hover {
    transition: all 0.3s ease;
}

/* Estilizado del scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: transparent;
}

::-webkit-scrollbar-thumb {
    background-color: rgba(0, 0, 0, 0.2);
    border-radius: 20px;
}

/* Transiciones suaves */
.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 150ms;
}

/* Animaciones para los botones de interacción */
.group:hover svg {
    transform: scale(1.1);
    transition: transform 0.15s ease-in-out;
}

/* Estilo para los nombres de usuario mencionados */
.mention {
    color: #1d9bf0;
    font-weight: 500;
}

/* Estilo para imágenes en hover */
.news-image {
    transition: transform 0.3s ease;
}

.news-image:hover {
    transform: scale(1.02);
}

.emoji-picker {
    transition: all 0.2s ease;
}

.emoji-picker button {
    transition: transform 0.1s ease;
}

.emoji-picker button:hover {
    transform: scale(1.1);
}



@keyframes fadeIn {
    to {
        opacity: 1;
    }
}
</style>
