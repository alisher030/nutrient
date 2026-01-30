<template>
    <div class="bg-white dark:bg-slate-800 p-3 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 hover:shadow-md transition-shadow">
        <Link :href="`/products/${product.slug}`" class="block">
            <div class="relative aspect-square bg-slate-50 dark:bg-slate-900 rounded-2xl mb-3 flex items-center justify-center p-4">
                <img 
                    :alt="product.name" 
                    class="max-h-full mix-blend-multiply dark:mix-blend-normal" 
                    :src="product.image_url"
                />
            </div>
            
            <div class="space-y-1">
                <div class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-full text-[8px] font-bold uppercase tracking-wide">
                    <span class="material-icons-outlined text-[10px]">verified</span>
                    {{ product.research_count }} ИССЛЕДОВАНИЙ
                </div>
                
                <h3 class="font-bold text-xs sm:text-sm md:text-base leading-tight text-black dark:text-white line-clamp-2">
                    {{ product.name }}
                </h3>
            
                <div class="flex items-center gap-1 sm:gap-1.5 pt-1">
                    <div class="flex -space-x-0.5 sm:-space-x-1">
                        <span 
                            v-for="star in 5" 
                            :key="star"
                            class="material-icons-outlined text-xs sm:text-sm md:text-base"
                            :class="star <= Math.round(product.rating) ? 'text-yellow-400' : 'text-slate-200 dark:text-slate-700'"
                        >
                            star
                        </span>
                    </div>
                    <span class="text-[9px] sm:text-[10px] md:text-xs text-black dark:text-white">({{ product.reviews_count }})</span>
                </div>
            </div>
        </Link>
            
        <button 
            @click="toggleFavorite"
            :disabled="loading"
            class="w-full mt-3 py-2 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2"
            :class="isInFavorites 
                ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 hover:bg-green-200 dark:hover:bg-green-900/40' 
                : 'bg-primary text-white hover:bg-green-600'"
        >
            <span class="material-icons-outlined text-sm">{{ isInFavorites ? 'check_circle' : 'add_circle' }}</span>
            <span>{{ isInFavorites ? 'В плане' : 'Добавить в план' }}</span>
        </button>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { router, usePage, Link } from '@inertiajs/vue3';

const page = usePage();

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
});

const loading = ref(false);

const userFavorites = computed(() => page.props.userFavorites || []);

const isInFavorites = computed(() => {
    return userFavorites.value.includes(props.product.id);
});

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
</script>
