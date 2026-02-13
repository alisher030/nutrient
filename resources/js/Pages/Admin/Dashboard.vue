<template>
    <AdminLayout>
        <div class="space-y-6">
            <!-- Page Header -->
            <div>
                <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">
                    Dashboard
                </h1>
                <p class="text-slate-600 dark:text-slate-400">
                    Обзор системы и статистика
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Users -->
                <StatCard
                    title="Всего пользователей"
                    :value="stats.users_total"
                    :change="stats.users_today"
                    change-label="сегодня"
                    icon="people"
                    icon-color="blue"
                />

                <!-- Products -->
                <StatCard
                    title="Продуктов"
                    :value="stats.products_total"
                    icon="inventory_2"
                    icon-color="green"
                />

                <!-- Posts -->
                <StatCard
                    title="Постов в ленте"
                    :value="stats.posts_total"
                    icon="article"
                    icon-color="purple"
                />

                <!-- Active Banners -->
                <StatCard
                    title="Активных баннеров"
                    :value="stats.banners_active"
                    icon="view_carousel"
                    icon-color="orange"
                />
            </div>

            <!-- Activity Chart -->
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-6">
                    Активность за последние 7 дней
                </h2>
                <div class="h-64 flex items-end justify-between gap-2">
                    <div
                        v-for="(day, index) in activityData"
                        :key="index"
                        class="flex-1 flex flex-col items-center gap-2"
                    >
                        <div class="flex-1 w-full flex items-end gap-0.5">
                            <!-- Users Bar -->
                            <div
                                class="flex-1 bg-blue-500 rounded-t transition-all hover:bg-blue-600 cursor-pointer relative group"
                                :style="{ height: `${Math.max((day.users / maxActivity) * 100, 3)}%` }"
                                :title="`${day.users} пользователей`"
                            >
                                <span class="absolute -top-6 left-1/2 -translate-x-1/2 text-xs font-medium text-slate-600 dark:text-slate-400 opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                                    {{ day.users }}
                                </span>
                            </div>
                            <!-- Posts Bar -->
                            <div
                                class="flex-1 bg-purple-500 rounded-t transition-all hover:bg-purple-600 cursor-pointer relative group"
                                :style="{ height: `${Math.max((day.posts / maxActivity) * 100, 3)}%` }"
                                :title="`${day.posts} постов`"
                            >
                                <span class="absolute -top-6 left-1/2 -translate-x-1/2 text-xs font-medium text-slate-600 dark:text-slate-400 opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                                    {{ day.posts }}
                                </span>
                            </div>
                            <!-- Favorites Bar -->
                            <div
                                class="flex-1 bg-amber-500 rounded-t transition-all hover:bg-amber-600 cursor-pointer relative group"
                                :style="{ height: `${Math.max((day.favorites / maxActivity) * 100, 3)}%` }"
                                :title="`${day.favorites} избранных`"
                            >
                                <span class="absolute -top-6 left-1/2 -translate-x-1/2 text-xs font-medium text-slate-600 dark:text-slate-400 opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                                    {{ day.favorites }}
                                </span>
                            </div>
                            <!-- Protocols Bar -->
                            <div
                                class="flex-1 bg-green-500 rounded-t transition-all hover:bg-green-600 cursor-pointer relative group"
                                :style="{ height: `${Math.max((day.protocols / maxActivity) * 100, 3)}%` }"
                                :title="`${day.protocols} протоколов`"
                            >
                                <span class="absolute -top-6 left-1/2 -translate-x-1/2 text-xs font-medium text-slate-600 dark:text-slate-400 opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                                    {{ day.protocols }}
                                </span>
                            </div>
                        </div>
                        <span class="text-xs font-medium text-slate-500 dark:text-slate-400">
                            {{ day.date }}
                        </span>
                    </div>
                </div>
                <div class="flex items-center justify-center flex-wrap gap-4 mt-6 pt-6 border-t border-slate-200 dark:border-slate-700">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-blue-500 rounded"></div>
                        <span class="text-sm text-slate-600 dark:text-slate-400">Пользователи</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-purple-500 rounded"></div>
                        <span class="text-sm text-slate-600 dark:text-slate-400">Посты</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-amber-500 rounded"></div>
                        <span class="text-sm text-slate-600 dark:text-slate-400">Избранное</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-green-500 rounded"></div>
                        <span class="text-sm text-slate-600 dark:text-slate-400">Протоколы</span>
                    </div>
                </div>
            </div>

            <!-- Recent Users -->
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                        Последние пользователи
                    </h2>
                    <Link
                        :href="route('admin.users.index')"
                        class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300"
                    >
                        Посмотреть всех →
                    </Link>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50 dark:bg-slate-700/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Пользователь
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Контакты
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Роль
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Дата регистрации
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            <tr
                                v-for="user in recentUsers"
                                :key="user.id"
                                class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors"
                            >
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full flex items-center justify-center">
                                            <span class="material-icons-outlined text-white text-lg">person</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-slate-900 dark:text-white">
                                                {{ user.name }}
                                            </p>
                                            <p v-if="user.is_pro" class="text-xs text-amber-600 dark:text-amber-400 flex items-center gap-1">
                                                <span class="material-icons-outlined text-xs">workspace_premium</span>
                                                PRO
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <p class="text-sm text-slate-900 dark:text-white">{{ user.email }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ user.phone }}</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="[
                                        'inline-flex px-2 py-1 text-xs font-medium rounded-full',
                                        getRoleBadgeClass(user.role)
                                    ]">
                                        {{ user.role_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                                    {{ user.created_at }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    stats: Object,
    recentUsers: Array,
    activityData: Array,
});

const maxActivity = computed(() => {
    const allValues = props.activityData.flatMap(d => [
        d.users || 0, 
        d.posts || 0, 
        d.favorites || 0, 
        d.protocols || 0
    ]);
    return Math.max(...allValues, 1);
});

const getRoleBadgeClass = (role) => {
    const classes = {
        admin: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
        manager: 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400',
        nutritionist: 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
        client: 'bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-400',
    };
    return classes[role] || classes.client;
};

// StatCard Component
const StatCard = {
    props: ['title', 'value', 'change', 'changeLabel', 'icon', 'iconColor'],
    template: `
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <div :class="[
                    'w-12 h-12 rounded-lg flex items-center justify-center',
                    iconColor === 'blue' && 'bg-blue-100 dark:bg-blue-900/30',
                    iconColor === 'green' && 'bg-green-100 dark:bg-green-900/30',
                    iconColor === 'purple' && 'bg-purple-100 dark:bg-purple-900/30',
                    iconColor === 'orange' && 'bg-orange-100 dark:bg-orange-900/30',
                ]">
                    <span :class="[
                        'material-icons-outlined text-2xl',
                        iconColor === 'blue' && 'text-blue-600 dark:text-blue-400',
                        iconColor === 'green' && 'text-green-600 dark:text-green-400',
                        iconColor === 'purple' && 'text-purple-600 dark:text-purple-400',
                        iconColor === 'orange' && 'text-orange-600 dark:text-orange-400',
                    ]">{{ icon }}</span>
                </div>
            </div>
            <h3 class="text-sm font-medium text-slate-600 dark:text-slate-400 mb-1">
                {{ title }}
            </h3>
            <p class="text-3xl font-bold text-slate-900 dark:text-white">
                {{ value }}
            </p>
            <p v-if="change !== undefined" class="text-sm text-green-600 dark:text-green-400 mt-2">
                +{{ change }} {{ changeLabel }}
            </p>
        </div>
    `,
};
</script>
