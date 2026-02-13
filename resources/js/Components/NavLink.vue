<template>
    <Link
        :href="href"
        :class="[
            'flex items-center gap-3 px-4 py-2 rounded-lg transition-colors text-sm font-medium',
            active
                ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400'
                : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700'
        ]"
    >
        <span class="material-icons-outlined text-lg">{{ icon }}</span>
        <span>{{ label }}</span>
    </Link>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    href: {
        type: String,
        required: true,
    },
    active: {
        type: Boolean,
        default: false,
    },
    icon: {
        type: String,
        required: true,
    },
    label: {
        type: String,
        required: true,
    },
});
</script>
