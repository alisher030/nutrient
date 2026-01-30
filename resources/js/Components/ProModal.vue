<template>
    <Teleport to="body">
        <Transition name="modal">
            <div
                v-if="modelValue"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                @click.self="close"
            >
                <div class="bg-white dark:bg-slate-800 rounded-3xl max-w-md w-full shadow-2xl transform transition-all">
                    <!-- Header -->
                    <div class="relative p-6 text-center">
                        <button
                            @click="close"
                            class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-full transition-colors"
                        >
                            <span class="material-icons-outlined text-xl">close</span>
                        </button>
                        
                        <div class="w-16 h-16 mx-auto bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center mb-4">
                            <span class="material-icons-outlined text-white text-3xl">workspace_premium</span>
                        </div>
                        
                        <h2 class="text-2xl font-bold text-black dark:text-white mb-2">
                            Получите Pro подписку
                        </h2>
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            Разблокируйте все возможности ИИ-ассистента
                        </p>
                    </div>

                    <!-- Features -->
                    <div class="px-6 pb-4 space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="material-icons-outlined text-blue-600 dark:text-blue-400 text-sm">check</span>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-semibold text-black dark:text-white mb-1">
                                    Безлимитные консультации
                                </h3>
                                <p class="text-xs text-slate-600 dark:text-slate-400">
                                    Общайтесь с ИИ без ограничений по количеству сообщений
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="material-icons-outlined text-blue-600 dark:text-blue-400 text-sm">check</span>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-semibold text-black dark:text-white mb-1">
                                    Персональные протоколы
                                </h3>
                                <p class="text-xs text-slate-600 dark:text-slate-400">
                                    ИИ создаст индивидуальный план приема добавок под ваши цели
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="material-icons-outlined text-blue-600 dark:text-blue-400 text-sm">check</span>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-semibold text-black dark:text-white mb-1">
                                    Анализ крови с ИИ
                                </h3>
                                <p class="text-xs text-slate-600 dark:text-slate-400">
                                    Загрузите результаты анализов и получите рекомендации
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="material-icons-outlined text-blue-600 dark:text-blue-400 text-sm">check</span>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-semibold text-black dark:text-white mb-1">
                                    Приоритетная поддержка
                                </h3>
                                <p class="text-xs text-slate-600 dark:text-slate-400">
                                    Быстрые ответы и помощь от команды нутрициологов
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing -->
                    <div class="px-6 pb-4">
                        <div class="bg-gradient-to-br from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-800/20 rounded-2xl p-4 text-center border border-amber-200 dark:border-amber-800">
                            <div class="flex items-baseline justify-center gap-2 mb-2">
                                <span class="text-3xl font-bold text-black dark:text-white">4 990 ₸</span>
                                <span class="text-sm text-slate-600 dark:text-slate-400">/месяц</span>
                            </div>
                            <p class="text-xs text-amber-700 dark:text-amber-400 font-medium">
                                Первые 7 дней бесплатно
                            </p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="p-6 space-y-3">
                        <Link
                            href="/subscription"
                            class="block w-full py-3 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white rounded-xl text-center font-semibold transition-all shadow-lg hover:shadow-xl"
                        >
                            Попробовать Pro бесплатно
                        </Link>
                        <button
                            @click="close"
                            class="block w-full py-3 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white text-sm font-medium transition-colors"
                        >
                            Может быть позже
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    modelValue: Boolean,
});

const emit = defineEmits(['update:modelValue']);

const close = () => {
    emit('update:modelValue', false);
};
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}

.modal-enter-active > div,
.modal-leave-active > div {
    transition: transform 0.3s ease;
}

.modal-enter-from > div,
.modal-leave-to > div {
    transform: scale(0.95);
}
</style>
