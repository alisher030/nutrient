<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto px-4 py-6">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Уведомления</h1>
                    <p v-if="unreadCount > 0" class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                        {{ unreadCount }} непрочитанных
                    </p>
                </div>
                
                <div class="flex gap-2">
                    <Link
                        v-if="notifications.data.length > 0"
                        :href="route('notifications.mark-all-read')"
                        method="post"
                        as="button"
                        class="px-4 py-2 text-sm bg-primary hover:bg-green-600 text-white rounded-xl font-medium transition-colors"
                    >
                        Прочитать все
                    </Link>
                    <Link
                        v-if="notifications.data.length > 0"
                        :href="route('notifications.destroy-all')"
                        method="delete"
                        as="button"
                        @click="confirmDeleteAll"
                        class="px-4 py-2 text-sm bg-red-500 hover:bg-red-600 text-white rounded-xl font-medium transition-colors"
                    >
                        Очистить все
                    </Link>
                </div>
            </div>

            <!-- Notifications List -->
            <div v-if="notifications.data.length > 0" class="space-y-3">
                <div
                    v-for="notification in notifications.data"
                    :key="notification.id"
                    class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 overflow-hidden transition-all hover:shadow-md"
                    :class="!notification.is_read ? 'ring-2 ring-primary/20' : ''"
                >
                    <div class="p-4">
                        <div class="flex gap-4">
                            <!-- Icon -->
                            <div 
                                class="w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0"
                                :class="getTypeColorClass(notification.type)"
                            >
                                <span 
                                    class="material-icons-outlined text-xl"
                                    :class="getTypeIconColorClass(notification.type)"
                                >
                                    {{ notification.icon || getDefaultIcon(notification.type) }}
                                </span>
                            </div>

                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-3 mb-2">
                                    <h3 class="font-semibold text-lg text-slate-900 dark:text-white">
                                        {{ notification.title }}
                                    </h3>
                                    <span 
                                        v-if="!notification.is_read"
                                        class="px-2 py-1 bg-primary/10 text-primary text-xs rounded-full font-medium"
                                    >
                                        Новое
                                    </span>
                                </div>
                                <p class="text-slate-700 dark:text-slate-300 mb-3 leading-relaxed">
                                    {{ notification.message }}
                                </p>
                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-sm text-slate-500 dark:text-slate-400">
                                        {{ formatDateTime(notification.created_at) }}
                                    </span>
                                    <div class="flex gap-2">
                                        <Link
                                            v-if="notification.link_url && !notification.is_read"
                                            :href="route('notifications.mark-read', notification.id)"
                                            method="post"
                                            as="button"
                                            class="px-4 py-2 text-sm bg-primary hover:bg-green-600 text-white rounded-lg font-medium transition-colors"
                                        >
                                            {{ notification.link_text || 'Перейти' }}
                                        </Link>
                                        <a
                                            v-else-if="notification.link_url"
                                            :href="notification.link_url"
                                            class="px-4 py-2 text-sm bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 rounded-lg font-medium transition-colors"
                                        >
                                            {{ notification.link_text || 'Перейти' }}
                                        </a>
                                        <Link
                                            :href="route('notifications.destroy', notification.id)"
                                            method="delete"
                                            as="button"
                                            @click="confirmDelete"
                                            class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors"
                                        >
                                            <span class="material-icons-outlined text-lg">delete</span>
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-16">
                <div class="w-24 h-24 mx-auto bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mb-4">
                    <span class="material-icons-outlined text-slate-400 text-5xl">notifications_none</span>
                </div>
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-2">
                    Нет уведомлений
                </h2>
                <p class="text-slate-600 dark:text-slate-400 mb-6">
                    Здесь будут отображаться важные обновления и информация
                </p>
                <Link
                    href="/"
                    class="inline-flex items-center gap-2 bg-primary hover:bg-green-600 text-white px-6 py-3 rounded-xl font-medium transition-colors"
                >
                    <span class="material-icons-outlined">home</span>
                    На главную
                </Link>
            </div>

            <!-- Pagination -->
            <div v-if="notifications.last_page > 1" class="mt-8 flex justify-center gap-1.5 sm:gap-2 overflow-x-auto no-scrollbar pb-2">
                <template v-for="page in visiblePages" :key="page">
                    <Link
                        v-if="page !== '...'"
                        :href="`/notifications?page=${page}`"
                        :class="notifications.current_page === page ? 'bg-primary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300'"
                        class="px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition-colors hover:bg-opacity-80 min-w-[36px] sm:min-w-[auto] text-center flex items-center justify-center"
                    >
                        {{ page }}
                    </Link>
                    <span
                        v-else
                        class="px-2 text-slate-400 dark:text-slate-500 text-xs sm:text-sm"
                    >
                        {{ page }}
                    </span>
                </template>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    notifications: Object,
});

const unreadCount = computed(() => {
    return props.notifications.data.filter(n => !n.is_read).length;
});

const visiblePages = computed(() => {
    const current = props.notifications.current_page;
    const total = props.notifications.last_page;
    
    // На мобильных показываем максимум 5 страниц (текущая + по 2 с каждой стороны)
    // На десктопе показываем все страницы
    if (total <= 7) {
        // Если страниц мало, показываем все
        return Array.from({ length: total }, (_, i) => i + 1);
    }
    
    // На мобильных показываем только текущую и соседние
    const pages = [];
    const start = Math.max(1, current - 2);
    const end = Math.min(total, current + 2);
    
    for (let i = start; i <= end; i++) {
        pages.push(i);
    }
    
    // Добавляем первую и последнюю страницу если их нет
    if (start > 1) {
        pages.unshift(1);
        if (start > 2) pages.splice(1, 0, '...');
    }
    if (end < total) {
        if (end < total - 1) pages.push('...');
        pages.push(total);
    }
    
    return pages;
});

const getTypeColorClass = (type) => {
    const colors = {
        success: 'bg-green-100 dark:bg-green-900/20',
        warning: 'bg-yellow-100 dark:bg-yellow-900/20',
        error: 'bg-red-100 dark:bg-red-900/20',
        info: 'bg-blue-100 dark:bg-blue-900/20',
    };
    return colors[type] || colors.info;
};

const getTypeIconColorClass = (type) => {
    const colors = {
        success: 'text-green-600 dark:text-green-400',
        warning: 'text-yellow-600 dark:text-yellow-400',
        error: 'text-red-600 dark:text-red-400',
        info: 'text-blue-600 dark:text-blue-400',
    };
    return colors[type] || colors.info;
};

const getDefaultIcon = (type) => {
    const icons = {
        success: 'check_circle',
        warning: 'warning',
        error: 'error',
        info: 'info',
    };
    return icons[type] || 'notifications';
};

const formatDateTime = (dateString) => {
    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now - date) / 1000);

    if (diffInSeconds < 60) return 'только что';
    if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} мин назад`;
    if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} ч назад`;
    
    return date.toLocaleString('ru-RU', { 
        day: 'numeric', 
        month: 'long',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const confirmDelete = (e) => {
    if (!confirm('Удалить это уведомление?')) {
        e.preventDefault();
    }
};

const confirmDeleteAll = (e) => {
    if (!confirm('Удалить все уведомления? Это действие нельзя отменить.')) {
        e.preventDefault();
    }
};
</script>
