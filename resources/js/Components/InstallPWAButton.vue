<template>
    <Transition
        enter-active-class="transition ease-out duration-300"
        enter-from-class="transform translate-y-full opacity-0"
        enter-to-class="transform translate-y-0 opacity-100"
        leave-active-class="transition ease-in duration-200"
        leave-from-class="transform translate-y-0 opacity-100"
        leave-to-class="transform translate-y-full opacity-0"
    >
        <div 
            v-if="showInstallPrompt && !isInstalled"
            class="fixed bottom-20 left-4 right-4 z-50 md:left-auto md:right-4 md:max-w-sm"
        >
            <div class="bg-primary text-white rounded-3xl p-4 shadow-2xl border border-white/20">
                <div class="flex items-start gap-4">
                    <div class="bg-white/20 w-12 h-12 rounded-2xl flex items-center justify-center shrink-0">
                        <span class="material-icons-outlined text-2xl">get_app</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-base mb-1">Установить приложение</h3>
                        <p class="text-xs text-white/80 mb-3">
                            Установите Joozlet на свое устройство для быстрого доступа
                        </p>
                        <div class="flex items-center gap-2">
                            <button 
                                @click="installPWA"
                                class="bg-white text-primary px-4 py-2 rounded-xl text-xs font-bold hover:bg-white/90 transition"
                            >
                                Установить
                            </button>
                            <button 
                                @click="dismissPrompt"
                                class="text-white/80 hover:text-white px-4 py-2 text-xs"
                            >
                                Не сейчас
                            </button>
                        </div>
                    </div>
                    <button 
                        @click="dismissPrompt"
                        class="text-white/60 hover:text-white"
                    >
                        <span class="material-icons-outlined text-lg">close</span>
                    </button>
                </div>
            </div>
        </div>
    </Transition>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const showInstallPrompt = ref(false);
const isInstalled = ref(false);

onMounted(() => {
    // Проверяем, установлено ли приложение
    if (window.matchMedia('(display-mode: standalone)').matches) {
        isInstalled.value = true;
        return;
    }

    // Проверяем localStorage - не закрыл ли пользователь промпт ранее
    const dismissed = localStorage.getItem('pwa-install-dismissed');
    if (dismissed) {
        const dismissedTime = parseInt(dismissed);
        const now = Date.now();
        // Показываем снова через 7 дней
        if (now - dismissedTime < 7 * 24 * 60 * 60 * 1000) {
            return;
        }
    }

    // Показываем промпт через 3 секунды после загрузки
    setTimeout(() => {
        if (window.deferredPrompt) {
            showInstallPrompt.value = true;
        }
    }, 3000);

    // Слушаем событие beforeinstallprompt
    window.addEventListener('beforeinstallprompt', () => {
        setTimeout(() => {
            showInstallPrompt.value = true;
        }, 3000);
    });

    // Слушаем событие установки
    window.addEventListener('appinstalled', () => {
        isInstalled.value = true;
        showInstallPrompt.value = false;
    });
});

const installPWA = () => {
    if (window.showInstallPromotion) {
        window.showInstallPromotion();
        showInstallPrompt.value = false;
    }
};

const dismissPrompt = () => {
    showInstallPrompt.value = false;
    localStorage.setItem('pwa-install-dismissed', Date.now().toString());
};
</script>
