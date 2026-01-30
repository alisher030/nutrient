<template>
    <div class="relative" v-click-outside="closeDropdown">
        <!-- Notification Button -->
        <button 
            @click="toggleDropdown"
            class="relative w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors"
        >
            <span class="material-icons-outlined text-slate-600 dark:text-slate-300">notifications</span>
            <span 
                v-if="unreadCount > 0" 
                class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-semibold"
            >
                {{ unreadCount > 99 ? '99+' : unreadCount }}
            </span>
        </button>

        <!-- Dropdown Menu -->
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 scale-95"
            enter-to-class="opacity-100 scale-100"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100 scale-100"
            leave-to-class="opacity-0 scale-95"
        >
            <div 
                v-if="isOpen"
                class="absolute right-0 mt-2 w-96 max-w-[calc(100vw-2rem)] bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 z-50 overflow-hidden"
            >
                <!-- Header -->
                <div class="p-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">Уведомления</h3>
                        <p v-if="unreadCount > 0" class="text-xs text-slate-500 dark:text-slate-400">
                            {{ unreadCount }} непрочитанных
                        </p>
                    </div>
                    <Link
                        v-if="notifications.length > 0"
                        @click="closeDropdown"
                        :href="route('notifications.mark-all-read')"
                        method="post"
                        as="button"
                        class="text-xs text-primary hover:text-green-600 font-medium"
                    >
                        Прочитать все
                    </Link>
                </div>

                <!-- Notifications List -->
                <div class="max-h-96 overflow-y-auto">
                    <div v-if="notifications.length === 0" class="p-8 text-center">
                        <span class="material-icons-outlined text-slate-400 text-5xl mb-3">notifications_none</span>
                        <p class="text-slate-600 dark:text-slate-400 text-sm">Нет уведомлений</p>
                    </div>

                    <Link
                        v-for="notification in notifications"
                        :key="notification.id"
                        :href="route('notifications.mark-read', notification.id)"
                        method="post"
                        as="button"
                        @click="closeDropdown"
                        class="w-full text-left px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700 last:border-0 transition-colors"
                        :class="!notification.is_read ? 'bg-blue-50/50 dark:bg-blue-900/10' : ''"
                    >
                        <div class="flex gap-3">
                            <!-- Icon -->
                            <div 
                                class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0"
                                :class="getTypeColorClass(notification.type)"
                            >
                                <span 
                                    class="material-icons-outlined text-lg"
                                    :class="getTypeIconColorClass(notification.type)"
                                >
                                    {{ notification.icon || getDefaultIcon(notification.type) }}
                                </span>
                            </div>

                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2 mb-1">
                                    <h4 class="font-semibold text-sm text-slate-900 dark:text-white">
                                        {{ notification.title }}
                                    </h4>
                                    <span 
                                        v-if="!notification.is_read"
                                        class="w-2 h-2 bg-primary rounded-full flex-shrink-0 mt-1"
                                    ></span>
                                </div>
                                <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-2 mb-1">
                                    {{ notification.message }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-500">
                                    {{ formatTime(notification.created_at) }}
                                </p>
                            </div>
                        </div>
                    </Link>
                </div>

                <!-- Footer -->
                <div 
                    v-if="notifications.length > 0"
                    class="p-3 border-t border-slate-200 dark:border-slate-700 text-center"
                >
                    <Link
                        href="/notifications"
                        @click="closeDropdown"
                        class="text-sm text-primary hover:text-green-600 font-medium"
                    >
                        Все уведомления →
                    </Link>
                </div>
            </div>
        </Transition>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const isOpen = ref(false);
const notifications = ref([]);
const unreadCount = ref(0);

const toggleDropdown = () => {
    isOpen.value = !isOpen.value;
    if (isOpen.value) {
        loadNotifications();
    }
};

const closeDropdown = () => {
    isOpen.value = false;
};

const loadNotifications = async () => {
    try {
        const response = await fetch('/api/notifications/recent');
        const data = await response.json();
        notifications.value = data.notifications;
        unreadCount.value = data.unreadCount;
    } catch (error) {
        console.error('Error loading notifications:', error);
    }
};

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

const formatTime = (dateString) => {
    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now - date) / 1000);

    if (diffInSeconds < 60) return 'только что';
    if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} мин назад`;
    if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} ч назад`;
    if (diffInSeconds < 604800) return `${Math.floor(diffInSeconds / 86400)} д назад`;

    return date.toLocaleDateString('ru-RU', { 
        day: 'numeric', 
        month: 'short' 
    });
};

// Click outside directive
const vClickOutside = {
    mounted(el, binding) {
        el.clickOutsideEvent = (event) => {
            if (!(el === event.target || el.contains(event.target))) {
                binding.value();
            }
        };
        document.addEventListener('click', el.clickOutsideEvent);
    },
    unmounted(el) {
        document.removeEventListener('click', el.clickOutsideEvent);
    },
};

// Загрузить уведомления при монтировании
onMounted(() => {
    loadNotifications();
    
    // Обновлять каждые 30 секунд
    setInterval(loadNotifications, 30000);
});

// Обновить при навигации
router.on('navigate', () => {
    loadNotifications();
});
</script>
