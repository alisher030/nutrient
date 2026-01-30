<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto px-2 sm:px-4 py-4 sm:py-6">
            <!-- Tabs -->
            <div class="flex gap-2 sm:gap-4 mb-4 sm:mb-6 border-b border-slate-200 dark:border-slate-800 overflow-x-auto no-scrollbar -mx-2 sm:mx-0 px-2 sm:px-0">
                <button
                    @click="switchTab('protocols')"
                    :class="activeTab === 'protocols' ? 'border-b-2 border-primary text-primary' : 'text-slate-600 dark:text-slate-400'"
                    class="pb-2 sm:pb-3 px-2 sm:px-4 text-xs sm:text-sm md:text-base font-semibold transition-colors whitespace-nowrap flex-shrink-0"
                >
                    Топ протоколов
                </button>
                <button
                    @click="switchTab('nutritionists')"
                    :class="activeTab === 'nutritionists' ? 'border-b-2 border-primary text-primary' : 'text-slate-600 dark:text-slate-400'"
                    class="pb-2 sm:pb-3 px-2 sm:px-4 text-xs sm:text-sm md:text-base font-semibold transition-colors whitespace-nowrap flex-shrink-0"
                >
                    Топ нутрициологов
                </button>
            </div>

            <!-- Protocols Tab -->
            <div v-if="activeTab === 'protocols'" class="space-y-3 sm:space-y-4">
                <Link
                    v-for="protocol in protocols"
                    :key="protocol.id"
                    :href="`/protocols/${protocol.id}`"
                    class="block bg-gradient-to-br rounded-2xl p-4 sm:p-5 md:p-6 text-white hover:shadow-xl transition-shadow"
                    :style="`background: linear-gradient(135deg, ${protocol.gradient_from}, ${protocol.gradient_to})`"
                >
                    <div class="flex items-start gap-3 sm:gap-4">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="material-icons-outlined text-xl sm:text-2xl">{{ protocol.icon }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-base sm:text-lg md:text-xl font-bold mb-1 leading-tight">{{ protocol.title }}</h3>
                            <p v-if="protocol.subtitle" class="text-white/80 text-xs sm:text-sm mb-2">{{ protocol.subtitle }}</p>
                            <p class="text-white/90 text-xs sm:text-sm line-clamp-2">{{ protocol.description }}</p>
                        </div>
                        <span class="material-icons-outlined text-lg sm:text-xl flex-shrink-0">chevron_right</span>
                    </div>
                </Link>
            </div>

            <!-- Clients Tab -->
            <div v-if="activeTab === 'nutritionists'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div
                    v-for="client in clients"
                    :key="client.id"
                    class="bg-white dark:bg-slate-800 rounded-2xl p-4 sm:p-5 md:p-6 hover:shadow-lg transition-shadow"
                >
                    <div class="flex items-start gap-3 sm:gap-4">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 bg-slate-200 dark:bg-slate-700 rounded-full flex items-center justify-center flex-shrink-0 overflow-hidden">
                            <img
                                v-if="client.avatar"
                                :src="client.avatar"
                                :alt="client.name"
                                class="w-full h-full object-cover"
                            />
                            <span v-else class="material-icons-outlined text-slate-400 text-2xl sm:text-3xl">person</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white truncate">{{ client.name }}</h3>
                            </div>
                            <p v-if="client.email" class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mb-2 truncate">
                                {{ client.email }}
                            </p>
                            <div v-if="client.profile" class="flex flex-wrap gap-2 sm:gap-3 text-xs text-slate-500 dark:text-slate-400">
                                <span v-if="client.profile.age">{{ client.profile.age }} лет</span>
                                <span v-if="client.profile.gender">{{ client.profile.gender }}</span>
                                <span v-if="client.profile.height">{{ client.profile.height }} см</span>
                                <span v-if="client.profile.weight">{{ client.profile.weight }} кг</span>
                            </div>
                            <div v-else class="text-xs text-slate-400 dark:text-slate-500">
                                Профиль не заполнен
                            </div>
                        </div>
                    </div>
                    <div v-if="client.profile?.goals" class="mt-4">
                        <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 line-clamp-2">
                            <span class="font-semibold">Цели:</span> {{ client.profile.goals }}
                        </p>
                    </div>
                    <div class="mt-4 flex gap-2">
                        <button 
                            class="flex-1 bg-primary hover:bg-green-600 text-white py-2 rounded-xl font-medium transition-colors flex items-center justify-center gap-2 text-sm"
                        >
                            <span class="material-icons-outlined text-sm">visibility</span>
                            <span>Просмотр</span>
                        </button>
                        <button 
                            class="flex-1 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 py-2 rounded-xl font-medium transition-colors flex items-center justify-center gap-2 text-sm"
                        >
                            <span class="material-icons-outlined text-sm">chat</span>
                            <span>Чат</span>
                        </button>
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
    protocols: Array,
    clients: Array,
    activeTab: {
        type: String,
        default: 'protocols',
    },
});

const activeTab = ref(props.activeTab);

const switchTab = (tab) => {
    activeTab.value = tab;
    router.visit('/protocols', {
        data: { tab },
        preserveState: true,
        preserveScroll: true,
    });
};
</script>
