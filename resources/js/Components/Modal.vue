<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import { XMarkIcon, GlobeAltIcon, PhotoIcon, ChartBarIcon, FaceSmileIcon, CalendarIcon, MapPinIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    maxWidth: {
        type: String,
        default: 'md',
    },
    closeable: {
        type: Boolean,
        default: true,
    },
});

const emit = defineEmits(['close']);
const dialog = ref(null);
const showSlot = ref(props.show);

watch(() => props.show, (show) => {
    if (show) {
        openModal();
    } else {
        closeModal();
    }
});

const openModal = () => {
    document.body.style.overflow = 'hidden';
    showSlot.value = true;
    if (dialog.value) dialog.value.showModal();
};

const closeModal = () => {
    document.body.style.overflow = null;
    showSlot.value = false;
    if (dialog.value) dialog.value.close();
};

const close = () => {
    if (props.closeable) {
        emit('close');
    }
};

const closeOnEscape = (e) => {
    if (e.key === 'Escape' && props.show) {
        close();
    }
};

onMounted(() => {
    document.addEventListener('keydown', closeOnEscape);
    if (props.show) openModal();
});

onUnmounted(() => {
    document.removeEventListener('keydown', closeOnEscape);
    document.body.style.overflow = null;
});

const maxWidthClass = computed(() => ({
    'sm': 'sm:max-w-sm',
    'md': 'sm:max-w-md',
    'lg': 'sm:max-w-lg',
    'xl': 'sm:max-w-xl',
    '2xl': 'sm:max-w-2xl',
}[props.maxWidth]));
</script>

<template>
    <Teleport to="body">
        <dialog
            ref="dialog"
            class="fixed inset-0 z-50 m-0 h-full w-full overflow-y-auto bg-transparent p-0"
            @click.self="close"
        >
            <div
                class="flex min-h-screen items-center justify-center p-4"
                scroll-region
            >
                <!-- Overlay -->
                <Transition
                    enter-active-class="ease-out duration-200"
                    enter-from-class="opacity-0"
                    enter-to-class="opacity-100"
                    leave-active-class="ease-in duration-150"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div
                        v-show="show"
                        class="fixed inset-0 bg-black/60 transition-opacity"
                        @click="close"
                    />
                </Transition>

                <!-- Modal Content -->
                <Transition
                    enter-active-class="ease-out duration-200"
                    enter-from-class="opacity-0 scale-95"
                    enter-to-class="opacity-100 scale-100"
                    leave-active-class="ease-in duration-150"
                    leave-from-class="opacity-100 scale-100"
                    leave-to-class="opacity-0 scale-95"
                >
                    <div
                        v-show="show"
                        class="relative w-full max-w-[600px] transform overflow-hidden rounded-2xl bg-black text-white shadow-xl transition-all"
                    >
                        <!-- Header -->
                        <div class="flex items-center justify-between p-4">
                            <button
                                @click="close"
                                class="rounded-full p-2 hover:bg-white/10"
                            >
                                <XMarkIcon class="h-5 w-5" />
                            </button>
                            <span class="text-sm font-medium text-blue-400">Drafts</span>
                        </div>

                        <!-- Content Area -->
                        <div class="min-h-[150px] p-4">
                            <div class="flex gap-3">
                                <div class="flex-shrink-0">
                                    <img
                                        src="/placeholder.svg?height=40&width=40"
                                        class="h-10 w-10 rounded-full"
                                        alt="User avatar"
                                    />
                                </div>
                                <div class="flex-grow">
                                    <textarea
                                        class="w-full resize-none bg-transparent text-xl text-white placeholder-gray-500 focus:outline-none"
                                        placeholder="What is happening?!"
                                        rows="4"
                                    ></textarea>

                                    <!-- Everyone can reply -->
                                    <button class="mt-2 flex items-center gap-2 rounded-full border border-white/20 px-3 py-1 text-sm text-blue-400 hover:bg-blue-900/40">
                                        <GlobeAltIcon class="h-4 w-4" />
                                        <span>Everyone can reply</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="flex items-center justify-between border-t border-white/20 p-4">
                            <div class="flex gap-1">
                                <button class="rounded-full p-2 text-blue-400 hover:bg-blue-900/40">
                                    <PhotoIcon class="h-5 w-5" />
                                </button>
                                <button class="rounded-full p-2 text-blue-400 hover:bg-blue-900/40">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M19 10.5V8.8h-4.4v6.4h1.7v-2h2v-1.7h-2v-1H19zm-7.3-1.7h1.7v6.4h-1.7V8.8zm-3.6 1.6c.4 0 .9.2 1.2.5l1.2-1C9.9 9.2 9 8.8 8.1 8.8c-1.8 0-3.2 1.4-3.2 3.2s1.4 3.2 3.2 3.2c1 0 1.8-.4 2.4-1.1v-2.5H7.7v1.2h1.2v.6c-.2.1-.5.2-.8.2-.9 0-1.6-.7-1.6-1.6 0-.8.7-1.6 1.6-1.6z"/>
                                    </svg>
                                </button>
                                <button class="rounded-full p-2 text-blue-400 hover:bg-blue-900/40">
                                    <ChartBarIcon class="h-5 w-5" />
                                </button>
                                <button class="rounded-full p-2 text-blue-400 hover:bg-blue-900/40">
                                    <FaceSmileIcon class="h-5 w-5" />
                                </button>
                                <button class="rounded-full p-2 text-blue-400 hover:bg-blue-900/40">
                                    <CalendarIcon class="h-5 w-5" />
                                </button>
                                <button class="rounded-full p-2 text-blue-400 hover:bg-blue-900/40">
                                    <MapPinIcon class="h-5 w-5" />
                                </button>
                            </div>
                            <button
                                class="rounded-full bg-blue-400 px-4 py-1.5 font-bold text-black hover:bg-blue-500 disabled:opacity-50"
                            >
                                Post
                            </button>
                        </div>
                    </div>
                </Transition>
            </div>
        </dialog>
    </Teleport>
</template>

<style scoped>
dialog::backdrop {
    display: none;
}

dialog[open] {
    background: transparent;
    border: none;
    padding: 0;
}

textarea {
    min-height: 100px;
}
</style>
