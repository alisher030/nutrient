<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition ease-out duration-300"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition ease-in duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div 
                v-if="modelValue"
                @click="close"
                class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-end md:items-center justify-center p-4"
            >
                <Transition
                    enter-active-class="transition ease-out duration-300"
                    enter-from-class="translate-y-full md:translate-y-0 md:scale-95"
                    enter-to-class="translate-y-0 md:scale-100"
                    leave-active-class="transition ease-in duration-200"
                    leave-from-class="translate-y-0 md:scale-100"
                    leave-to-class="translate-y-full md:translate-y-0 md:scale-95"
                >
                    <div 
                        v-if="modelValue"
                        @click.stop
                        class="bg-white dark:bg-slate-800 rounded-t-3xl md:rounded-3xl w-full md:max-w-2xl max-h-[90vh] overflow-y-auto"
                    >
                        <!-- Header -->
                        <div class="sticky top-0 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 px-4 md:px-6 py-3 md:py-4 flex items-center justify-between z-10">
                            <h2 class="text-lg md:text-xl font-bold text-slate-900 dark:text-white">Фильтры</h2>
                            <button 
                                @click="close"
                                class="w-9 h-9 md:w-10 md:h-10 rounded-full hover:bg-slate-100 dark:hover:bg-slate-700 flex items-center justify-center transition-colors touch-manipulation"
                            >
                                <span class="material-icons-outlined text-slate-600 dark:text-slate-300 text-xl md:text-2xl">close</span>
                            </button>
                        </div>

                        <!-- Filters Content -->
                        <div class="p-4 md:p-6 space-y-5 md:space-y-6">
                            <!-- Price Range -->
                            <div>
                                <label class="block text-sm md:text-base font-semibold text-slate-900 dark:text-white mb-2 md:mb-3">
                                    Цена (₸)
                                </label>
                                <div class="flex gap-2 md:gap-3">
                                    <input
                                        v-model.number="localFilters.priceFrom"
                                        type="number"
                                        placeholder="От"
                                        class="flex-1 px-3 md:px-4 py-2.5 md:py-3 text-sm md:text-base border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent"
                                    />
                                    <input
                                        v-model.number="localFilters.priceTo"
                                        type="number"
                                        placeholder="До"
                                        class="flex-1 px-3 md:px-4 py-2.5 md:py-3 text-sm md:text-base border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent"
                                    />
                                </div>
                            </div>

                            <!-- Rating Filter -->
                            <div>
                                <label class="block text-sm md:text-base font-semibold text-slate-900 dark:text-white mb-2 md:mb-3">
                                    Минимальный рейтинг
                                </label>
                                <div class="grid grid-cols-3 sm:grid-cols-5 gap-2">
                                    <button
                                        v-for="rating in [3, 3.5, 4, 4.5, 5]"
                                        :key="rating"
                                        @click="localFilters.minRating = localFilters.minRating === rating ? null : rating"
                                        :class="localFilters.minRating === rating 
                                            ? 'bg-primary text-white' 
                                            : 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300'"
                                        class="px-2 md:px-3 py-2.5 md:py-2 rounded-xl text-xs md:text-sm font-medium transition-colors flex items-center justify-center gap-1 touch-manipulation min-h-[44px]"
                                    >
                                        <span class="material-icons text-sm md:text-base">star</span>
                                        <span class="hidden sm:inline">{{ rating }}+</span>
                                        <span class="sm:hidden">{{ rating }}</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Research Count Filter -->
                            <div>
                                <label class="block text-sm md:text-base font-semibold text-slate-900 dark:text-white mb-2 md:mb-3">
                                    Минимум исследований
                                </label>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                    <button
                                        v-for="count in [10, 20, 30, 50]"
                                        :key="count"
                                        @click="localFilters.minResearch = localFilters.minResearch === count ? null : count"
                                        :class="localFilters.minResearch === count 
                                            ? 'bg-primary text-white' 
                                            : 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300'"
                                        class="px-3 md:px-4 py-2.5 md:py-2 rounded-xl text-xs md:text-sm font-medium transition-colors flex items-center justify-center gap-1 touch-manipulation min-h-[44px]"
                                    >
                                        <span class="material-icons-outlined text-sm md:text-base">verified</span>
                                        {{ count }}+
                                    </button>
                                </div>
                            </div>

                            <!-- Categories Filter -->
                            <div v-if="categories.length > 0">
                                <label class="block text-sm md:text-base font-semibold text-slate-900 dark:text-white mb-2 md:mb-3">
                                    Категории
                                </label>
                                <div class="flex flex-wrap gap-2">
                                    <button
                                        v-for="category in categories"
                                        :key="category.id"
                                        @click="toggleCategory(category.id)"
                                        :class="localFilters.categories.includes(category.id)
                                            ? 'bg-primary text-white' 
                                            : 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300'"
                                        class="px-3 md:px-4 py-2 md:py-2.5 rounded-xl text-xs md:text-sm font-medium transition-colors touch-manipulation min-h-[40px]"
                                    >
                                        {{ category.name }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Actions -->
                        <div class="sticky bottom-0 bg-white dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700 px-4 md:px-6 py-3 md:py-4 flex gap-2 md:gap-3 safe-area-inset-bottom">
                            <button
                                @click="resetFilters"
                                class="flex-1 px-4 md:px-6 py-3 md:py-3 text-sm md:text-base bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-xl font-semibold hover:bg-slate-200 dark:hover:bg-slate-600 transition-colors touch-manipulation min-h-[48px]"
                            >
                                Сбросить
                            </button>
                            <button
                                @click="applyFilters"
                                class="flex-1 px-4 md:px-6 py-3 md:py-3 text-sm md:text-base bg-primary hover:bg-green-600 text-white rounded-xl font-semibold transition-colors touch-manipulation min-h-[48px]"
                            >
                                Применить
                            </button>
                        </div>
                    </div>
                </Transition>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    modelValue: Boolean,
    filters: Object,
    categories: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['update:modelValue', 'apply']);

const localFilters = ref({
    priceFrom: null,
    priceTo: null,
    minRating: null,
    minResearch: null,
    forms: [],
    categories: [],
});

watch(() => props.filters, (newFilters) => {
    if (newFilters) {
        localFilters.value = { ...newFilters };
    }
}, { immediate: true, deep: true });

const toggleCategory = (categoryId) => {
    const index = localFilters.value.categories.indexOf(categoryId);
    if (index > -1) {
        localFilters.value.categories.splice(index, 1);
    } else {
        localFilters.value.categories.push(categoryId);
    }
};

const resetFilters = () => {
    localFilters.value = {
        priceFrom: null,
        priceTo: null,
        minRating: null,
        minResearch: null,
        forms: [],
        categories: [],
    };
};

const applyFilters = () => {
    emit('apply', { ...localFilters.value });
    close();
};

const close = () => {
    emit('update:modelValue', false);
};
</script>
