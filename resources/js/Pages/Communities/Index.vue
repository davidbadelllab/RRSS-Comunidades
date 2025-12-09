<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    communities: Object,
    userCommunities: Array
});

const isMember = (communityId) => {
    return props.userCommunities.includes(communityId);
};
</script>

<template>
    <AppLayout title="Communities">
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Communities
                </h2>
                <Link v-if="$page.props.auth.user.roles.some(role => role.name === 'admin')" :href="route('communities.create')">
                    <PrimaryButton>
                        Create Community
                    </PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="community in communities.data" :key="community.id"
                         class="bg-white overflow-hidden shadow-sm rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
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
                                        <Link :href="route('communities.show', community.id)"
                                              class="text-lg font-medium text-gray-900 hover:text-gray-600">
                                            {{ community.name }}
                                        </Link>
                                        <p class="text-sm text-gray-500">
                                            <span v-if="community.owner">
                                                Created by {{ community.owner.name }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                 <div class="text-sm text-gray-500">
                                    {{ community.members_count }} members
                                </div>
                            </div>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                {{ community.description || 'No description available.' }}
                            </p>
                            <div class="flex justify-end">
                                <Link v-if="isMember(community.id)"
                                      :href="route('communities.show', community.id)"
                                      class="inline-flex items-center px-4 py-2 bg-gray-100 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-200 focus:bg-gray-200 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    View Community
                                </Link>
                                <Link v-else
                                      :href="route('communities.join', community.id)"
                                      method="post"
                                      as="button"
                                      class="inline-flex items-center px-4 py-2 bg-purple-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-600 focus:bg-purple-600 active:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Join Community
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
