<template>
    <section>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold">Нутриенты и витамины</h2>
            <Link 
                href="/nutrients"
                class="text-sm text-secondary font-medium hover:text-secondary/80 transition"
            >
                Все
            </Link>
        </div>
        
        <div class="flex gap-3 overflow-x-auto no-scrollbar pb-2">
            <Link 
                v-for="nutrient in displayedNutrients" 
                :key="nutrient.id"
                :href="`/nutrients/${nutrient.slug}`"
                class="flex flex-col items-center gap-2 min-w-[72px]"
            >
                <div 
                    class="w-16 h-16 rounded-2xl flex items-center justify-center transition-transform hover:scale-105"
                    :style="`background: ${nutrient.color}15`"
                >
                    <span class="material-icons-outlined" :style="`color: ${nutrient.color}`">
                        {{ nutrient.icon }}
                    </span>
                </div>
                <span class="text-[10px] font-medium uppercase tracking-wider text-slate-500 text-center line-clamp-2">
                    {{ nutrient.name }}
                </span>
            </Link>
        </div>
    </section>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    nutrients: {
        type: Array,
        required: true,
    },
    limit: {
        type: Number,
        default: null, // null означает показать все
    },
});

// Показываем ограниченное количество или все нутриенты
const displayedNutrients = computed(() => {
    if (props.limit && props.nutrients.length > props.limit) {
        return props.nutrients.slice(0, props.limit);
    }
    return props.nutrients;
});
</script>
