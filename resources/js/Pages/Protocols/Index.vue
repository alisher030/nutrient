<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto px-2 sm:px-4 py-4 sm:py-6">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white mb-2">
                    Каталог протоколов
                </h1>
                <p class="text-slate-600 dark:text-slate-400">
                    Готовые протоколы от профессиональных нутрициологов
                </p>
            </div>

            <!-- Search -->
            <div class="mb-6">
                <div class="relative">
                    <span class="material-icons-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        search
                    </span>
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Поиск протоколов или авторов..."
                        class="w-full pl-12 pr-4 py-3 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent text-slate-900 dark:text-white"
                        @input="debouncedSearch"
                    />
                </div>
            </div>

            <!-- Tabs -->
            <div class="flex gap-2 sm:gap-4 mb-6 border-b border-slate-200 dark:border-slate-800 overflow-x-auto no-scrollbar">
                <button
                    @click="switchTab('all')"
                    :class="activeTab === 'all' ? 'border-b-2 border-primary text-primary' : 'text-slate-600 dark:text-slate-400'"
                    class="pb-3 px-4 text-sm font-semibold transition-colors whitespace-nowrap"
                >
                    Все протоколы
                </button>
                <button
                    @click="switchTab('system')"
                    :class="activeTab === 'system' ? 'border-b-2 border-primary text-primary' : 'text-slate-600 dark:text-slate-400'"
                    class="pb-3 px-4 text-sm font-semibold transition-colors whitespace-nowrap"
                >
                    Системные
                </button>
                <button
                    @click="switchTab('nutritionists')"
                    :class="activeTab === 'nutritionists' ? 'border-b-2 border-primary text-primary' : 'text-slate-600 dark:text-slate-400'"
                    class="pb-3 px-4 text-sm font-semibold transition-colors whitespace-nowrap"
                >
                    Нутрициологи
                </button>
            </div>

            <!-- All Protocols Tab (System + User) -->
            <div v-if="activeTab === 'all'">
                <!-- System Protocols Section -->
                <div v-if="systemProtocols.length > 0" class="mb-8">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                        <span class="material-icons-outlined text-primary">verified</span>
                        Системные протоколы
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <Link
                            v-for="protocol in systemProtocols"
                            :key="protocol.id"
                            :href="`/protocols/${protocol.id}`"
                            class="block bg-gradient-to-br rounded-2xl p-5 text-white hover:shadow-xl transition-all hover:scale-105"
                            :style="`background: linear-gradient(135deg, ${protocol.gradient_from}, ${protocol.gradient_to})`"
                        >
                            <div class="flex items-start gap-3 mb-3">
                                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <span class="material-icons-outlined text-2xl">{{ protocol.icon }}</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-lg font-bold mb-1 leading-tight">{{ protocol.title }}</h3>
                                    <p v-if="protocol.subtitle" class="text-white/80 text-sm">{{ protocol.subtitle }}</p>
                                </div>
                            </div>
                            <p class="text-white/90 text-sm line-clamp-2 mb-3">{{ protocol.description }}</p>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-white/80">{{ protocol.products_count }} продуктов</span>
                                <span class="material-icons-outlined">chevron_right</span>
                            </div>
                        </Link>
                    </div>
                </div>

                <!-- User Protocols Section -->
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                        <span class="material-icons-outlined text-primary">group</span>
                        Протоколы от нутрициологов
                    </h2>
                    
                    <div v-if="userProtocols.data.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                        <div
                            v-for="protocol in userProtocols.data"
                            :key="protocol.id"
                            class="bg-white dark:bg-slate-800 rounded-2xl p-5 hover:shadow-xl transition-all border border-slate-200 dark:border-slate-700"
                        >
                            <div 
                                class="bg-gradient-to-br rounded-xl p-4 text-white mb-4"
                                :style="`background: linear-gradient(135deg, ${protocol.gradient_from}, ${protocol.gradient_to})`"
                            >
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                                        <span class="material-icons-outlined text-xl">{{ protocol.icon }}</span>
                                    </div>
                                    <h3 class="text-lg font-bold flex-1 leading-tight">{{ protocol.title }}</h3>
                                </div>
                                <p v-if="protocol.description" class="text-white/90 text-sm line-clamp-2">
                                    {{ protocol.description }}
                                </p>
                            </div>

                            <!-- Author -->
                            <Link 
                                :href="`/users/${protocol.user.id}`"
                                class="flex items-center gap-3 mb-4 hover:bg-slate-50 dark:hover:bg-slate-700 -mx-2 px-2 py-2 rounded-lg transition-colors"
                            >
                                <div class="w-10 h-10 bg-slate-200 dark:bg-slate-700 rounded-full flex items-center justify-center overflow-hidden flex-shrink-0">
                                    <img
                                        v-if="protocol.user.avatar"
                                        :src="protocol.user.avatar"
                                        :alt="protocol.user.name"
                                        class="w-full h-full object-cover"
                                    />
                                    <span v-else class="material-icons-outlined text-slate-400">person</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">
                                            {{ protocol.user.name }}
                                        </p>
                                        <span 
                                            v-if="protocol.user.is_verified" 
                                            class="material-icons-outlined text-primary text-xs flex-shrink-0"
                                            title="Верифицированный специалист"
                                        >
                                            verified
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Автор протокола
                                    </p>
                                </div>
                            </Link>

                            <!-- Stats -->
                            <div class="flex items-center justify-between text-sm text-slate-600 dark:text-slate-400 mb-4">
                                <span class="flex items-center gap-1">
                                    <span class="material-icons-outlined text-sm">inventory_2</span>
                                    {{ protocol.products_count }} продуктов
                                </span>
                            </div>

                            <!-- Action Button -->
                            <Link
                                :href="`/user-protocols/${protocol.id}`"
                                class="w-full bg-primary hover:bg-green-600 text-white py-2.5 rounded-xl font-medium transition-colors flex items-center justify-center gap-2"
                            >
                                <span class="material-icons-outlined text-lg">visibility</span>
                                Подробнее
                            </Link>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div v-else class="text-center py-12 bg-slate-50 dark:bg-slate-800 rounded-2xl">
                        <span class="material-icons-outlined text-slate-400 text-6xl mb-4">science</span>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-2">
                            Протоколов не найдено
                        </h3>
                        <p class="text-slate-600 dark:text-slate-400">
                            Попробуйте изменить параметры поиска
                        </p>
                    </div>

                    <!-- Pagination -->
                    <div v-if="userProtocols.last_page > 1" class="mt-6 flex justify-center gap-2">
                        <Link
                            v-for="page in visiblePages"
                            :key="page"
                            :href="`/protocols?page=${page}&tab=all&search=${search}`"
                            :class="userProtocols.current_page === page ? 'bg-primary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300'"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-colors"
                        >
                            {{ page }}
                        </Link>
                    </div>
                </div>
            </div>

            <!-- System Protocols Tab -->
            <div v-if="activeTab === 'system'">
                <div v-if="systemProtocols.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <Link
                        v-for="protocol in systemProtocols"
                        :key="protocol.id"
                        :href="`/protocols/${protocol.id}`"
                        class="block bg-gradient-to-br rounded-2xl p-5 text-white hover:shadow-xl transition-all hover:scale-105"
                        :style="`background: linear-gradient(135deg, ${protocol.gradient_from}, ${protocol.gradient_to})`"
                    >
                        <div class="flex items-start gap-3 mb-3">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="material-icons-outlined text-2xl">{{ protocol.icon }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-lg font-bold mb-1 leading-tight">{{ protocol.title }}</h3>
                                <p v-if="protocol.subtitle" class="text-white/80 text-sm">{{ protocol.subtitle }}</p>
                            </div>
                        </div>
                        <p class="text-white/90 text-sm line-clamp-2 mb-3">{{ protocol.description }}</p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-white/80">{{ protocol.products_count }} продуктов</span>
                            <span class="material-icons-outlined">chevron_right</span>
                        </div>
                    </Link>
                </div>
                <div v-else class="text-center py-12 bg-slate-50 dark:bg-slate-800 rounded-2xl">
                    <span class="material-icons-outlined text-slate-400 text-6xl mb-4">science</span>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-2">
                        Системных протоколов не найдено
                    </h3>
                </div>
            </div>

            <!-- Nutritionists Tab -->
            <div v-if="activeTab === 'nutritionists'">
                <div v-if="nutritionists.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <Link
                        v-for="nutritionist in nutritionists"
                        :key="nutritionist.id"
                        :href="`/users/${nutritionist.id}`"
                        class="bg-white dark:bg-slate-800 rounded-2xl p-5 hover:shadow-lg transition-all border border-slate-200 dark:border-slate-700"
                    >
                        <div class="flex items-start gap-4 mb-4">
                            <div class="w-16 h-16 bg-slate-200 dark:bg-slate-700 rounded-full flex items-center justify-center overflow-hidden flex-shrink-0">
                                <img
                                    v-if="nutritionist.avatar"
                                    :src="nutritionist.avatar"
                                    :alt="nutritionist.name"
                                    class="w-full h-full object-cover"
                                />
                                <span v-else class="material-icons-outlined text-slate-400 text-3xl">person</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <h3 class="text-lg font-bold text-slate-900 dark:text-white truncate">
                                        {{ nutritionist.name }}
                                    </h3>
                                    <span 
                                        v-if="nutritionist.is_verified" 
                                        class="material-icons-outlined text-primary text-sm"
                                        title="Верифицированный специалист"
                                    >
                                        verified
                                    </span>
                                </div>
                                <p v-if="nutritionist.email" class="text-sm text-slate-600 dark:text-slate-400 truncate mb-2">
                                    {{ nutritionist.email }}
                                </p>
                                <div class="flex items-center gap-3 text-xs text-slate-500 dark:text-slate-400">
                                    <span class="flex items-center gap-1">
                                        <span class="material-icons-outlined text-sm">layers</span>
                                        {{ nutritionist.user_protocols_count }} протоколов
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div v-if="nutritionist.profile?.goals" class="mb-4">
                            <p class="text-sm text-slate-700 dark:text-slate-300 line-clamp-2">
                                {{ nutritionist.profile.goals }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between pt-3 border-t border-slate-200 dark:border-slate-700">
                            <span class="text-sm text-slate-600 dark:text-slate-400">
                                Посмотреть профиль
                            </span>
                            <span class="material-icons-outlined text-primary">arrow_forward</span>
                        </div>
                    </Link>
                </div>
                <div v-else class="text-center py-12 bg-slate-50 dark:bg-slate-800 rounded-2xl">
                    <span class="material-icons-outlined text-slate-400 text-6xl mb-4">people</span>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-2">
                        Нутрициологов не найдено
                    </h3>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    systemProtocols: Array,
    userProtocols: Object,
    nutritionists: Array,
    activeTab: {
        type: String,
        default: 'all',
    },
    search: {
        type: String,
        default: '',
    },
});

const activeTab = ref(props.activeTab);
const searchQuery = ref(props.search);

let debounceTimeout = null;

const debouncedSearch = () => {
    clearTimeout(debounceTimeout);
    debounceTimeout = setTimeout(() => {
        router.visit('/protocols', {
            data: { 
                search: searchQuery.value,
                tab: activeTab.value 
            },
            preserveState: true,
            preserveScroll: true,
        });
    }, 500);
};

const switchTab = (tab) => {
    activeTab.value = tab;
    router.visit('/protocols', {
        data: { 
            tab,
            search: searchQuery.value 
        },
        preserveState: true,
        preserveScroll: true,
    });
};

const visiblePages = computed(() => {
    const current = props.userProtocols.current_page;
    const total = props.userProtocols.last_page;
    
    if (total <= 7) {
        return Array.from({ length: total }, (_, i) => i + 1);
    }
    
    const pages = [];
    const start = Math.max(1, current - 2);
    const end = Math.min(total, current + 2);
    
    for (let i = start; i <= end; i++) {
        pages.push(i);
    }
    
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
</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
