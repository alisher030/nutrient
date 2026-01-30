<template>
    <AppLayout>
        <!-- Back Button -->
        <button 
            @click="$router.back()" 
            class="flex items-center gap-2 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition mb-4"
        >
            <span class="material-icons-outlined">arrow_back</span>
            <span class="text-sm font-medium">Назад</span>
        </button>

        <!-- Product Image -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-4 sm:p-6 md:p-8 mb-6 border border-slate-100 dark:border-slate-700">
            <div class="aspect-square w-full bg-slate-50 dark:bg-slate-900 rounded-2xl flex items-center justify-center overflow-hidden">
                <img 
                    :src="product.image_url" 
                    :alt="product.name"
                    class="w-full h-full object-contain mix-blend-multiply dark:mix-blend-normal"
                />
            </div>
        </div>

        <!-- Product Info -->
        <div class="space-y-4">
            <!-- Research Badge -->
            <div class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-full text-xs sm:text-sm font-bold">
                <span class="material-icons-outlined text-sm sm:text-base">verified</span>
                {{ product.research_count }} ИССЛЕДОВАНИЙ
            </div>

            <!-- Product Name -->
            <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-slate-900 dark:text-white leading-tight">
                {{ product.name }}
            </h1>

            <!-- Form -->
            <div v-if="product.form" class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
                <span class="material-icons-outlined text-sm">medication</span>
                <span class="text-sm">{{ product.form }}</span>
            </div>

            <!-- Rating -->
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-1">
                    <span 
                        v-for="star in 5" 
                        :key="star"
                        class="material-icons text-xl"
                        :class="star <= Math.round(product.rating) ? 'text-yellow-400' : 'text-slate-300 dark:text-slate-600'"
                    >
                        star
                    </span>
                </div>
                <span class="text-lg font-semibold text-slate-900 dark:text-white">
                    {{ product.rating }}
                </span>
                <span class="text-sm text-slate-500 dark:text-slate-400">
                    ({{ product.reviews_count }} отзывов)
                </span>
            </div>

            <!-- Price -->
            <div class="bg-primary/10 dark:bg-primary/20 rounded-2xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-1">Цена</p>
                        <p class="text-3xl font-bold text-primary whitespace-nowrap">
                            {{ formatPrice(product.price) }} ₸
                        </p>
                    </div>
                    <button 
                        v-if="!$page.props.auth?.user"
                        @click="goToLogin"
                        class="px-6 py-3 bg-primary text-white rounded-xl font-bold hover:bg-green-600 transition-colors"
                    >
                        Войти
                    </button>
                    <button 
                        v-else
                        @click="toggleFavorite"
                        :disabled="loading"
                        class="px-6 py-3 rounded-xl font-bold transition-all flex items-center gap-2"
                        :class="isInFavorites 
                            ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 hover:bg-green-200' 
                            : 'bg-primary text-white hover:bg-green-600'"
                    >
                        <span class="material-icons-outlined">{{ isInFavorites ? 'check_circle' : 'add_circle' }}</span>
                        <span>{{ isInFavorites ? 'В плане' : 'Добавить в план' }}</span>
                    </button>
                </div>
            </div>

            <!-- Categories -->
            <div v-if="product.categories && product.categories.length > 0" class="flex flex-wrap gap-2">
                <span 
                    v-for="category in product.categories" 
                    :key="category.id"
                    class="px-3 py-1.5 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-lg text-sm font-medium"
                >
                    {{ category.name }}
                </span>
            </div>

            <!-- Description -->
            <div v-if="product.description" class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Описание</h2>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed whitespace-pre-line">
                    {{ product.description }}
                </p>
            </div>

            <!-- Research Section -->
            <div class="bg-blue-50 dark:bg-blue-900/10 rounded-3xl p-6 border border-blue-100 dark:border-blue-900/30">
                <div class="flex items-start gap-4">
                    <div class="bg-white dark:bg-slate-800 w-12 h-12 rounded-2xl flex items-center justify-center shadow-sm shrink-0">
                        <span class="material-icons-outlined text-blue-600 dark:text-blue-400">science</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-slate-800 dark:text-slate-100 mb-2">
                            Научная база
                        </h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            Этот продукт подтвержден {{ product.research_count }} научными исследованиями. 
                            Все добавки в нашем каталоге проверены клинической командой Joozlet и сопоставлены 
                            с рецензируемыми медицинскими журналами.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Quality Section -->
            <div class="bg-emerald-50 dark:bg-emerald-900/10 rounded-3xl p-6 border border-emerald-100 dark:border-emerald-900/30">
                <div class="flex items-start gap-4">
                    <div class="bg-white dark:bg-slate-800 w-12 h-12 rounded-2xl flex items-center justify-center shadow-sm shrink-0">
                        <span class="material-icons-outlined text-emerald-600 dark:text-emerald-400">verified_user</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-slate-800 dark:text-slate-100 mb-2">
                            Гарантия качества
                        </h3>
                        <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                            <li class="flex items-center gap-2">
                                <span class="material-icons-outlined text-xs text-emerald-600">check_circle</span>
                                Сертифицированный продукт
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-icons-outlined text-xs text-emerald-600">check_circle</span>
                                Проверенный состав
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-icons-outlined text-xs text-emerald-600">check_circle</span>
                                Подтвержденная эффективность
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Nutrients Section -->
            <div v-if="product.nutrients && product.nutrients.length > 0" class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Нутриенты</h2>
                <div class="flex flex-wrap gap-3">
                    <div 
                        v-for="nutrient in product.nutrients" 
                        :key="nutrient.id"
                        class="flex items-center gap-2 px-4 py-2 bg-slate-50 dark:bg-slate-900 rounded-xl"
                    >
                        <span 
                            class="material-icons-outlined text-base" 
                            :style="{ color: nutrient.color }"
                        >
                            {{ nutrient.icon }}
                        </span>
                        <span class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            {{ nutrient.name }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <div v-if="relatedProducts && relatedProducts.length > 0" class="mt-8">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Похожие товары</h2>
                <div class="grid grid-cols-2 gap-4">
                    <ProductCard 
                        v-for="relatedProduct in relatedProducts" 
                        :key="relatedProduct.id"
                        :product="relatedProduct"
                    />
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed, ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';

const page = usePage();

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    relatedProducts: {
        type: Array,
        default: () => [],
    },
});

const loading = ref(false);

const userFavorites = computed(() => page.props.userFavorites || []);

const isInFavorites = computed(() => {
    return userFavorites.value.includes(props.product.id);
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('ru-RU').format(price);
};

const toggleFavorite = () => {
    if (loading.value) return;
    
    loading.value = true;
    
    router.post(`/favorites/${props.product.id}`, {}, {
        preserveScroll: true,
        onFinish: () => {
            loading.value = false;
        },
    });
};

const goToLogin = () => {
    router.visit('/login');
};
</script>
