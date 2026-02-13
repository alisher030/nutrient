<template>
    <AdminLayout>
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center justify-between mb-2">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Нутриенты</h1>
                    <p class="text-slate-600 dark:text-slate-400 mt-1">Управление витаминами и добавками</p>
                </div>
                <Link
                    :href="route('admin.nutrients.create')"
                    class="flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors"
                >
                    <span class="material-icons-outlined text-sm">add</span>
                    <span>Добавить нутриент</span>
                </Link>
            </div>
        </div>

        <!-- Search -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 mb-6">
            <form @submit.prevent="search" class="flex gap-3">
                <input
                    v-model="form.search"
                    type="text"
                    placeholder="Поиск по названию или описанию..."
                    class="flex-1 px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                <button
                    type="submit"
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors"
                >
                    Поиск
                </button>
            </form>
        </div>

        <!-- Nutrients Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div
                v-for="nutrient in nutrients.data"
                :key="nutrient.id"
                class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 hover:shadow-lg transition-shadow"
            >
                <!-- Icon & Name -->
                <div class="flex items-center gap-4 mb-4">
                    <div
                        class="w-16 h-16 rounded-2xl flex items-center justify-center text-white"
                        :style="{ backgroundColor: nutrient.color }"
                    >
                        <span class="material-icons-outlined text-2xl">{{ nutrient.icon }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white truncate">
                            {{ nutrient.name }}
                        </h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            /nutrients/{{ nutrient.slug }}
                        </p>
                    </div>
                </div>

                <!-- Description -->
                <p class="text-slate-600 dark:text-slate-400 text-sm mb-4 line-clamp-2">
                    {{ nutrient.description }}
                </p>

                <!-- Actions -->
                <div class="flex gap-2">
                    <Link
                        :href="route('admin.nutrients.edit', nutrient.id)"
                        class="flex-1 flex items-center justify-center gap-2 px-3 py-2 bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/30 transition-colors text-sm"
                    >
                        <span class="material-icons-outlined text-sm">edit</span>
                        <span>Изменить</span>
                    </Link>
                    <button
                        @click="deleteNutrient(nutrient.id)"
                        class="flex items-center justify-center gap-2 px-3 py-2 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 rounded-lg hover:bg-red-100 dark:hover:bg-red-900/30 transition-colors text-sm"
                    >
                        <span class="material-icons-outlined text-sm">delete</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div
            v-if="nutrients.data.length === 0"
            class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-12 text-center"
        >
            <span class="material-icons-outlined text-6xl text-slate-300 dark:text-slate-600 mb-4">science</span>
            <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-2">Нутриенты не найдены</h3>
            <p class="text-slate-600 dark:text-slate-400 mb-6">
                {{ filters.search ? 'Попробуйте изменить параметры поиска' : 'Создайте первый нутриент' }}
            </p>
            <Link
                v-if="!filters.search"
                :href="route('admin.nutrients.create')"
                class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors"
            >
                <span class="material-icons-outlined text-sm">add</span>
                <span>Добавить нутриент</span>
            </Link>
        </div>

        <!-- Pagination -->
        <div v-if="nutrients.data.length > 0" class="mt-6 flex items-center justify-between">
            <div class="text-sm text-slate-600 dark:text-slate-400">
                Показано {{ nutrients.from }}-{{ nutrients.to }} из {{ nutrients.total }}
            </div>
            <div class="flex gap-2">
                <Link
                    v-for="link in nutrients.links"
                    :key="link.label"
                    :href="link.url"
                    :class="[
                        'px-4 py-2 rounded-lg text-sm transition-colors',
                        link.active
                            ? 'bg-blue-600 text-white'
                            : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700',
                        !link.url && 'opacity-50 cursor-not-allowed'
                    ]"
                    :disabled="!link.url"
                    v-html="link.label"
                />
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    nutrients: Object,
    filters: Object,
});

const form = ref({
    search: props.filters.search || '',
});

const search = () => {
    router.get(route('admin.nutrients.index'), { search: form.value.search }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const deleteNutrient = (id) => {
    if (confirm('Вы уверены, что хотите удалить этот нутриент?')) {
        router.delete(route('admin.nutrients.destroy', id), {
            preserveScroll: true,
        });
    }
};
</script>
