<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto px-4 py-6">
            <!-- Nutrient Header -->
            <div class="mb-8 p-6 rounded-2xl" :style="`background: ${nutrient.color}15`">
                <div class="flex items-start gap-4">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center flex-shrink-0" :style="`background: ${nutrient.color}`">
                        <span v-if="nutrient.icon" class="material-icons-outlined text-white text-3xl">{{ nutrient.icon }}</span>
                    </div>
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">{{ nutrient.name }}</h1>
                        <p v-if="nutrient.description" class="text-slate-700 dark:text-slate-300">{{ nutrient.description }}</p>
                    </div>
                </div>
            </div>

            <!-- Information Sections -->
            <div class="space-y-6 mb-8">
                <!-- Benefits -->
                <div v-if="nutrient.benefits" class="bg-white dark:bg-slate-800 rounded-2xl p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="material-icons-outlined text-primary text-2xl">favorite</span>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">Полезные свойства</h2>
                    </div>
                    <p class="text-slate-700 dark:text-slate-300 leading-relaxed">{{ nutrient.benefits }}</p>
                </div>

                <!-- Usage -->
                <div v-if="nutrient.usage" class="bg-white dark:bg-slate-800 rounded-2xl p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="material-icons-outlined text-primary text-2xl">calendar_today</span>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">Применение</h2>
                    </div>
                    <p class="text-slate-700 dark:text-slate-300 leading-relaxed">{{ nutrient.usage }}</p>
                </div>

                <!-- Sources -->
                <div v-if="nutrient.sources" class="bg-white dark:bg-slate-800 rounded-2xl p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="material-icons-outlined text-primary text-2xl">restaurant</span>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">Где содержится</h2>
                    </div>
                    <p class="text-slate-700 dark:text-slate-300 leading-relaxed">{{ nutrient.sources }}</p>
                </div>
            </div>

            <!-- Products Section with Groups -->
            <div>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">
                        Продукты с {{ nutrient.name }}
                    </h2>
                    <span v-if="totalProducts > 0" class="text-sm text-slate-600 dark:text-slate-400">
                        Всего: {{ totalProducts }} {{ pluralize(totalProducts, ['товар', 'товара', 'товаров']) }}
                    </span>
                </div>
                
                <!-- Groups -->
                <div v-if="groupedProducts.length > 0" class="space-y-8">
                    <div 
                        v-for="group in groupedProducts" 
                        :key="group.form"
                        class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200 dark:border-slate-700"
                    >
                        <!-- Group Header -->
                        <div class="flex items-center gap-3 mb-4 pb-3 border-b border-slate-200 dark:border-slate-700">
                            <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                                <span class="material-icons-outlined text-primary">category</span>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ group.form }}</h3>
                                <p class="text-xs text-slate-600 dark:text-slate-400">
                                    {{ group.products.length }} {{ pluralize(group.products.length, ['товар', 'товара', 'товаров']) }}
                                </p>
                            </div>
                        </div>

                        <!-- Group Products -->
                        <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                            <ProductCard
                                v-for="product in group.products"
                                :key="product.id"
                                :product="product"
                            />
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="text-center py-12 bg-slate-100 dark:bg-slate-800 rounded-2xl">
                    <span class="material-icons-outlined text-slate-400 text-5xl mb-3">inventory_2</span>
                    <p class="text-slate-600 dark:text-slate-400">Продукты скоро появятся</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';

defineProps({
    nutrient: Object,
    groupedProducts: Array,
    totalProducts: Number,
});

const pluralize = (count, words) => {
    const cases = [2, 0, 1, 1, 1, 2];
    return words[(count % 100 > 4 && count % 100 < 20) ? 2 : cases[Math.min(count % 10, 5)]];
};
</script>
