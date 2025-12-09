<script setup>
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { XMarkIcon, PhotoIcon, FaceSmileIcon } from '@heroicons/vue/24/outline';
import EmojiPicker from '../Components/EmojiPicker.vue';
import axios from '../utils/api';

const props = defineProps({
    show: Boolean,
    communityId: {
        type: Number,
        required: true
    }
});

const emit = defineEmits(['close']);

const selectedImage = ref(null);
const imagePreview = ref(null);
const imageInput = ref(null);
const newsContent = ref('');
const newsTitle = ref(''); // New ref for title
const showEmojiPicker = ref(false);
const isPublishing = ref(false);

const handleImageSelect = (event) => {
    const file = event.target.files[0];
    if (file) {
        selectedImage.value = file;
        imagePreview.value = URL.createObjectURL(file);
    }
};

const removeImage = () => {
    selectedImage.value = null;
    imagePreview.value = null;
    if (imageInput.value) {
        imageInput.value.value = '';
    }
};

const openImagePicker = () => {
    imageInput.value?.click();
};

const handleEmojiSelect = (emoji) => {
    newsContent.value += emoji;
    showEmojiPicker.value = false;
};

const publishNews = async () => {
    if ((!newsContent.value.trim() && !selectedImage.value) || !newsTitle.value.trim()) {
        console.log('Falta título o contenido');
        return;
    }

    isPublishing.value = true;
    console.log('Iniciando publicación...');

    try {
        const formData = new FormData();
        formData.append('content', newsContent.value);
        formData.append('title', newsTitle.value);
        formData.append('community_id', props.communityId);

        if (selectedImage.value) {
            formData.append('image', selectedImage.value);
            console.log('Imagen adjuntada:', selectedImage.value.name);
        }

        console.log('Enviando datos al servidor...');
        const response = await axios.post('/news', formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            }
        });

        console.log('Respuesta del servidor:', response.data);

        if (response.data.success) {
            // Limpiar formulario
            newsContent.value = '';
            newsTitle.value = '';
            removeImage();
            emit('close');

            if (window.$toast) {
                window.$toast.success('Noticia publicada exitosamente');
            }
        }

    } catch (error) {
        console.error('Error detallado:', error);
        console.error('Respuesta del servidor:', error.response?.data);

        if (window.$toast) {
            window.$toast.error(error.response?.data?.message || 'Error al publicar la noticia');
        }
    } finally {
        isPublishing.value = false;
    }
};
</script>

<template>
    <Teleport to="body">
        <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <!-- Overlay -->
            <div class="absolute inset-0 bg-black/60 transition-opacity" @click="emit('close')"></div>

            <!-- Modal Content -->
            <div class="relative w-full max-w-[600px] transform overflow-hidden rounded-2xl bg-white text-black shadow-xl transition-all">
                <!-- Header -->
                <div class="flex items-center justify-between p-4 border-b border-gray-700">
                    <button @click="emit('close')" class="rounded-full p-2 hover:bg-white/10 transition-colors">
                        <XMarkIcon class="h-5 w-5" />
                    </button>
                </div>

                <!-- Content Area -->
                <div class="p-4">
                    <div class="flex gap-3">
                        <div class="flex-shrink-0">
                            <img :src="$page.props.auth.user.profile_photo_url" :alt="$page.props.auth.user.name"
                                class="w-12 h-12 rounded-full border border-gray-200">
                        </div>
                        <div class="flex-grow">
                            <!-- Title Input -->
                            <input
                                v-model="newsTitle"
                                type="text"
                                class="w-full mb-3 px-3 py-2 border border-gray-300 rounded-lg text-lg text-black placeholder-gray-500 focus:outline-none focus:border-blue-500"
                                placeholder="Título de la noticia"
                            >

                            <!-- Content Textarea -->
                            <textarea
                                v-model="newsContent"
                                class="w-full resize-none bg-transparent text-xl text-black placeholder-gray-500 focus:outline-none"
                                placeholder="¿Qué está sucediendo...?"
                                rows="4"
                            ></textarea>

                            <!-- Image Preview -->
                            <div v-if="imagePreview" class="relative mt-4">
                                <img :src="imagePreview" class="rounded-2xl w-full max-h-80 object-cover" />
                                <button @click="removeImage"
                                    class="absolute top-2 right-2 bg-black/50 rounded-full p-1 hover:bg-black/70 transition-colors">
                                    <XMarkIcon class="h-5 w-5 text-white" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="flex items-center justify-between border-t border-gray-700 p-4">
                    <div class="flex gap-1">
                        <input ref="imageInput" type="file" accept="image/*" class="hidden" @change="handleImageSelect" />
                        <button @click="openImagePicker"
                            class="rounded-full p-2 text-blue-400 hover:bg-blue-900/40 transition-colors">
                            <PhotoIcon class="h-5 w-5" />
                        </button>

                        <div class="relative">
                            <button @click="showEmojiPicker = !showEmojiPicker"
                                class="rounded-full p-2 text-blue-400 hover:bg-blue-900/40 transition-colors">
                                <FaceSmileIcon class="h-5 w-5" />
                            </button>

                            <EmojiPicker v-if="showEmojiPicker" @select="handleEmojiSelect"
                                class="absolute bottom-10 left-0 z-50" />
                        </div>
                    </div>
                    <button
                        @click="publishNews"
                        :disabled="isPublishing || (!newsContent.trim() && !selectedImage) || !newsTitle.trim()"
                        class="rounded-full bg-blue-500 px-4 py-1.5 font-bold text-white hover:bg-blue-600 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                    >
                        <span v-if="isPublishing">
                            <svg class="animate-spin h-5 w-5 mr-2 inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Publicando...
                        </span>
                        <span v-else>Publicar</span>
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<style scoped>
textarea {
    min-height: 100px;
}

textarea::-webkit-scrollbar {
    width: 8px;
}

textarea::-webkit-scrollbar-track {
    background: transparent;
}

textarea::-webkit-scrollbar-thumb {
    background-color: rgba(0, 0, 0, 0.2);
    border-radius: 20px;
}
</style>
