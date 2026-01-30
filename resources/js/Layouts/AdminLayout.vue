<template>
    <div class="min-h-screen bg-slate-50 dark:bg-slate-900">
        <!-- Sidebar -->
        <aside
            :class="[
                'fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-slate-800 border-r border-slate-200 dark:border-slate-700 transform transition-transform duration-300 ease-in-out',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
            ]"
        >
            <!-- Logo -->
            <div class="h-16 flex items-center justify-between px-6 border-b border-slate-200 dark:border-slate-700">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <span class="material-icons-outlined text-white text-xl">admin_panel_settings</span>
                    </div>
                    <div>
                        <h1 class="text-sm font-bold text-slate-900 dark:text-white">Админ-панель</h1>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Joozlet</p>
                    </div>
                </div>
                <button
                    @click="sidebarOpen = false"
                    class="lg:hidden text-slate-400 hover:text-slate-600 dark:hover:text-slate-300"
                >
                    <span class="material-icons-outlined">close</span>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="p-4 space-y-1">
                <NavLink
                    :href="route('admin.dashboard')"
                    :active="route().current('admin.dashboard')"
                    icon="dashboard"
                    label="Dashboard"
                />
                <NavLink
                    :href="route('admin.users.index')"
                    :active="route().current('admin.users.*')"
                    icon="people"
                    label="Пользователи"
                />
                <NavLink
                    :href="route('admin.banners.index')"
                    :active="route().current('admin.banners.*')"
                    icon="view_carousel"
                    label="Баннеры"
                />
                
                <div class="pt-4 mt-4 border-t border-slate-200 dark:border-slate-700">
                    <a
                        href="/"
                        class="flex items-center gap-3 px-4 py-2 text-sm text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
                    >
                        <span class="material-icons-outlined text-lg">home</span>
                        <span>Вернуться на сайт</span>
                    </a>
                </div>
            </nav>

            <!-- User Info -->
            <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-slate-200 dark:border-slate-700">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full flex items-center justify-center">
                        <span class="material-icons-outlined text-white text-lg">person</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-900 dark:text-white truncate">
                            {{ $page.props.auth.user?.name }}
                        </p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            {{ roleLabel }}
                        </p>
                    </div>
                </div>
                <Link
                    method="post"
                    :href="route('admin.logout')"
                    as="button"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 rounded-lg hover:bg-red-100 dark:hover:bg-red-900/30 transition-colors text-sm font-medium"
                >
                    <span class="material-icons-outlined text-sm">logout</span>
                    Выйти
                </Link>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="lg:pl-64">
            <!-- Top Bar -->
            <header class="h-16 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between px-6">
                <button
                    @click="sidebarOpen = true"
                    class="lg:hidden text-slate-600 dark:text-slate-400"
                >
                    <span class="material-icons-outlined">menu</span>
                </button>
                
                <div class="flex-1"></div>

                <!-- Success Message -->
                <div
                    v-if="$page.props.flash?.message"
                    class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 animate-slide-in"
                >
                    <span class="material-icons-outlined text-sm">check_circle</span>
                    <span>{{ $page.props.flash.message }}</span>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-6">
                <slot />
            </main>
        </div>

        <!-- Overlay -->
        <div
            v-if="sidebarOpen"
            @click="sidebarOpen = false"
            class="fixed inset-0 bg-black/50 z-40 lg:hidden"
        ></div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const sidebarOpen = ref(false);

const roleLabel = computed(() => {
    const role = usePage().props.auth.user?.role;
    const labels = {
        admin: 'Администратор',
        manager: 'Менеджер',
        nutritionist: 'Нутрициолог',
        client: 'Клиент'
    };
    return labels[role] || 'Пользователь';
});

// NavLink Component
const NavLink = {
    props: ['href', 'active', 'icon', 'label'],
    template: `
        <Link
            :href="href"
            :class="[
                'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm font-medium',
                active
                    ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400'
                    : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700'
            ]"
        >
            <span class="material-icons-outlined text-lg">{{ icon }}</span>
            <span>{{ label }}</span>
        </Link>
    `,
    components: { Link }
};
</script>

<style scoped>
@keyframes slide-in {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.animate-slide-in {
    animation: slide-in 0.3s ease-out;
}
</style>
