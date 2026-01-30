<template>
    <AppLayout>
        <!-- Hero Carousel -->
        <HeroCarousel :protocols="protocols" :banners="banners" />
        
        <!-- Categories Section -->
        <CategoryList :nutrients="nutrients" />
        
        <!-- Products Section -->
        <section>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold">Популярные добавки</h2>
                <button 
                    @click="showFilters = true"
                    class="flex items-center gap-1 text-slate-600 dark:text-slate-400 hover:text-primary transition cursor-pointer"
                >
                    <span class="material-icons-outlined text-sm">filter_list</span>
                    <span class="text-xs">Фильтр</span>
                    <span v-if="activeFiltersCount > 0" class="ml-1 bg-primary text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">
                        {{ activeFiltersCount }}
                    </span>
                </button>
            </div>
            
            <!-- Active Filters Display -->
            <div v-if="activeFiltersCount > 0" class="mb-4 flex gap-2 flex-wrap">
                <div 
                    v-if="appliedFilters.priceFrom || appliedFilters.priceTo"
                    class="flex items-center gap-2 px-3 py-1.5 bg-primary/10 text-primary rounded-lg text-xs font-medium"
                >
                    <span>
                        {{ appliedFilters.priceFrom || 0 }}₸ - {{ appliedFilters.priceTo || '∞' }}₸
                    </span>
                    <button @click="removeFilter('price')" class="hover:bg-primary/20 rounded-full">
                        <span class="material-icons-outlined text-xs">close</span>
                    </button>
                </div>
                <div 
                    v-if="appliedFilters.minRating"
                    class="flex items-center gap-2 px-3 py-1.5 bg-primary/10 text-primary rounded-lg text-xs font-medium"
                >
                    <span class="flex items-center gap-1">
                        <span class="material-icons text-xs">star</span>
                        {{ appliedFilters.minRating }}+
                    </span>
                    <button @click="removeFilter('rating')" class="hover:bg-primary/20 rounded-full">
                        <span class="material-icons-outlined text-xs">close</span>
                    </button>
                </div>
                <div 
                    v-if="appliedFilters.minResearch"
                    class="flex items-center gap-2 px-3 py-1.5 bg-primary/10 text-primary rounded-lg text-xs font-medium"
                >
                    <span>{{ appliedFilters.minResearch }}+ исследований</span>
                    <button @click="removeFilter('research')" class="hover:bg-primary/20 rounded-full">
                        <span class="material-icons-outlined text-xs">close</span>
                    </button>
                </div>
                <button 
                    @click="clearAllFilters"
                    class="px-3 py-1.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 rounded-lg text-xs font-medium hover:bg-slate-200 dark:hover:bg-slate-700 transition"
                >
                    Сбросить все
                </button>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <ProductCard 
                    v-for="product in filteredProducts" 
                    :key="product.id"
                    :product="product"
                />
            </div>
            
            <!-- No Results -->
            <div v-if="filteredProducts.length === 0" class="text-center py-12">
                <span class="material-icons-outlined text-slate-400 text-6xl mb-4">search_off</span>
                <p class="text-slate-600 dark:text-slate-400 mb-2">Товары не найдены</p>
                <button 
                    @click="clearAllFilters"
                    class="text-primary hover:text-primary/80 text-sm font-medium"
                >
                    Сбросить фильтры
                </button>
            </div>
        </section>
        
        <!-- Info Section -->
        <section class="bg-blue-50 dark:bg-blue-900/10 rounded-3xl p-6 border border-blue-100 dark:border-blue-900/30">
            <div class="flex items-start gap-4">
                <div class="bg-white dark:bg-slate-800 w-12 h-12 rounded-2xl flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-icons-outlined text-secondary">verified_user</span>
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-slate-800 dark:text-slate-100 mb-1">Исследования Joozlet</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                        Каждая добавка в нашем каталоге проверена нашей клинической командой и сопоставлена с рецензируемыми медицинскими журналами.
                    </p>
                </div>
            </div>
        </section>
        
        <!-- Filters Modal -->
        <ProductFilters 
            v-model="showFilters"
            :filters="appliedFilters"
            :categories="categories"
            @apply="handleApplyFilters"
        />
    </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import HeroCarousel from '@/Components/HeroCarousel.vue';
import CategoryList from '@/Components/CategoryList.vue';
import ProductCard from '@/Components/ProductCard.vue';
import ProductFilters from '@/Components/ProductFilters.vue';

const props = defineProps({
    products: {
        type: Array,
        required: true,
    },
    nutrients: {
        type: Array,
        required: true,
    },
    protocols: {
        type: Array,
        required: true,
    },
    banners: {
        type: Array,
        default: () => [],
    },
    categories: {
        type: Array,
        default: () => [],
    },
});

const showFilters = ref(false);
const appliedFilters = ref({
    priceFrom: null,
    priceTo: null,
    minRating: null,
    minResearch: null,
    forms: [],
    categories: [],
});

const activeFiltersCount = computed(() => {
    let count = 0;
    if (appliedFilters.value.priceFrom || appliedFilters.value.priceTo) count++;
    if (appliedFilters.value.minRating) count++;
    if (appliedFilters.value.minResearch) count++;
    if (appliedFilters.value.forms.length > 0) count += appliedFilters.value.forms.length;
    if (appliedFilters.value.categories.length > 0) count += appliedFilters.value.categories.length;
    return count;
});

const filteredProducts = computed(() => {
    let filtered = [...props.products];
    
    // Price filter
    if (appliedFilters.value.priceFrom) {
        filtered = filtered.filter(p => parseFloat(p.price) >= appliedFilters.value.priceFrom);
    }
    if (appliedFilters.value.priceTo) {
        filtered = filtered.filter(p => parseFloat(p.price) <= appliedFilters.value.priceTo);
    }
    
    // Rating filter
    if (appliedFilters.value.minRating) {
        filtered = filtered.filter(p => parseFloat(p.rating) >= appliedFilters.value.minRating);
    }
    
    // Research filter
    if (appliedFilters.value.minResearch) {
        filtered = filtered.filter(p => p.research_count >= appliedFilters.value.minResearch);
    }
    
    // Form filter
    if (appliedFilters.value.forms.length > 0) {
        filtered = filtered.filter(p => appliedFilters.value.forms.includes(p.form));
    }
    
    // Categories filter
    if (appliedFilters.value.categories.length > 0) {
        filtered = filtered.filter(p => 
            p.categories && p.categories.some(cat => appliedFilters.value.categories.includes(cat.id))
        );
    }
    
    return filtered;
});

const handleApplyFilters = (filters) => {
    appliedFilters.value = { ...filters };
};

const removeFilter = (filterType) => {
    switch (filterType) {
        case 'price':
            appliedFilters.value.priceFrom = null;
            appliedFilters.value.priceTo = null;
            break;
        case 'rating':
            appliedFilters.value.minRating = null;
            break;
        case 'research':
            appliedFilters.value.minResearch = null;
            break;
    }
};

const clearAllFilters = () => {
    appliedFilters.value = {
        priceFrom: null,
        priceTo: null,
        minRating: null,
        minResearch: null,
        forms: [],
        categories: [],
    };
};
</script>
