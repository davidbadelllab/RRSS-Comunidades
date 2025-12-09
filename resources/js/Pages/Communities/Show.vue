<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';

const props = defineProps({
    community: Object,
    isMember: Boolean,
    isAdmin: Boolean,
    isOwner: Boolean
});
</script>

<template>
    <AppLayout :title="community.name">
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <div v-if="community.logo_path" class="flex-shrink-0">
                        <img :src="'/storage/' + community.logo_path"
                             :alt="community.name"
                             class="h-12 w-12 rounded-full object-cover">
                    </div>
                    <div v-else class="flex-shrink-0">
                        <div class="h-12 w-12 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center">
                            <span class="text-white text-lg font-bold">
                                {{ community.name.charAt(0) }}
                            </span>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                            {{ community.name }}
                        </h2>
                        <p class="text-sm text-gray-500">
                            Created by {{ community.owner.name }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <Link v-if="isAdmin || isOwner"
                          :href="route('communities.edit', community.id)"
                          class="inline-flex items-center px-4 py-2 bg-gray-100 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-200">
                        Edit Community
                    </Link>
                    <Link v-if="isMember && !isOwner"
                          :href="route('communities.leave', community.id)"
                          method="post"
                          as="button"
                          class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                        Leave Community
                    </Link>
                    <Link v-if="!isMember"
                          :href="route('communities.join', community.id)"
                          method="post"
                          as="button"
                          class="inline-flex items-center px-4 py-2 bg-purple-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-600">
                        Join Community
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="prose max-w-none">
                        <h3 class="text-lg font-medium text-gray-900">About this community</h3>
                        <p class="mt-2 text-gray-600">
                            {{ community.description || 'No description available.' }}
                        </p>
                    </div>

                    <div class="mt-8">
                        <h3 class="text-lg font-medium text-gray-900">Members ({{ community.members.length }})</h3>
                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div v-for="member in community.members" :key="member.id"
                                 class="relative flex items-center space-x-3 rounded-lg border border-gray-300 bg-white px-6 py-5 shadow-sm focus-within:ring-2 focus-within:ring-purple-500 focus-within:ring-offset-2 hover:border-gray-400">
                                <div class="flex-shrink-0">
                                    <div v-if="member.profile_photo_url" class="h-10 w-10">
                                        <img :src="member.profile_photo_url"
                                             :alt="member.name"
                                             class="h-10 w-10 rounded-full object-cover">
                                    </div>
                                    <div v-else class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                                        <span class="text-sm font-medium text-purple-700">
                                            {{ member.name.charAt(0) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="focus:outline-none">
                                        <span class="absolute inset-0" aria-hidden="true" />
                                        <p class="text-sm font-medium text-gray-900">{{ member.name }}</p>
                                        <p class="truncate text-sm text-gray-500">
                                            <template v-if="member.id === community.owner_id">Owner</template>
                                            <template v-else-if="member.pivot.is_admin">Admin</template>
                                            <template v-else>Member</template>
                                        </p>
                                    </div>
                                </div>
                                <div v-if="(isOwner || isAdmin) && member.id !== community.owner_id" class="flex-shrink-0">
                                    <Link :href="route('communities.toggle-admin', [community.id, member.id])"
                                          method="post"
                                          as="button"
                                          class="text-sm text-gray-500 hover:text-gray-700">
                                        {{ member.pivot.is_admin ? 'Remove Admin' : 'Make Admin' }}
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
