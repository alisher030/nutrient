<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto px-4 py-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-20 h-20 mx-auto bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center mb-4">
                    <span class="material-icons-outlined text-white text-4xl">workspace_premium</span>
                </div>
                <h1 class="text-3xl font-bold text-black dark:text-white mb-2">
                    Joozlet Pro
                </h1>
                <p class="text-lg text-slate-600 dark:text-slate-400">
                    Персональный нутрициолог в вашем кармане
                </p>
            </div>

            <!-- Pricing Card -->
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden mb-8">
                <div class="bg-gradient-to-br from-amber-500 to-amber-600 p-6 text-center text-white">
                    <div class="flex items-baseline justify-center gap-2 mb-2">
                        <span class="text-5xl font-bold">4 990 ₸</span>
                        <span class="text-lg opacity-80">/месяц</span>
                    </div>
                    <p class="text-amber-100 font-medium">
                        Первые 7 дней бесплатно
                    </p>
                </div>

                <!-- Features List -->
                <div class="p-8 space-y-4">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="material-icons-outlined text-blue-600 dark:text-blue-400">chat</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-black dark:text-white mb-1">
                                Безлимитные консультации с ИИ
                            </h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">
                                Задавайте неограниченное количество вопросов персональному ИИ-нутрициологу. Получайте мгновенные ответы на любые вопросы о добавках, витаминах и здоровье.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="material-icons-outlined text-purple-600 dark:text-purple-400">analytics</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-black dark:text-white mb-1">
                                Анализ крови с ИИ
                            </h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">
                                Загрузите результаты анализов, и ИИ определит ваши дефициты, даст персональные рекомендации по добавкам и дозировкам на основе ваших показателей.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="material-icons-outlined text-green-600 dark:text-green-400">description</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-black dark:text-white mb-1">
                                Персональные протоколы
                            </h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">
                                ИИ создаст индивидуальный план приема добавок под ваши конкретные цели: похудение, набор массы, укрепление иммунитета, борьба со стрессом и другие.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-orange-100 dark:bg-orange-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="material-icons-outlined text-orange-600 dark:text-orange-400">notifications_active</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-black dark:text-white mb-1">
                                Напоминания о приеме
                            </h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">
                                Настройте персональные уведомления о времени приема добавок. ИИ поможет создать оптимальный график с учетом совместимости нутриентов.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-pink-100 dark:bg-pink-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="material-icons-outlined text-pink-600 dark:text-pink-400">support_agent</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-black dark:text-white mb-1">
                                Приоритетная поддержка
                            </h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">
                                Получите быстрые ответы от нашей команды сертифицированных нутрициологов. Консультации с реальными специалистами в сложных случаях.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="material-icons-outlined text-indigo-600 dark:text-indigo-400">auto_awesome</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-black dark:text-white mb-1">
                                Ранний доступ к новым функциям
                            </h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">
                                Будьте первыми, кто опробует новые возможности платформы: интеграцию с фитнес-трекерами, генетический анализ и другие инновации.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- CTA -->
                <div class="p-8 bg-slate-50 dark:bg-slate-900/50 border-t border-slate-200 dark:border-slate-700">
                    <button
                        @click="subscribe"
                        :disabled="loading"
                        class="w-full py-4 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white rounded-xl text-lg font-bold transition-all shadow-lg hover:shadow-xl disabled:opacity-50"
                    >
                        {{ loading ? 'Подключение...' : 'Попробовать 7 дней бесплатно' }}
                    </button>
                    <p class="text-xs text-center text-slate-500 dark:text-slate-400 mt-4">
                        Отмените подписку в любое время. Без скрытых платежей.
                    </p>
                </div>
            </div>

            <!-- FAQ -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200 dark:border-slate-700">
                <h2 class="text-xl font-bold text-black dark:text-white mb-4">
                    Часто задаваемые вопросы
                </h2>
                <div class="space-y-4">
                    <div>
                        <h3 class="font-semibold text-black dark:text-white mb-1">
                            Как работает бесплатный период?
                        </h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            Вы получаете полный доступ ко всем функциям Pro на 7 дней. Если не отмените подписку, с 8-го дня начнется автоматическое списание 4 990 ₸ ежемесячно.
                        </p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-black dark:text-white mb-1">
                            Можно ли отменить подписку?
                        </h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            Да, вы можете отменить подписку в любой момент в настройках профиля. Доступ к Pro функциям сохранится до конца оплаченного периода.
                        </p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-black dark:text-white mb-1">
                            Какие способы оплаты доступны?
                        </h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            Мы принимаем карты Visa, Mastercard, а также Kaspi Gold и другие локальные методы оплаты через безопасный платежный шлюз.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const loading = ref(false);

const subscribe = () => {
    loading.value = true;
    
    // TODO: Integrate with payment gateway
    setTimeout(() => {
        alert('Функция подписки будет доступна в ближайшее время!');
        loading.value = false;
    }, 1000);
};
</script>
