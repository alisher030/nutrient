<template>
    <AppLayout>
        <div class="space-y-6">
            <!-- Categories/Nutrients Section -->
            <CategoryList :nutrients="nutrients" />
            
            <!-- Filters -->
            <div class="space-y-4">
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Каталог товаров</h1>
                
                <div class="flex gap-3 overflow-x-auto no-scrollbar pb-2">
                    <button
                        @click="updateFilter('sort', 'latest')"
                        :class="filters.sort === 'latest' ? 'bg-primary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300'"
                        class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-colors"
                    >
                        Новинки
                    </button>
                    <button
                        @click="updateFilter('sort', 'rating')"
                        :class="filters.sort === 'rating' ? 'bg-primary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300'"
                        class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-colors"
                    >
                        По рейтингу
                    </button>
                    <button
                        @click="updateFilter('sort', 'research')"
                        :class="filters.sort === 'research' ? 'bg-primary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300'"
                        class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-colors"
                    >
                        По исследованиям
                    </button>
                    <button
                        @click="updateFilter('sort', 'price_asc')"
                        :class="filters.sort === 'price_asc' ? 'bg-primary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300'"
                        class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-colors"
                    >
                        Цена ↑
                    </button>
                    <button
                        @click="updateFilter('sort', 'price_desc')"
                        :class="filters.sort === 'price_desc' ? 'bg-primary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300'"
                        class="px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-colors"
                    >
                        Цена ↓
                    </button>
                </div>
            </div>

            <!-- Products Grid -->
            <div v-if="products.data.length > 0" class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <ProductCard
                    v-for="product in products.data"
                    :key="product.id"
                    :product="product"
                />
            </div>

            <div v-else class="text-center py-12">
                <span class="material-icons-outlined text-slate-400 text-6xl mb-4">search_off</span>
                <p class="text-slate-600 dark:text-slate-400">Товары не найдены</p>
            </div>

            <!-- Pagination -->
            <div v-if="products.last_page > 1" class="mt-8 flex justify-center gap-1.5 sm:gap-2 overflow-x-auto no-scrollbar pb-2">
                <template v-for="page in visiblePages" :key="page">
                    <Link
                        v-if="page !== '...'"
                        :href="`/catalog?page=${page}&${queryString}`"
                        :class="products.current_page === page ? 'bg-primary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300'"
                        class="px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition-colors min-w-[36px] sm:min-w-[auto] text-center flex items-center justify-center"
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
import ProductCard from '@/Components/ProductCard.vue';
import CategoryList from '@/Components/CategoryList.vue';

const props = defineProps({
    products: Object,
    nutrients: Array,
    filters: Object,
});

const queryString = computed(() => {
    const params = new URLSearchParams();
    if (props.filters.search) params.append('search', props.filters.search);
    if (props.filters.category) params.append('category', props.filters.category);
    if (props.filters.sort) params.append('sort', props.filters.sort);
    return params.toString();
});

const visiblePages = computed(() => {
    const current = props.products.current_page;
    const total = props.products.last_page;
    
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

const updateFilter = (key, value) => {
    router.visit('/catalog', {
        data: {
            ...props.filters,
            [key]: value,
        },
        preserveState: true,
        preserveScroll: true,
    });
};
</script>
