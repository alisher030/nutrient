<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">Все нутриенты и витамины</h1>
                <p class="text-slate-600 dark:text-slate-400">Выберите нутриент, чтобы посмотреть доступные продукты</p>
            </div>
            
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                <Link 
                    v-for="nutrient in nutrients" 
                    :key="nutrient.id"
                    :href="`/nutrients/${nutrient.slug}`"
                    class="flex flex-col items-center gap-3 p-4 rounded-2xl bg-white dark:bg-slate-800 hover:shadow-lg transition-all hover:scale-105"
                >
                    <div 
                        class="w-20 h-20 rounded-2xl flex items-center justify-center transition-transform"
                        :style="`background: ${nutrient.color}15`"
                    >
                        <span class="material-icons-outlined text-4xl" :style="`color: ${nutrient.color}`">
                            {{ nutrient.icon }}
                        </span>
                    </div>
                    <span class="text-xs font-medium uppercase tracking-wider text-slate-700 dark:text-slate-300 text-center line-clamp-2">
                        {{ nutrient.name }}
                    </span>
                </Link>
            </div>

            <div v-if="nutrients.length === 0" class="text-center py-12">
                <span class="material-icons-outlined text-slate-400 text-6xl mb-4">science</span>
                <p class="text-slate-600 dark:text-slate-400">Нутриенты скоро появятся</p>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    nutrients: {
        type: Array,
        required: true,
    },
});
</script>
