<template>
    <AdminLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Товары</h1>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                        Управление товарами и продуктами
                    </p>
                </div>
                <Link
                    :href="route('admin.products.create')"
                    class="flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors"
                >
                    <span class="material-icons-outlined text-sm">add</span>
                    Добавить товар
                </Link>
            </div>

            <!-- Filters -->
            <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border border-slate-200 dark:border-slate-700">
                <form @submit.prevent="applyFilters" class="flex gap-4">
                    <div class="flex-1">
                        <input
                            v-model="form.search"
                            type="text"
                            placeholder="Поиск по названию..."
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                        />
                    </div>
                    <select
                        v-model="form.category"
                        class="px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                    >
                        <option value="">Все категории</option>
                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                            {{ cat.name }}
                        </option>
                    </select>
                    <button
                        type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors"
                    >
                        Фильтр
                    </button>
                    <button
                        v-if="hasFilters"
                        type="button"
                        @click="clearFilters"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 rounded-lg transition-colors"
                    >
                        Сбросить
                    </button>
                </form>
            </div>

            <!-- Products Table -->
            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Товар
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Форма
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Категории
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Цена
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Рейтинг
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Действия
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            <tr v-for="product in products.data" :key="product.id" class="hover:bg-slate-50 dark:hover:bg-slate-700/50">
                                <td class="px-6 py-4">
                                    <div>
                                        <div class="font-medium text-slate-900 dark:text-white">
                                            {{ product.name }}
                                        </div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">
                                            {{ product.slug }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">
                                    {{ product.form || '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-1">
                                        <span
                                            v-for="cat in product.categories"
                                            :key="cat.id"
                                            class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300"
                                        >
                                            {{ cat.name }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-900 dark:text-white">
                                    {{ product.price ? formatPrice(product.price) : '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-1">
                                        <span class="material-icons-outlined text-yellow-500 text-sm">star</span>
                                        <span class="text-sm text-slate-900 dark:text-white">
                                            {{ product.rating || 0 }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <Link
                                        :href="route('admin.products.edit', product.id)"
                                        class="inline-flex items-center gap-1 px-3 py-1 bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/20 dark:hover:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-lg transition-colors text-sm"
                                    >
                                        <span class="material-icons-outlined text-sm">edit</span>
                                        Изменить
                                    </Link>
                                    <button
                                        @click="deleteProduct(product.id)"
                                        class="inline-flex items-center gap-1 px-3 py-1 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:hover:bg-red-900/30 text-red-600 dark:text-red-400 rounded-lg transition-colors text-sm"
                                    >
                                        <span class="material-icons-outlined text-sm">delete</span>
                                        Удалить
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="products.links.length > 3" class="px-6 py-4 border-t border-slate-200 dark:border-slate-700">
                    <div class="flex flex-wrap gap-2">
                        <Link
                            v-for="link in products.links"
                            :key="link.label"
                            :href="link.url"
                            :class="[
                                'px-3 py-1 rounded-lg text-sm transition-colors',
                                link.active
                                    ? 'bg-blue-600 text-white'
                                    : 'bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300'
                            ]"
                            v-html="link.label"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    products: Object,
    categories: Array,
    filters: Object,
});

const form = ref({
    search: props.filters.search || '',
    category: props.filters.category || '',
});

const hasFilters = computed(() => {
    return form.value.search || form.value.category;
});

const applyFilters = () => {
    router.get(route('admin.products.index'), form.value, {
        preserveState: true,
        preserveScroll: true,
    });
};

const clearFilters = () => {
    form.value.search = '';
    form.value.category = '';
    router.get(route('admin.products.index'));
};

const deleteProduct = (id) => {
    if (confirm('Вы уверены, что хотите удалить этот товар?')) {
        router.delete(route('admin.products.destroy', id));
    }
};

const formatPrice = (price) => {
    const numPrice = parseFloat(price);
    if (isNaN(numPrice)) return '—';
    
    // Remove decimals and format with thousand separators (spaces)
    const formatted = Math.round(numPrice).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
    return `${formatted} ₸`;
};
</script>
