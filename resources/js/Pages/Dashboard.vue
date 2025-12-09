<script setup>

import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, onMounted } from 'vue';
import { format } from 'date-fns';
import { es } from 'date-fns/locale';
import CommunityDashboard from '../Components/community-dashboard.vue'
import ExportCommunityData from '../Components/ExportCommunityData.vue';

// Props
const props = defineProps({
    stats: {
        type: Array,
        default: () => []
    },
    topCommunities: {
        type: Array,
        default: () => []
    },
    recentActivity: {
        type: Array,
        default: () => []
    },
    topPosts: {
        type: Array,
        default: () => []
    }
});

// Estado reactivo
const filterPeriod = ref('month');

// Funciones
const formatDate = (date) => {
    if (!date) return '';
    return format(new Date(date), 'PPP', { locale: es });
};

const isActivityCollapsed = ref(true); // Colapsado por defecto
const isExportCollapsed = ref(true);
// Lifecycle hooks
onMounted(() => {
    console.log('Stats:', props.stats);
    console.log('Top Communities:', props.topCommunities);
    console.log('Recent Activity:', props.recentActivity);
    console.log('Top Posts:', props.topPosts);
});
</script>

<template>
    <AppLayout title="Dashboard">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <!-- Exportar Datos -->
                <div class="mb-8">
                    <div class="flex items-center justify-between cursor-pointer"
                        @click="isExportCollapsed = !isExportCollapsed">
                        <h3 class="text-lg font-medium text-gray-900">Exportar Datos</h3>
                        <button class="text-gray-500 transition-transform duration-200"
                            :class="{ 'rotate-180': !isExportCollapsed }">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </div>

                    <transition enter-active-class="transition ease-out duration-200"
                        enter-from-class="transform opacity-0 -translate-y-2"
                        enter-to-class="transform opacity-100 translate-y-0"
                        leave-active-class="transition ease-in duration-150"
                        leave-from-class="transform opacity-100 translate-y-0"
                        leave-to-class="transform opacity-0 -translate-y-2">
                        <div v-show="!isExportCollapsed" class="mt-4">
                            <export-community-data :communities="props.topCommunities" />
                        </div>
                    </transition>
                </div>

                <!-- Estadísticas -->
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
                    <div v-for="stat in stats" :key="stat.name" class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-500 truncate">
                                        {{ stat.name }}
                                    </p>
                                    <p class="mt-1 text-3xl font-semibold text-gray-900">
                                        {{ stat.value }}
                                    </p>
                                </div>
                                <div class="ml-4">
                                    <span v-if="stat.change" :class="[
                                        stat.changeType === 'increase' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800',
                                        'inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-medium'
                                    ]">
                                        {{ stat.change }}
                                    </span>
                                </div>
                            </div>
                            <p v-if="stat.subtext" class="mt-2 text-sm text-gray-500">
                                {{ stat.subtext }}
                            </p>
                        </div>
                    </div>
                </div>

                <!---Actividades recientes -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                    <div class="flex items-center justify-between cursor-pointer"
                        @click="isActivityCollapsed = !isActivityCollapsed">
                        <h3 class="text-lg font-medium text-gray-900">Actividad Reciente</h3>
                        <button class="text-gray-500 hover:text-gray-700 transition-transform duration-200"
                            :class="{ 'rotate-180': !isActivityCollapsed }">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </div>

                    <transition enter-active-class="transition ease-out duration-200"
                        enter-from-class="transform opacity-0 -translate-y-2"
                        enter-to-class="transform opacity-100 translate-y-0"
                        leave-active-class="transition ease-in duration-150"
                        leave-from-class="transform opacity-100 translate-y-0"
                        leave-to-class="transform opacity-0 -translate-y-2">
                        <div v-show="!isActivityCollapsed" class="flow-root mt-4">
                            <ul class="divide-y divide-gray-200">
                                <li v-for="activity in recentActivity" :key="activity.id" class="py-4">
                                    <div class="flex items-center space-x-4">
                                        <div class="flex-shrink-0">
                                            <div
                                                class="h-8 w-8 rounded-full bg-purple-500 flex items-center justify-center text-white font-medium">
                                                {{ activity.author_name?.[0] }}
                                            </div>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-medium text-gray-900">
                                                {{ activity.title }}
                                            </p>
                                            <p class="text-sm text-gray-500">
                                                Por {{ activity.author_name }} en {{ activity.community_name }}
                                            </p>
                                        </div>
                                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                                            <div class="flex items-center">
                                                <span class="mr-1">👍</span>
                                                {{ activity.reaction_count }}
                                            </div>
                                            <div class="flex items-center">
                                                <span class="mr-1">💬</span>
                                                {{ activity.comment_count }}
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </transition>
                </div>
                <!-- Top Comunidades -->
                <community-dashboard :topCommunities="props.topCommunities" />

                <!-- Top Posts -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Top Publicaciones</h3>
                        <div class="flex items-center space-x-2">
                            <select v-model="filterPeriod"
                                class="text-sm border-gray-300 rounded-md shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                <option value="week">Esta semana</option>
                                <option value="month">Este mes</option>
                                <option value="year">Este año</option>
                            </select>
                        </div>
                    </div>

                    <div v-if="topPosts.length === 0" class="text-center py-8">
                        <div class="text-gray-400">
                            <p class="mt-2">No hay publicaciones disponibles</p>
                        </div>
                    </div>

                    <div v-else class="space-y-6">
                        <div v-for="(post, index) in topPosts" :key="post.id"
                            class="group relative bg-white rounded-lg border border-gray-200 hover:border-purple-200 transition-all duration-300">
                            <div class="absolute -left-3 top-6">
                                <div
                                    class="w-6 h-6 flex items-center justify-center rounded-full bg-purple-100 text-purple-600 font-medium text-sm">
                                    {{ index + 1 }}
                                </div>
                            </div>

                            <div class="p-4 pl-6">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
                                            <span class="flex items-center">
                                                {{ formatDate(post.created_at) }}
                                            </span>
                                            <span>·</span>
                                            <span>{{ post.community_name }}</span>
                                        </div>
                                        <h4
                                            class="font-medium text-gray-900 group-hover:text-purple-600 transition-colors">
                                            {{ post.title }}
                                        </h4>
                                        <p class="mt-1 text-sm text-gray-500 line-clamp-2">
                                            {{ post.content }}
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-4 flex items-center justify-between">
                                    <div class="flex items-center space-x-6">
                                        <div class="flex items-center space-x-2">
                                            <div class="flex -space-x-1">
                                                <template v-for="(reaction, i) in post.top_reactions" :key="i">
                                                    <div
                                                        class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-xs border-2 border-white">
                                                        {{ reaction.emoji_type }}
                                                    </div>
                                                </template>
                                            </div>
                                            <span class="text-sm text-gray-600">{{ post.total_reactions }}
                                                reacciones</span>
                                        </div>

                                        <div class="flex items-center space-x-1">
                                            <span class="text-sm text-gray-600">{{ post.comments_count }}
                                                comentarios</span>
                                        </div>
                                    </div>

                                    <div class="text-right">
                                        <div class="text-sm font-medium text-purple-600">
                                            {{ post.engagement_score }}% engagement
                                        </div>
                                        <div class="mt-1 text-xs text-gray-500">
                                            {{ (post.total_reactions / (post.created_days_ago || 1)).toFixed(1) }}
                                            reacciones/día
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3 pt-3 border-t border-gray-100">
                                    <div class="w-full bg-gray-100 rounded-full h-1.5">
                                        <div class="bg-purple-600 h-1.5 rounded-full"
                                            :style="{ width: Math.min(post.engagement_score, 100) + '%' }">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AppLayout>
</template>
