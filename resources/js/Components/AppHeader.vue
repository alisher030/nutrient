<template>
    <header class="sticky top-0 z-50 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md px-4 pt-4 pb-2 border-b border-slate-200 dark:border-slate-800">
        <div class="flex items-center justify-between" :class="showSearch ? 'mb-4' : ''">
            <Link href="/" class="flex items-center gap-2">
                <div class="w-8 h-8 bg-secondary rounded-lg flex items-center justify-center">
                    <span class="material-icons-outlined text-white text-xl">favorite</span>
                </div>
                <span class="text-xl font-bold tracking-tight text-slate-800 dark:text-white">Joozlet</span>
            </Link>
            
            <div class="flex gap-3">
                <!-- Search Button -->
                <button
                    @click="toggleSearch"
                    class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center transition-colors"
                    :class="showSearch ? 'bg-primary hover:bg-primary/90' : ''"
                >
                    <span class="material-icons-outlined" :class="showSearch ? 'text-slate-800 dark:text-slate-200' : 'text-slate-600 dark:text-slate-300'">
                        {{ showSearch ? 'close' : 'search' }}
                    </span>
                </button>

                <NotificationDropdown v-if="$page.props.auth?.user" />
                
                <Link 
                    v-if="$page.props.auth?.user"
                    href="/profile" 
                    class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center overflow-hidden hover:ring-2 hover:ring-primary transition-all"
                >
                    <img 
                        v-if="$page.props.auth.user.avatar"
                        :alt="$page.props.auth.user.name" 
                        class="w-full h-full object-cover" 
                        :src="$page.props.auth.user.avatar"
                    />
                    <span v-else class="material-icons-outlined text-slate-600 dark:text-slate-300">person</span>
                </Link>
                
                <Link 
                    v-else
                    href="/login" 
                    class="w-10 h-10 rounded-full bg-slate-200 dark:bg-slate-700 hover:bg-slate-300 dark:hover:bg-slate-600 flex items-center justify-center transition-colors"
                >
                    <span class="material-icons-outlined text-slate-500 dark:text-slate-400">person</span>
                </Link>
            </div>
        </div>
        
        <!-- Search Dropdown - показывается только при showSearch -->
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-2"
        >
            <div v-if="showSearch" class="mt-4">
                <SearchDropdown />
            </div>
        </Transition>
    </header>
</template>

<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import NotificationDropdown from '@/Components/NotificationDropdown.vue';
import SearchDropdown from '@/Components/SearchDropdown.vue';

const showSearch = ref(false);

const toggleSearch = () => {
    showSearch.value = !showSearch.value;
};
</script>
