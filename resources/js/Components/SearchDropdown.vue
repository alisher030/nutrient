<template>
    <div class="relative" v-click-outside="closeDropdown">
        <div class="relative">
            <span class="material-icons-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
            <input 
                v-model="searchQuery"
                @input="handleSearch"
                @focus="handleFocus"
                @keydown.enter="goToCatalog"
                @keydown.down.prevent="navigateDown"
                @keydown.up.prevent="navigateUp"
                @keydown.esc="closeDropdown"
                class="w-full pl-10 pr-4 py-3 bg-slate-100 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-primary/50 dark:placeholder-slate-500 transition-all" 
                placeholder="Поиск товаров..." 
                type="text"
            />
            <button
                v-if="searchQuery"
                @click="clearSearch"
                class="absolute right-3 top-1/2 -translate-y-1/2 p-1 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-full transition-colors"
            >
                <span class="material-icons-outlined text-slate-400 text-lg">close</span>
            </button>
        </div>

        <!-- Search Results Dropdown -->
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 translate-y-1"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 translate-y-1"
        >
            <div 
                v-if="isOpen && (products.length > 0 || isLoading || (searchQuery.length >= 2 && !isLoading))"
                class="absolute top-full left-0 right-0 mt-2 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 z-50 overflow-hidden max-h-[500px] overflow-y-auto"
            >
                <!-- Loading State -->
                <div v-if="isLoading" class="p-6 text-center">
                    <div class="inline-block w-8 h-8 border-4 border-primary border-t-transparent rounded-full animate-spin"></div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-3">Поиск товаров...</p>
                </div>

                <!-- Results -->
                <div v-else-if="products.length > 0">
                    <div class="p-3 border-b border-slate-200 dark:border-slate-700">
                        <p class="text-xs text-slate-600 dark:text-slate-400">
                            Найдено {{ totalResults }} {{ pluralize(totalResults, ['товар', 'товара', 'товаров']) }}
                        </p>
                    </div>

                    <Link
                        v-for="(product, index) in products"
                        :key="product.id"
                        :href="`/products/${product.slug}`"
                        @click="closeDropdown"
                        class="flex gap-3 p-3 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors border-b border-slate-100 dark:border-slate-700 last:border-0"
                        :class="selectedIndex === index ? 'bg-slate-50 dark:bg-slate-700/50' : ''"
                    >
                        <!-- Product Image -->
                        <div class="w-16 h-16 bg-slate-100 dark:bg-slate-700 rounded-xl overflow-hidden flex-shrink-0">
                            <img
                                v-if="product.image_url"
                                :src="product.image_url"
                                :alt="product.name"
                                class="w-full h-full object-cover"
                            />
                            <div v-else class="w-full h-full flex items-center justify-center">
                                <span class="material-icons-outlined text-slate-400">inventory_2</span>
                            </div>
                        </div>

                        <!-- Product Info -->
                        <div class="flex-1 min-w-0">
                            <h4 class="font-semibold text-sm text-slate-900 dark:text-white mb-1 line-clamp-1">
                                {{ product.name }}
                            </h4>
                            <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-1 mb-1">
                                {{ product.description }}
                            </p>
                            <div class="flex items-center gap-3">
                                <span class="text-primary font-bold text-sm">
                                    {{ formatPrice(product.price) }}
                                </span>
                                <div class="flex items-center gap-1">
                                    <span class="material-icons-outlined text-yellow-500 text-sm">star</span>
                                    <span class="text-xs text-slate-600 dark:text-slate-400">
                                        {{ product.rating }}
                                    </span>
                                </div>
                                <div v-if="product.research_count > 0" class="flex items-center gap-1">
                                    <span class="material-icons-outlined text-primary text-sm">verified</span>
                                    <span class="text-xs text-slate-600 dark:text-slate-400">
                                        {{ product.research_count }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </Link>

                    <!-- View All Results -->
                    <div class="p-3 border-t border-slate-200 dark:border-slate-700">
                        <Link
                            :href="`/catalog?search=${encodeURIComponent(searchQuery)}`"
                            @click="closeDropdown"
                            class="flex items-center justify-center gap-2 w-full py-2 text-sm text-primary hover:text-green-600 font-medium"
                        >
                            <span>Посмотреть все результаты</span>
                            <span class="material-icons-outlined text-lg">arrow_forward</span>
                        </Link>
                    </div>
                </div>

                <!-- No Results -->
                <div v-else class="p-8 text-center">
                    <span class="material-icons-outlined text-slate-400 text-5xl mb-3">search_off</span>
                    <p class="text-slate-600 dark:text-slate-400 text-sm mb-1">
                        Ничего не найдено
                    </p>
                    <p class="text-xs text-slate-500 dark:text-slate-500">
                        Попробуйте изменить запрос
                    </p>
                </div>
            </div>
        </Transition>
    </div>
</template>

<script setup>
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const searchQuery = ref('');
const isOpen = ref(false);
const isLoading = ref(false);
const products = ref([]);
const totalResults = ref(0);
const selectedIndex = ref(-1);
let searchTimeout = null;

const handleSearch = () => {
    clearTimeout(searchTimeout);
    
    if (searchQuery.value.length < 2) {
        products.value = [];
        totalResults.value = 0;
        isOpen.value = false;
        return;
    }

    isLoading.value = true;
    isOpen.value = true;

    searchTimeout = setTimeout(async () => {
        try {
            const response = await fetch(`/api/search/products?q=${encodeURIComponent(searchQuery.value)}`);
            const data = await response.json();
            
            products.value = data.products;
            totalResults.value = data.total;
            selectedIndex.value = -1;
        } catch (error) {
            console.error('Search error:', error);
            products.value = [];
            totalResults.value = 0;
        } finally {
            isLoading.value = false;
        }
    }, 300);
};

const handleFocus = () => {
    if (searchQuery.value.length >= 2 && products.value.length > 0) {
        isOpen.value = true;
    }
};

const closeDropdown = () => {
    isOpen.value = false;
    selectedIndex.value = -1;
};

const clearSearch = () => {
    searchQuery.value = '';
    products.value = [];
    totalResults.value = 0;
    closeDropdown();
};

const goToCatalog = () => {
    if (searchQuery.value.trim()) {
        router.visit(`/catalog?search=${encodeURIComponent(searchQuery.value)}`);
        closeDropdown();
    }
};

const navigateDown = () => {
    if (selectedIndex.value < products.value.length - 1) {
        selectedIndex.value++;
    }
};

const navigateUp = () => {
    if (selectedIndex.value > 0) {
        selectedIndex.value--;
    }
};

const formatPrice = (price) => {
    const numPrice = parseFloat(price);
    if (isNaN(numPrice)) return '—';
    
    // Remove decimals and format with thousand separators (spaces)
    const formatted = Math.round(numPrice).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
    return `${formatted} ₸`;
};

const pluralize = (count, words) => {
    const cases = [2, 0, 1, 1, 1, 2];
    return words[(count % 100 > 4 && count % 100 < 20) ? 2 : cases[Math.min(count % 10, 5)]];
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

// Keyboard navigation
watch(selectedIndex, (newIndex) => {
    if (newIndex >= 0 && newIndex < products.value.length) {
        const product = products.value[newIndex];
        // Можно добавить предпросмотр или другую логику
    }
});
</script>
