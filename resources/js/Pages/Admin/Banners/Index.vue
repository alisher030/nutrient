<template>
    <AdminLayout>
        <div class="mb-6">
            <div class="flex items-center justify-between mb-4">
                <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Управление баннерами</h1>
                <a 
                    :href="route('admin.banners.create')"
                    class="bg-primary text-white px-4 py-2 rounded-xl text-sm font-bold hover:bg-primary/90 transition"
                >
                    + Добавить баннер
                </a>
            </div>
        </div>

        <div v-if="banners.length === 0" class="text-center py-12 bg-slate-50 dark:bg-slate-800 rounded-3xl">
            <span class="material-icons-outlined text-slate-400 text-6xl mb-4">photo_library</span>
            <p class="text-slate-500 dark:text-slate-400">Нет баннеров. Создайте первый!</p>
        </div>

        <div v-else class="space-y-4">
            <div 
                v-for="banner in banners" 
                :key="banner.id"
                class="bg-white dark:bg-slate-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700"
            >
                <div class="flex items-start gap-4">
                    <!-- Preview -->
                    <div 
                        class="w-48 h-32 rounded-2xl p-4 text-white relative overflow-hidden shrink-0"
                        :style="{ background: `linear-gradient(to bottom right, ${banner.gradient_from}, ${banner.gradient_to})` }"
                    >
                        <h3 class="text-sm font-bold mb-1">{{ banner.title }}</h3>
                        <p class="text-xs text-white/80">{{ banner.description.substring(0, 50) }}...</p>
                        <span class="material-icons-outlined absolute -right-2 -bottom-2 text-white/20 text-[60px]">
                            {{ banner.icon }}
                        </span>
                    </div>

                    <!-- Details -->
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <h3 class="font-bold text-slate-800 dark:text-slate-100">{{ banner.title }}</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ banner.description }}</p>
                            </div>
                            <span 
                                :class="banner.is_active ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-600'"
                                class="px-3 py-1 rounded-full text-xs font-medium"
                            >
                                {{ banner.is_active ? 'Активен' : 'Неактивен' }}
                            </span>
                        </div>
                        
                        <div class="flex items-center gap-4 text-xs text-slate-500 dark:text-slate-400 mb-4">
                            <div>
                                <span class="font-medium">Ссылка:</span> 
                                {{ banner.link_url || 'Не указана' }}
                            </div>
                            <div>
                                <span class="font-medium">Порядок:</span> 
                                {{ banner.order }}
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2">
                            <a 
                                :href="route('admin.banners.edit', banner.id)"
                                class="bg-blue-500 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-blue-600 transition"
                            >
                                Редактировать
                            </a>
                            <button 
                                @click="deleteBanner(banner.id)"
                                class="bg-red-500 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-red-600 transition"
                            >
                                Удалить
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { router } from '@inertiajs/vue3';

defineProps({
    banners: {
        type: Array,
        required: true,
    },
});

const deleteBanner = (id) => {
    if (confirm('Вы уверены, что хотите удалить этот баннер?')) {
        router.delete(route('admin.banners.destroy', id));
    }
};
</script>
