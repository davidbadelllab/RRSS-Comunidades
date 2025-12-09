<script setup>
import { ref, onMounted } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import ApplicationMark from '@/Components/ApplicationMark.vue';
import Banner from '@/Components/Banner.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import NotificationsSidebar from '@/Components/NotificationsSidebar.vue';

// Props
const props = defineProps({
    title: {
        type: String,
        required: true
    }
});

// Estado
const showingNavigationDropdown = ref(false);
const sidebarOpen = ref(true);
const notificationsOpen = ref(false);
const unreadCount = ref(0);

// Funciones
const fetchUnreadCount = async () => {
    try {
        const response = await axios.get(route('notifications.index'));
        unreadCount.value = response.data.unread_count;
    } catch (error) {
        console.error('Error fetching unread count:', error);
    }
};

const updateNotificationsOpen = (value) => {
    notificationsOpen.value = value;
}

const updateUnreadCount = (count) => {
    unreadCount.value = count;
};

const switchToTeam = (team) => {
    router.put(route('current-team.update'), {
        team_id: team.id
    }, {
        preserveState: false
    });
};

const logout = () => {
    router.post(route('logout'));
};

const toggleSidebar = () => {
    sidebarOpen.value = !sidebarOpen.value;
};

// Verificar estado inicial del sidebar en móvil
onMounted(() => {
    if (window.innerWidth < 768) {
        sidebarOpen.value = false;
    }
    fetchUnreadCount();
    // Actualizar el contador cada minuto
    setInterval(fetchUnreadCount, 60000);
});
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <Head :title="title" />
        <Banner />

        <!-- Layout Container -->
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            <aside
                :class="[
                    'fixed top-0 left-0 z-40 h-screen w-64 transform bg-white shadow-lg transition-transform duration-200 ease-in-out',
                    sidebarOpen ? 'translate-x-0' : '-translate-x-full',
                    'md:translate-x-0'
                ]"
            >
                <!-- Logo -->
                <div class="flex h-16 items-center justify-center border-b border-gray-200">
                    <Link
                        :href="$page.props.auth.user.roles.some(role => role.slug === 'admin')
                            ? route('dashboard')
                            : route('news.all')"
                        class="flex items-center"
                    >
                        <ApplicationMark class="h-8 w-8" />
                    </Link>
                </div>

                <!-- Navigation -->
                <nav class="mt-6 flex flex-col gap-2 px-4">
                    <!-- Dashboard (Admin only) -->
                    <NavLink
                        v-if="$page.props.auth.user.roles.some(role => role.slug === 'admin')"
                        :href="route('dashboard')"
                        :active="route().current('dashboard')"
                        class="flex items-center gap-3 rounded-lg p-3 transition-colors hover:bg-gray-100"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span class="text-sm font-medium">Dashboard</span>
                    </NavLink>

                    <!-- All News -->
                    <NavLink
                        :href="route('news.all')"
                        :active="route().current('news.all')"
                        class="flex items-center gap-3 rounded-lg p-3 transition-colors hover:bg-gray-100"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                        <span class="text-sm font-medium">All News</span>
                    </NavLink>

                    <!-- Admin Section -->
                    <template v-if="$page.props.auth.user.roles.some(role => role.slug === 'admin')">
                        <div class="my-4 border-t border-gray-200"></div>

                        <!-- Users -->
                        <NavLink
                            :href="route('users.index')"
                            :active="route().current('users.*')"
                            class="flex items-center gap-3 rounded-lg p-3 transition-colors hover:bg-gray-100"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span class="text-sm font-medium">Users</span>
                        </NavLink>

                        <!-- Roles -->
                        <NavLink
                            :href="route('roles.index')"
                            :active="route().current('roles.*')"
                            class="flex items-center gap-3 rounded-lg p-3 transition-colors hover:bg-gray-100"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            <span class="text-sm font-medium">Roles</span>
                        </NavLink>

                        <!-- Communities -->
                        <NavLink
                            :href="route('communities.index')"
                            :active="route().current('communities.*')"
                            class="flex items-center gap-3 rounded-lg p-3 transition-colors hover:bg-gray-100"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span class="text-sm font-medium">Communities</span>
                        </NavLink>
                    </template>
                </nav>
            </aside>

            <!-- Main Content -->
            <div
                :class="[
                    'flex-1 transition-all duration-200',
                    {'md:ml-64': sidebarOpen}
                ]"
            >
                <!-- Header -->
                <header class="sticky top-0 z-30 bg-white shadow-sm">
    <div class="flex h-16 items-center justify-between px-4 lg:px-8">
        <!-- Left side - Mobile Menu & Logo -->
        <div class="flex items-center">
            <button
                @click="toggleSidebar"
                class="lg:hidden rounded-lg p-2 hover:bg-gray-100 transition-colors"
                aria-label="Toggle Menu"
            >
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <!-- Logo or title for mobile -->
            <div class="ml-4 lg:hidden">
                <h1 class="text-lg font-semibold text-gray-900">Books News</h1>
            </div>
        </div>

                        <!-- Search Bar (Admin Only) -->
                        <div
            v-if="$page.props.auth.user.roles.some(role => role.slug === 'admin')"
            class="hidden lg:flex flex-1 max-w-xl mx-auto px-4"
        >
            <div class="relative w-full">
                <input
                    type="search"
                    placeholder="Search..."
                    class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-2 pl-10
                           focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                >
                <svg
                    class="absolute left-3 top-2.5 h-5 w-5 text-gray-400"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

                        <!-- Right Side Actions -->
                        <div class="flex items-center space-x-4">
                            <!-- Notifications -->
                            <button
                                @click="notificationsOpen = !notificationsOpen"
                                class="relative p-2 rounded-full hover:bg-gray-100 transition-colors"
                                aria-label="Notifications"
                            >
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                                    />
                                </svg>
                                <!-- Unread Badge -->
                                <span
                                    v-if="unreadCount > 0"
                                    class="absolute -top-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-xs font-bold text-white"
                                >
                                    {{ unreadCount }}
                                </span>
                            </button>

                            <!-- Team Dropdown -->
                            <Dropdown
                                v-if="$page.props.jetstream.hasTeamFeatures"
                                align="right"
                                width="60"
                            >
                                <template #trigger>
                                    <button class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                        <span class="font-medium">
                                            {{ $page.props.auth.user.current_team.name }}
                                        </span>
                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                        </svg>
                                    </button>
                                </template>

                                <template #content>
                                    <div class="w-60">
                                        <!-- Team Management -->
                                        <div class="block px-4 py-2 text-xs text-gray-400">
                                            Manage Team
                                        </div>

                                        <DropdownLink :href="route('teams.show', $page.props.auth.user.current_team)">
                                            Team Settings
                                        </DropdownLink>

                                        <DropdownLink
                                            v-if="$page.props.jetstream.canCreateTeams"
                                            :href="route('teams.create')"
                                        >
                                            Create New Team
                                        </DropdownLink>

                                        <!-- Team Switcher -->
                                        <template v-if="$page.props.auth.user.all_teams.length > 1">
                                            <div class="border-t border-gray-200"></div>
                                            <div class="block px-4 py-2 text-xs text-gray-400">
                                                Switch Teams
                                            </div>

                                            <template v-for="team in $page.props.auth.user.all_teams" :key="team.id">
                                                <form @submit.prevent="switchToTeam(team)">
                                                    <DropdownLink as="button">
                                                        <div class="flex items-center">
                                                            <svg
                                                                v-if="team.id == $page.props.auth.user.current_team_id"
                                                                class="mr-2 h-5 w-5 text-green-400"
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                fill="none"
                                                                viewBox="0 0 24 24"
                                                                stroke-width="1.5"
                                                                stroke="currentColor"
                                                            >
                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                                                />
                                                            </svg>
                                                            <div>{{ team.name }}</div>
                                                        </div>
                                                    </DropdownLink>
                                                </form>
                                            </template>
                                        </template>
                                    </div>
                                </template>
                            </Dropdown>

                            <!-- User Dropdown -->
                            <Dropdown align="right" width="48">
                                <template #trigger>
                                    <button class="flex items-center rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <img
                                            v-if="$page.props.jetstream.managesProfilePhotos"
                                            :src="$page.props.auth.user.profile_photo_url"
                                            :alt="$page.props.auth.user.name"
                                            class="h-8 w-8 rounded-full object-cover"
                                        >
                                        <span
                                            v-else
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-blue-100"
                                        >
                                            <span class="text-sm font-medium text-blue-700">
                                                {{ $page.props.auth.user.name.charAt(0) }}
                                            </span>
                                        </span>
                                    </button>
                                </template>

                                <template #content>
                                    <div class="block px-4 py-2 text-xs text-gray-400">
                                        Manage Account
                                    </div>

                                    <DropdownLink :href="route('profile.show')">
                                        Profile
                                    </DropdownLink>

                                    <DropdownLink
                                        v-if="$page.props.jetstream.hasApiFeatures"
                                        :href="route('api-tokens.index')"
                                    >
                                        API Tokens
                                    </DropdownLink>

                                    <div class="border-t border-gray-200"></div>

                                    <form @submit.prevent="logout">
                                        <DropdownLink as="button">
                                            Log Out
                                        </DropdownLink>
                                    </form>
                                </template>
                            </Dropdown>
                        </div>
                    </div>
                </header>

                <!-- Notifications Sidebar -->
                <Transition
                    enter-active-class="transition ease-out duration-300"
                    enter-from-class="opacity-0"
                    enter-to-class="opacity-100"
                    leave-active-class="transition ease-in duration-200"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                <NotificationsSidebar
                    :model-value="notificationsOpen"
                    :unread-count="unreadCount"
                    @update:unread-count="updateUnreadCount"
                    @update:model-value="updateNotificationsOpen"
                />
                </Transition>

                <!-- Main Content Area -->
                <main class="p-4 lg:p-8">
                    <header v-if="$slots.header" class="mb-8">
                        <slot name="header" />
                    </header>
                    <slot />
                </main>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Transiciones */
.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 200ms;
}

/* Mejoras para la accesibilidad en focus */
button:focus-visible,
a:focus-visible {
    outline: 2px solid #3b82f6;
    outline-offset: 2px;
}

/* Mejoras para el scroll */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background-color: transparent;
}

::-webkit-scrollbar-thumb {
    background-color: rgba(156, 163, 175, 0.5);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background-color: rgba(156, 163, 175, 0.7);
}

/* Soporte para reducción de movimiento */
@media (prefers-reduced-motion: reduce) {
    * {
        transition-duration: 0.01ms !important;
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
    }
}
</style>
