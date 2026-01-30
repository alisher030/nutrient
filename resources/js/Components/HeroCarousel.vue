<template>
    <section class="flex gap-4 overflow-x-auto no-scrollbar snap-x">
        <!-- Banners -->
        <a 
            v-for="banner in banners" 
            :key="'banner-' + banner.id"
            :href="banner.link_url || '#'"
            class="min-w-[85%] snap-center rounded-3xl p-6 text-white relative overflow-hidden shadow-lg"
            :style="{ background: `linear-gradient(to bottom right, ${banner.gradient_from}, ${banner.gradient_to})` }"
        >
            <div class="relative z-10 max-w-[65%]">
                <h3 class="text-lg font-bold leading-tight mb-2">{{ banner.title }}</h3>
                <p class="text-xs text-white/80 mb-4">{{ banner.description }}</p>
                <button class="bg-white px-4 py-2 rounded-xl text-xs font-bold" :style="{ color: banner.gradient_from }">
                    {{ banner.link_text || 'Изучить' }}
                </button>
            </div>
            <span class="material-icons-outlined absolute -right-4 -bottom-4 text-white/20 text-[120px] rotate-12">
                {{ banner.icon }}
            </span>
        </a>
        
        <!-- Protocols (fallback) -->
        <div 
            v-for="protocol in protocols" 
            :key="'protocol-' + protocol.id"
            class="min-w-[85%] snap-center rounded-3xl p-6 text-white relative overflow-hidden shadow-lg"
            :style="{ background: `linear-gradient(to bottom right, ${protocol.gradient_from}, ${protocol.gradient_to})` }"
        >
            <div class="relative z-10 max-w-[65%]">
                <h3 class="text-lg font-bold leading-tight mb-2">{{ protocol.title }}</h3>
                <p class="text-xs text-white/80 mb-4">{{ protocol.subtitle }}</p>
                <button class="bg-white px-4 py-2 rounded-xl text-xs font-bold" :style="{ color: protocol.gradient_from }">
                    Изучить
                </button>
            </div>
            <span class="material-icons-outlined absolute -right-4 -bottom-4 text-white/20 text-[120px] rotate-12">
                {{ protocol.icon }}
            </span>
        </div>
    </section>
</template>

<script setup>
defineProps({
    protocols: {
        type: Array,
        default: () => [],
    },
    banners: {
        type: Array,
        default: () => [],
    },
});
</script>
