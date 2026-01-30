<template>
    <Link 
        href="/chat" 
        class="fixed bottom-24 right-6 w-14 h-14 bg-secondary hover:bg-green-600 text-white rounded-full shadow-lg shadow-secondary/30 flex items-center justify-center z-40 transition-all hover:scale-110"
    >
        <span class="material-icons-outlined">chat_bubble_outline</span>
    </Link>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>
