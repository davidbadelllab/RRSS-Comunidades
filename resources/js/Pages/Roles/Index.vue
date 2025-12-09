<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DialogModal from '@/Components/DialogModal.vue';

const props = defineProps({
    roles: Object
});

const deleteRoleModal = ref(false);
const roleToDelete = ref(null);

const confirmRoleDeletion = (role) => {
    roleToDelete.value = role;
    deleteRoleModal.value = true;
};

const deleteRole = () => {
    router.delete(route('roles.destroy', roleToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            deleteRoleModal.value = false;
            roleToDelete.value = null;
        },
    });
};

const canDeleteRole = (role) => {
    return !['admin', 'editor', 'member', 'user'].includes(role.slug);
};
</script>

<template>
    <AppLayout title="Role Management">
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Role Management
                </h2>
                <Link :href="route('roles.create')">
                    <PrimaryButton>
                        Create Role
                    </PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Name
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Slug
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Description
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="role in roles.data" :key="role.id">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ role.name }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ role.slug }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">{{ role.description }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <Link :href="route('roles.edit', role.id)" class="text-indigo-600 hover:text-indigo-900">
                                            Edit
                                        </Link>
                                        <button v-if="canDeleteRole(role)"
                                                @click="confirmRoleDeletion(role)"
                                                class="text-red-600 hover:text-red-900">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Role Confirmation Modal -->
        <DialogModal :show="deleteRoleModal" @close="deleteRoleModal = false">
            <template #title>
                Delete Role
            </template>

            <template #content>
                Are you sure you want to delete this role? This action cannot be undone.
            </template>

            <template #footer>
                <SecondaryButton @click="deleteRoleModal = false">
                    Cancel
                </SecondaryButton>

                <DangerButton
                    class="ml-3"
                    @click="deleteRole"
                >
                    Delete Role
                </DangerButton>
            </template>
        </DialogModal>
    </AppLayout>
</template>
