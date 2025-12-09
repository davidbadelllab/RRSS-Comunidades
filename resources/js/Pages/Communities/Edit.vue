<script setup>
import { ref } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import TextInput from '@/Components/TextInput.vue';
import DialogModal from '@/Components/DialogModal.vue';

const props = defineProps({
    community: Object
});

const form = useForm({
    name: props.community.name,
    description: props.community.description,
    logo: null
});

const logoInput = ref(null);
const previewUrl = ref(props.community.logo_path ? `/storage/${props.community.logo_path}` : null);
const deleteModal = ref(false);

const selectLogo = () => {
    logoInput.value.click();
};

const handleLogoChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.logo = file;
        previewUrl.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.post(route('communities.update', props.community.id), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset('logo');
        },
    });
};

const confirmDelete = () => {
    deleteModal.value = true;
};

const deleteCommunity = () => {
    router.delete(route('communities.destroy', props.community.id), {
        onSuccess: () => {
            deleteModal.value = false;
        },
    });
};
</script>

<template>
    <AppLayout title="Edit Community">
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Edit Community: {{ community.name }}
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <form @submit.prevent="submit" class="p-6 space-y-6">
                        <div>
                            <InputLabel for="name" value="Name" />
                            <TextInput
                                id="name"
                                v-model="form.name"
                                type="text"
                                class="mt-1 block w-full"
                                required
                                autofocus
                            />
                            <InputError :message="form.errors.name" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="description" value="Description" />
                            <textarea
                                id="description"
                                v-model="form.description"
                                rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            ></textarea>
                            <InputError :message="form.errors.description" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel value="Community Logo" />
                            <div class="mt-1 flex items-center space-x-6">
                                <div v-if="previewUrl" class="flex-shrink-0">
                                    <img :src="previewUrl" class="h-16 w-16 rounded-full object-cover" />
                                </div>
                                <div v-else class="flex-shrink-0">
                                    <div class="h-16 w-16 rounded-full bg-gray-200 flex items-center justify-center">
                                        <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                    @click="selectLogo"
                                >
                                    Change
                                </button>
                                <input
                                    ref="logoInput"
                                    type="file"
                                    class="hidden"
                                    accept="image/*"
                                    @change="handleLogoChange"
                                />
                            </div>
                            <InputError :message="form.errors.logo" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-between mt-4">
                            <DangerButton @click="confirmDelete">
                                Delete Community
                            </DangerButton>

                            <div class="flex items-center">
                                <Link :href="route('communities.show', community.id)">
                                    <SecondaryButton class="mr-2">Cancel</SecondaryButton>
                                </Link>
                                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    Update Community
                                </PrimaryButton>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Delete Community Confirmation Modal -->
        <DialogModal :show="deleteModal" @close="deleteModal = false">
            <template #title>
                Delete Community
            </template>

            <template #content>
                Are you sure you want to delete this community? This action cannot be undone.
            </template>

            <template #footer>
                <SecondaryButton @click="deleteModal = false">
                    Cancel
                </SecondaryButton>

                <DangerButton
                    class="ml-3"
                    @click="deleteCommunity"
                >
                    Delete Community
                </DangerButton>
            </template>
        </DialogModal>
    </AppLayout>
</template>
