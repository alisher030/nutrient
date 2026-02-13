<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto px-4 py-6 sm:py-8">
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-lg p-6 sm:p-8 border border-slate-100 dark:border-slate-700">
                <!-- Header -->
                <div class="mb-6 sm:mb-8">
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white mb-2">
                        Центр помощи
                    </h1>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400">
                        Часто задаваемые вопросы и ответы
                    </p>
                </div>

                <!-- Search Box -->
                <div class="mb-8">
                    <div class="relative">
                        <span class="material-icons-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            search
                        </span>
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Поиск по вопросам..."
                            class="w-full pl-12 pr-4 py-3 bg-slate-100 dark:bg-slate-700 border-none rounded-xl text-slate-900 dark:text-white placeholder-slate-500 focus:ring-2 focus:ring-green-500"
                        />
                    </div>
                </div>

                <!-- FAQ Categories -->
                <div class="space-y-6">
                    <!-- Category: Getting Started -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <span class="material-icons-outlined text-green-600">rocket_launch</span>
                            Начало работы
                        </h2>
                        <div class="space-y-3">
                            <FAQItem
                                question="Как зарегистрироваться в Joozlet?"
                                answer="Для регистрации нажмите кнопку 'Войти' на главной странице, введите свой номер телефона и подтвердите его с помощью SMS-кода. После этого заполните профиль с основной информацией о себе."
                            />
                            <FAQItem
                                question="Нужно ли платить за использование приложения?"
                                answer="Базовые функции Joozlet доступны бесплатно. Для расширенных возможностей (консультации с нутрициологами, персональные протоколы, детальная аналитика) доступна подписка Pro."
                            />
                            <FAQItem
                                question="Как заполнить профиль?"
                                answer="После регистрации вы будете перенаправлены на страницу онбординга. Укажите свой возраст, рост, вес, пол и цели здоровья. Эта информация поможет нам предоставлять персонализированные рекомендации."
                            />
                        </div>
                    </section>

                    <!-- Category: Products & Supplements -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <span class="material-icons-outlined text-blue-600">shopping_bag</span>
                            Товары и добавки
                        </h2>
                        <div class="space-y-3">
                            <FAQItem
                                question="Откуда берется информация о БАДах?"
                                answer="Вся информация о добавках основана на научных исследованиях из баз данных PubMed и PMC. Мы предоставляем только проверенную информацию с ссылками на оригинальные источники."
                            />
                            <FAQItem
                                question="Как добавить товар в избранное?"
                                answer="На странице товара нажмите на иконку сердца в правом верхнем углу. Избранные товары появятся в разделе 'Мой план', где вы сможете отслеживать их прием."
                            />
                            <FAQItem
                                question="Что означают категории товаров?"
                                answer="Товары разделены на категории по типу: витамины (жирорастворимые, водорастворимые), минералы, антиоксиданты, пробиотики и др. Это помогает быстро найти нужный тип добавок."
                            />
                            <FAQItem
                                question="Можно ли купить товары через приложение?"
                                answer="В текущей версии мы предоставляем информацию о товарах и рекомендации. Покупка осуществляется через партнерские магазины по предоставленным ссылкам."
                            />
                        </div>
                    </section>

                    <!-- Category: My Plan -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <span class="material-icons-outlined text-purple-600">calendar_today</span>
                            Мой план
                        </h2>
                        <div class="space-y-3">
                            <FAQItem
                                question="Как работает отслеживание приема добавок?"
                                answer="В разделе 'Мой план' добавьте товары в избранное, установите время приема и дозировку. Приложение будет отправлять уведомления о приеме и отслеживать ваш прогресс."
                            />
                            <FAQItem
                                question="Как отметить прием добавки?"
                                answer="В разделе 'Мой план' нажмите на кружок рядом с добавкой, когда примете её. Зеленая галочка означает, что прием отмечен на сегодня."
                            />
                            <FAQItem
                                question="Можно ли изменить время приема?"
                                answer="Да, нажмите на карточку товара в 'Моем плане', выберите время приема (утро, обед, вечер) и сохраните изменения."
                            />
                            <FAQItem
                                question="Что такое 'Streak' (серия дней)?"
                                answer="Streak показывает количество дней подряд, в которые вы соблюдали свой план приема добавок. Это мотивирует поддерживать регулярность."
                            />
                        </div>
                    </section>

                    <!-- Category: Protocols -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <span class="material-icons-outlined text-teal-600">assignment</span>
                            Протоколы
                        </h2>
                        <div class="space-y-3">
                            <FAQItem
                                question="Что такое протокол?"
                                answer="Протокол — это готовый набор добавок для достижения определенной цели (долголетие, когнитивная поддержка, спортивное питание и др.), составленный экспертами на основе научных данных."
                            />
                            <FAQItem
                                question="Как выбрать подходящий протокол?"
                                answer="В разделе 'Протоколы' ознакомьтесь с описанием, целями и составом каждого протокола. Выберите тот, который соответствует вашим целям и потребностям."
                            />
                            <FAQItem
                                question="Могу ли я создать свой протокол?"
                                answer="Если вы нутрициолог или эксперт, вы можете создавать собственные протоколы в разделе 'Мои протоколы'. Для обычных пользователей доступны готовые протоколы от экспертов."
                            />
                            <FAQItem
                                question="Как применить протокол к своему плану?"
                                answer="Откройте протокол и нажмите 'Добавить в мой план'. Все добавки из протокола будут добавлены в ваш личный план с рекомендованными дозировками и временем приема."
                            />
                        </div>
                    </section>

                    <!-- Category: AI Assistant -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <span class="material-icons-outlined text-amber-600">smart_toy</span>
                            AI-ассистент
                        </h2>
                        <div class="space-y-3">
                            <FAQItem
                                question="Что может AI-ассистент?"
                                answer="AI-ассистент помогает подобрать добавки на основе ваших целей, отвечает на вопросы о здоровье и питании, объясняет взаимодействие добавок и предоставляет научно обоснованные рекомендации."
                            />
                            <FAQItem
                                question="Насколько точны рекомендации AI?"
                                answer="AI использует базу научных данных из PubMed и PMC, но его рекомендации носят информационный характер и не заменяют консультацию врача. Всегда консультируйтесь со специалистом перед началом приема добавок."
                            />
                            <FAQItem
                                question="Сохраняется ли история чата?"
                                answer="Да, для зарегистрированных пользователей история чата сохраняется. Вы можете в любой момент вернуться к предыдущим беседам и рекомендациям."
                            />
                        </div>
                    </section>

                    <!-- Category: Profile & Account -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <span class="material-icons-outlined text-orange-600">person</span>
                            Профиль и аккаунт
                        </h2>
                        <div class="space-y-3">
                            <FAQItem
                                question="Как изменить данные профиля?"
                                answer="В разделе 'Профиль' нажмите кнопку 'Изменить анкету'. Обновите необходимую информацию (имя, возраст, рост, вес, цели) и сохраните изменения."
                            />
                            <FAQItem
                                question="Как загрузить фото профиля?"
                                answer="В профиле нажмите на иконку камеры рядом с аватаром, выберите фото с устройства (максимум 5MB). Фото будет загружено автоматически."
                            />
                            <FAQItem
                                question="Как удалить аккаунт?"
                                answer="Для удаления аккаунта свяжитесь с нами через форму обратной связи. Мы обработаем ваш запрос в течение 7 рабочих дней."
                            />
                            <FAQItem
                                question="Как сменить номер телефона?"
                                answer="В текущей версии смена номера телефона недоступна. Обратитесь в поддержку для помощи в изменении контактных данных."
                            />
                        </div>
                    </section>

                    <!-- Category: Subscription -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <span class="material-icons-outlined text-yellow-600">workspace_premium</span>
                            Подписка Pro
                        </h2>
                        <div class="space-y-3">
                            <FAQItem
                                question="Что входит в подписку Pro?"
                                answer="Pro-подписка включает: консультации с нутрициологами, персональные протоколы, детальную аналитику здоровья, приоритетную поддержку и доступ к эксклюзивному контенту."
                            />
                            <FAQItem
                                question="Сколько стоит подписка?"
                                answer="Доступны несколько тарифов: месячная, квартальная и годовая подписка. Подробности и актуальные цены смотрите в разделе 'Подписка Pro'."
                            />
                            <FAQItem
                                question="Как отменить подписку?"
                                answer="Вы можете отменить подписку в любое время в настройках подписки. Доступ к Pro-функциям сохранится до конца оплаченного периода."
                            />
                        </div>
                    </section>

                    <!-- Category: Safety & Privacy -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <span class="material-icons-outlined text-red-600">security</span>
                            Безопасность и конфиденциальность
                        </h2>
                        <div class="space-y-3">
                            <FAQItem
                                question="Безопасны ли мои данные?"
                                answer="Мы используем современные методы шифрования (SSL/TLS) для защиты ваших данных. Подробнее о мерах безопасности читайте в Политике конфиденциальности."
                            />
                            <FAQItem
                                question="Кто имеет доступ к моим данным о здоровье?"
                                answer="Ваши данные о здоровье видны только вам и нутрициологам, с которыми вы консультируетесь. Мы не передаем персональные данные третьим лицам в маркетинговых целях."
                            />
                            <FAQItem
                                question="Как используются мои данные?"
                                answer="Данные используются для предоставления персонализированных рекомендаций, улучшения сервиса и отправки уведомлений о приеме добавок. Подробнее в Политике конфиденциальности."
                            />
                        </div>
                    </section>

                    <!-- Category: Technical Issues -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <span class="material-icons-outlined text-gray-600">build</span>
                            Технические вопросы
                        </h2>
                        <div class="space-y-3">
                            <FAQItem
                                question="Не приходят уведомления"
                                answer="Проверьте настройки уведомлений в приложении и настройки телефона. Убедитесь, что для приложения разрешены уведомления и они не заблокированы режимом 'Не беспокоить'."
                            />
                            <FAQItem
                                question="Приложение работает медленно"
                                answer="Попробуйте очистить кэш приложения, закрыть другие приложения или перезагрузить устройство. Если проблема сохраняется, свяжитесь с поддержкой."
                            />
                            <FAQItem
                                question="Не могу войти в аккаунт"
                                answer="Убедитесь, что вводите правильный номер телефона. Проверьте интернет-соединение. Если SMS-код не приходит, попробуйте запросить новый код через минуту."
                            />
                            <FAQItem
                                question="Как сообщить об ошибке?"
                                answer="Используйте форму обратной связи в приложении или напишите нам с описанием проблемы. Приложите скриншоты, если возможно — это поможет нам быстрее решить проблему."
                            />
                        </div>
                    </section>
                </div>

                <!-- Contact Support -->
                <div class="mt-8 p-6 bg-gradient-to-br from-green-50 to-blue-50 dark:from-green-900/20 dark:to-blue-900/20 rounded-2xl border border-green-200 dark:border-green-800">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="material-icons-outlined text-white text-2xl">support_agent</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">
                                Не нашли ответ?
                            </h3>
                            <p class="text-sm text-slate-700 dark:text-slate-300 mb-4">
                                Наша команда поддержки готова помочь вам с любыми вопросами.
                            </p>
                            <button
                                class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-xl font-medium transition-colors flex items-center gap-2"
                            >
                                <span class="material-icons-outlined text-sm">chat</span>
                                Связаться с поддержкой
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Back Button -->
                <div class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-700">
                    <Link 
                        href="/profile"
                        class="inline-flex items-center gap-2 text-green-600 hover:text-green-700 dark:text-green-400 dark:hover:text-green-300 transition-colors text-sm sm:text-base font-medium"
                    >
                        <span class="material-icons-outlined text-lg">arrow_back</span>
                        Вернуться в профиль
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const searchQuery = ref('');

// FAQ Item Component
const FAQItem = {
    props: {
        question: String,
        answer: String,
    },
    template: `
        <details class="group bg-slate-50 dark:bg-slate-700/50 rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
            <summary class="flex items-center justify-between p-4 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                <span class="font-semibold text-sm sm:text-base text-slate-900 dark:text-white pr-4">
                    {{ question }}
                </span>
                <span class="material-icons-outlined text-slate-400 group-open:rotate-180 transition-transform flex-shrink-0">
                    expand_more
                </span>
            </summary>
            <div class="px-4 pb-4 pt-2">
                <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed">
                    {{ answer }}
                </p>
            </div>
        </details>
    `,
};
</script>

<style scoped>
/* Hide default marker */
details summary {
    list-style: none;
}
details summary::-webkit-details-marker {
    display: none;
}
</style>
