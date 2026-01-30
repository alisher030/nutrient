<template>
    <AppLayout>
        <div class="max-w-md mx-auto bg-white dark:bg-slate-900 min-h-screen">
            <!-- Header -->
            <div class="sticky top-0 bg-white dark:bg-slate-900 z-20 px-4 py-4 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center justify-between">
                    <!-- Logo -->
                    <div class="w-10 h-10 bg-teal-500 rounded-xl flex items-center justify-center">
                        <span class="text-white font-bold text-lg">J</span>
                    </div>

                    <!-- Title -->
                    <h1 class="flex-1 text-center text-base font-bold text-slate-900 dark:text-white">
                        Управление
                    </h1>

                    <!-- Actions -->
                    <div class="flex items-center gap-2">
                        <button class="w-10 h-10 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full transition-colors">
                            <span class="material-icons-outlined text-xl">notifications</span>
                        </button>
                        <button class="w-10 h-10 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full transition-colors">
                            <span class="material-icons-outlined text-xl">settings</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="px-4 py-6">
                <!-- Profile Header -->
                <div class="flex flex-col items-center text-center mb-6">
                    <!-- Avatar with Online Badge -->
                    <div class="relative mb-4">
                        <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-white dark:border-slate-800 shadow-lg">
                            <img
                                :src="expert.avatar"
                                :alt="expert.name"
                                class="w-full h-full object-cover"
                            />
                        </div>
                        <!-- Online Badge -->
                        <div v-if="expert.is_online" class="absolute bottom-1 right-1 w-6 h-6 bg-purple-500 rounded-full border-2 border-white dark:border-slate-900 flex items-center justify-center">
                            <span class="material-icons-outlined text-white text-xs">check</span>
                        </div>
                    </div>

                    <!-- Name & Title -->
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">
                        {{ expert.name }}, {{ expert.title }}
                    </h2>

                    <!-- Subtitle -->
                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">
                        Эксперт по долголетию и здоровью
                    </p>

                    <!-- Subscribe Button -->
                    <button
                        @click="toggleSubscribe"
                        class="flex items-center justify-center gap-2 px-6 py-2.5 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-900 dark:text-white rounded-xl font-semibold transition-colors border border-slate-200 dark:border-slate-700 mb-6"
                    >
                        <span class="material-icons-outlined text-lg">person_add</span>
                        Подписаться
                    </button>
                </div>

                <!-- Professional Panel -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">
                            Профессиональная панель
                        </h3>
                        <button class="text-slate-400 dark:text-slate-500">
                            <span class="material-icons-outlined text-xl">expand_more</span>
                        </button>
                    </div>

                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">
                        за последние 30 дней
                    </p>

                    <!-- Professional Panel Stats -->
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Audience -->
                        <div>
                            <p class="text-2xl font-bold text-slate-900 dark:text-white mb-1">
                                {{ formatNumber(expert.stats.audience) }}
                                <span class="text-sm font-semibold text-green-600 dark:text-green-400">
                                    +{{ expert.stats.audience_change }}%
                                </span>
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Охваченная аудитория
                            </p>
                        </div>

                        <!-- Interactions -->
                        <div>
                            <p class="text-2xl font-bold text-slate-900 dark:text-white mb-1">
                                {{ formatNumber(expert.stats.interactions) }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Взаимодействия
                            </p>
                        </div>

                        <!-- Followers -->
                        <div>
                            <p class="text-2xl font-bold text-slate-900 dark:text-white mb-1">
                                {{ formatNumber(expert.stats.followers) }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Всего подписчиков
                            </p>
                        </div>

                        <!-- Consultations -->
                        <div>
                            <p class="text-2xl font-bold text-slate-900 dark:text-white mb-1">
                                {{ formatNumber(expert.stats.consultations) }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Сохранение
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <!-- Add Protocol -->
                    <button class="flex flex-col items-center justify-center py-6 bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center mb-3">
                            <span class="material-icons-outlined text-blue-600 dark:text-blue-400 text-2xl">add_circle</span>
                        </div>
                        <span class="text-sm font-semibold text-slate-900 dark:text-white">
                            Добавить протокол
                        </span>
                    </button>

                    <!-- Write Article -->
                    <button class="flex flex-col items-center justify-center py-6 bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center mb-3">
                            <span class="material-icons-outlined text-purple-600 dark:text-purple-400 text-2xl">article</span>
                        </div>
                        <span class="text-sm font-semibold text-slate-900 dark:text-white">
                            Написать статью
                        </span>
                    </button>
                </div>

                <!-- My Protocols Section -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">
                            Мои протоколы
                        </h3>
                        <Link href="/protocols" class="text-sm font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700">
                            ВСЕ
                        </Link>
                    </div>

                    <div class="space-y-3">
                        <div
                            v-for="protocol in protocols"
                            :key="protocol.id"
                            class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200 dark:border-slate-700 cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
                            @click="openProtocol(protocol.id)"
                        >
                            <div class="flex items-start gap-4">
                                <!-- Icon -->
                                <div class="w-12 h-12 bg-slate-100 dark:bg-slate-700 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <span class="material-icons-outlined text-slate-600 dark:text-slate-400 text-xl">description</span>
                                </div>

                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-sm text-slate-900 dark:text-white mb-1">
                                        {{ protocol.title }}
                                    </h4>
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="px-2 py-0.5 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-semibold rounded">
                                            Опубликовано
                                        </span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">
                                            12 мин
                                        </span>
                                    </div>
                                </div>

                                <!-- More Button -->
                                <button class="text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-300">
                                    <span class="material-icons-outlined text-xl">more_horiz</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- My Articles Section -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">
                            Мои статьи
                        </h3>
                        <Link href="/articles" class="text-sm font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700">
                            ВСЕ
                        </Link>
                    </div>

                    <div class="space-y-3">
                        <!-- Article 1 -->
                        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200 dark:border-slate-700 cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                            <div class="flex items-start gap-4">
                                <!-- Icon -->
                                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <span class="material-icons-outlined text-blue-600 dark:text-blue-400 text-xl">article</span>
                                </div>

                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-sm text-slate-900 dark:text-white mb-1">
                                        Роль сна в метаболическом здоровье
                                    </h4>
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="px-2 py-0.5 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-semibold rounded">
                                            Опубликовано
                                        </span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">
                                            1.2K прочтений
                                        </span>
                                    </div>
                                </div>

                                <!-- More Button -->
                                <button class="text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-300">
                                    <span class="material-icons-outlined text-xl">more_horiz</span>
                                </button>
                            </div>
                        </div>

                        <!-- Article 2 -->
                        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200 dark:border-slate-700 cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                            <div class="flex items-start gap-4">
                                <!-- Icon -->
                                <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <span class="material-icons-outlined text-purple-600 dark:text-purple-400 text-xl">science</span>
                                </div>

                                <!-- Content -->
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-sm text-slate-900 dark:text-white mb-1">
                                        Новые исследования NAD+
                                    </h4>
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="px-2 py-0.5 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 text-xs font-semibold rounded">
                                            Черновик
                                        </span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">
                                            3 дней назад
                                        </span>
                                    </div>
                                </div>

                                <!-- More Button -->
                                <button class="text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-300">
                                    <span class="material-icons-outlined text-xl">more_horiz</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Expert Stack Section -->
                <div class="mb-20">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">
                            Сборка эксперта
                        </h3>
                        <button class="text-sm font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700">
                            Смотреть все →
                        </button>
                    </div>

                    <!-- Products Grid -->
                    <div class="flex gap-3 overflow-x-auto no-scrollbar pb-2">
                        <div
                            v-for="product in expertStack"
                            :key="product.id"
                            class="flex-shrink-0 w-24 h-24 rounded-2xl overflow-hidden cursor-pointer hover:opacity-80 transition-opacity"
                        >
                            <img
                                :src="product.image"
                                alt="Product"
                                class="w-full h-full object-cover"
                            />
                        </div>
                    </div>

                    <!-- Counts -->
                    <div class="flex items-center gap-6 mt-4 text-xs font-semibold text-slate-600 dark:text-slate-400">
                        <span>14 ПРОДУКТОВ</span>
                        <span>76 НУТРИЕНТОВ</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Navigation -->
            <div class="fixed bottom-0 left-0 right-0 bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 z-30">
                <div class="max-w-md mx-auto px-4 py-3">
                    <div class="flex items-center justify-around">
                        <!-- Home -->
                        <Link href="/" class="flex flex-col items-center gap-1 text-slate-400 dark:text-slate-500 hover:text-slate-900 dark:hover:text-white transition-colors">
                            <span class="material-icons-outlined text-2xl">home</span>
                            <span class="text-xs font-medium">Главная</span>
                        </Link>

                        <!-- Catalog -->
                        <Link href="/catalog" class="flex flex-col items-center gap-1 text-slate-400 dark:text-slate-500 hover:text-slate-900 dark:hover:text-white transition-colors">
                            <span class="material-icons-outlined text-2xl">apps</span>
                            <span class="text-xs font-medium">Каталог</span>
                        </Link>

                        <!-- Feed -->
                        <Link href="/feed" class="flex flex-col items-center gap-1 text-teal-500 dark:text-teal-400">
                            <span class="material-icons text-2xl">grid_view</span>
                            <span class="text-xs font-semibold">Лента</span>
                        </Link>

                        <!-- Research -->
                        <Link href="/research" class="flex flex-col items-center gap-1 text-slate-400 dark:text-slate-500 hover:text-slate-900 dark:hover:text-white transition-colors">
                            <span class="material-icons-outlined text-2xl">person</span>
                            <span class="text-xs font-medium">Исследование</span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    expert: Object,
    protocols: Array,
    expertStack: Array,
});

const isSubscribed = ref(false);

const formatNumber = (num) => {
    if (num >= 1000) {
        return (num / 1000).toFixed(1) + 'K';
    }
    return num;
};

const toggleSubscribe = () => {
    isSubscribed.value = !isSubscribed.value;
    // TODO: Отправить запрос на сервер
    console.log('Subscribe toggled:', isSubscribed.value);
};

const openProtocol = (id) => {
    router.visit(`/protocols/${id}`);
};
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
