<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ActionButton from '@/Components/ActionButton.vue';
import Dialog from '@/Components/Dialog.vue';

const props = defineProps({
  users: Object,
  roles: Array
});

const deleteModal = ref(false);
const userToDelete = ref(null);

const openDeleteModal = (user) => {
  userToDelete.value = user;
  deleteModal.value = true;
};

const confirmDelete = () => {
  router.delete(route('users.destroy', userToDelete.value.id), {
    preserveScroll: true,
    onSuccess: () => {
      deleteModal.value = false;
      userToDelete.value = null;
    },
  });
};
</script>

<template>
  <AppLayout title="Users">
    <template #header>
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold">Users</h1>
        <Link :href="route('users.create')">
          <ActionButton>Add User</ActionButton>
        </Link>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-7xl mx-auto">
        <div class="bg-white shadow-lg rounded-lg overflow-x-auto">
          <table class="min-w-full divide-y-2 divide-gray-200 text-sm">
            <thead>
              <tr>
                <th class="px-4 py-2 font-semibold text-left w-1/4">Name</th>
                <th class="px-4 py-2 font-semibold text-left w-1/3">Email</th>
                <th class="px-4 py-2 font-semibold text-left">Roles</th>
                <th class="px-4 py-2 font-semibold text-right w-32">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="user in users.data" :key="user.id" class="bg-gray-50">
                <td class="px-4 py-3 font-medium">{{ user.name }}</td>
                <td class="px-4 py-3">{{ user.email }}</td>
                <td class="px-4 py-3">{{ user.roles.map(r => r.name).join(', ') }}</td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                  <ActionButton :href="route('users.edit', user.id)" label="Edit"/>
                  <ActionButton label="Delete" variant="danger" @click="openDeleteModal(user)"/>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <Dialog title="Delete User" v-model="deleteModal">
      <p>Are you sure you want to delete this user?</p>
      <template #actions>
        <ActionButton label="Cancel" @click="deleteModal = false"/>
        <ActionButton label="Confirm" variant="danger" @click="confirmDelete"/>
      </template>
    </Dialog>
  </AppLayout>
</template>
