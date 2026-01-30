<template>
    <div class="min-h-screen">
        <AppHeader />
        
        <main class="p-4 space-y-6">
            <slot />
        </main>
        
        <BottomNav />
        <FloatingActionButton />
        <InstallPWAButton />
    </div>
</template>

<script setup>
import AppHeader from '@/Components/AppHeader.vue';
import BottomNav from '@/Components/BottomNav.vue';
import FloatingActionButton from '@/Components/FloatingActionButton.vue';
import InstallPWAButton from '@/Components/InstallPWAButton.vue';
</script>
