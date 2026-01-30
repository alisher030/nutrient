<template>
    <nav class="fixed bottom-0 left-0 right-0 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-t border-slate-200 dark:border-slate-800 flex items-center justify-around px-2 py-3 z-50">
        <Link 
            href="/"
            class="flex flex-col items-center gap-1 min-w-0 flex-1"
            :class="isActive('/') ? 'text-primary' : 'text-slate-400'"
        >
            <div class="relative flex items-center justify-center">
                <span class="material-icons-outlined text-2xl">cottage</span>
            </div>
            <span class="text-[10px] font-medium">Главная</span>
        </Link>
        
        <Link 
            href="/catalog"
            class="flex flex-col items-center gap-1 min-w-0 flex-1"
            :class="isActive('/catalog') ? 'text-primary' : 'text-slate-400'"
        >
            <div class="relative flex items-center justify-center">
                <span class="material-icons-outlined text-2xl">grid_view</span>
                <div v-if="isActive('/catalog')" class="absolute -top-1 -right-1 w-2 h-2 bg-primary rounded-full"></div>
            </div>
            <span class="text-[10px] font-medium">Каталог</span>
        </Link>
        
        <Link 
            href="/protocols"
            class="flex flex-col items-center gap-1 min-w-0 flex-1"
            :class="isActive('/protocols') ? 'text-primary' : 'text-slate-400'"
        >
            <div class="relative flex items-center justify-center">
                <span class="material-icons-outlined text-2xl">description</span>
            </div>
            <span class="text-[10px] font-medium">Протоколы</span>
        </Link>
        
        <Link 
            href="/feed"
            class="flex flex-col items-center gap-1 min-w-0 flex-1"
            :class="isActive('/feed') ? 'text-primary' : 'text-slate-400'"
        >
            <div class="relative flex items-center justify-center">
                <span class="material-icons-outlined text-2xl">explore</span>
            </div>
            <span class="text-[10px] font-medium">Лента</span>
        </Link>
        
        <Link 
            href="/my-plan"
            class="flex flex-col items-center gap-1 min-w-0 flex-1"
            :class="isActive('/my-plan') ? 'text-primary' : 'text-slate-400'"
        >
            <div class="relative flex items-center justify-center">
                <span class="material-icons-outlined text-2xl">event_note</span>
                <div 
                    v-if="favoritesCount > 0" 
                    class="absolute -top-1 -right-1 min-w-[18px] h-[18px] bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center px-1"
                >
                    {{ favoritesCount > 99 ? '99+' : favoritesCount }}
                </div>
            </div>
            <span class="text-[10px] font-medium">Мой план</span>
        </Link>
    </nav>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const currentUrl = computed(() => page.url);
const favoritesCount = computed(() => page.props.favoritesCount || 0);

const isActive = (path) => {
    if (path === '/') {
        return currentUrl.value === path;
    }
    return currentUrl.value.startsWith(path);
};
</script>
