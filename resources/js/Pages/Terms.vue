<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto px-4 py-6 sm:py-8">
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-lg p-6 sm:p-8 border border-slate-100 dark:border-slate-700">
                <!-- Header -->
                <div class="mb-6 sm:mb-8">
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white mb-2">
                        Условия использования
                    </h1>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400">
                        Последнее обновление: {{ new Date().toLocaleDateString('ru-RU', { year: 'numeric', month: 'long', day: 'numeric' }) }}
                    </p>
                </div>

                <!-- Content -->
                <div class="prose prose-slate dark:prose-invert max-w-none space-y-6">
                    <!-- Section 1 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            1. Общие положения
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mb-3">
                            Настоящие Условия использования (далее — «Условия») регулируют отношения между вами и Joozlet Marketplace 
                            (далее — «Сервис», «мы», «нас») при использовании нашего веб-сайта и мобильного приложения.
                        </p>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed">
                            Используя наш Сервис, вы соглашаетесь с данными Условиями. Если вы не согласны с какими-либо 
                            положениями, пожалуйста, не используйте наш Сервис.
                        </p>
                    </section>

                    <!-- Section 2 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            2. Описание сервиса
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mb-3">
                            Joozlet Marketplace — это платформа для поиска, сравнения и приобретения биологически активных добавок 
                            (БАД) и получения персональных рекомендаций по здоровью.
                        </p>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed">
                            Мы предоставляем информацию о продуктах, научных исследованиях и протоколах здоровья, но не заменяем 
                            консультацию с квалифицированным врачом.
                        </p>
                    </section>

                    <!-- Section 3 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            3. Регистрация и учетная запись
                        </h2>
                        <ul class="list-disc list-inside space-y-2 text-sm sm:text-base text-slate-700 dark:text-slate-300">
                            <li>Для использования некоторых функций Сервиса требуется регистрация</li>
                            <li>Вы обязуетесь предоставлять точную и актуальную информацию</li>
                            <li>Вы несете ответственность за сохранность своих учетных данных</li>
                            <li>Вы обязуетесь немедленно уведомлять нас о любом несанкционированном использовании вашей учетной записи</li>
                        </ul>
                    </section>

                    <!-- Section 4 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            4. Использование сервиса
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mb-3">
                            Вы соглашаетесь использовать Сервис только в законных целях и в соответствии с настоящими Условиями.
                        </p>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mb-3 font-semibold">
                            Запрещается:
                        </p>
                        <ul class="list-disc list-inside space-y-2 text-sm sm:text-base text-slate-700 dark:text-slate-300">
                            <li>Использовать Сервис для любых незаконных целей</li>
                            <li>Нарушать права интеллектуальной собственности</li>
                            <li>Распространять вредоносное программное обеспечение</li>
                            <li>Попытки несанкционированного доступа к Сервису</li>
                            <li>Создавать поддельные учетные записи</li>
                        </ul>
                    </section>

                    <!-- Section 5 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            5. Медицинские рекомендации
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mb-3">
                            Информация, предоставляемая нашим Сервисом, включая рекомендации по добавкам и протоколам здоровья, 
                            предназначена только для информационных целей и не является медицинским советом.
                        </p>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed">
                            Перед началом приема любых добавок или изменением диеты обязательно проконсультируйтесь с квалифицированным 
                            врачом или специалистом по здоровью.
                        </p>
                    </section>

                    <!-- Section 6 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            6. Конфиденциальность
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed">
                            Использование ваших персональных данных регулируется нашей Политикой конфиденциальности. 
                            Используя Сервис, вы соглашаетесь с обработкой ваших данных в соответствии с этой политикой.
                        </p>
                    </section>

                    <!-- Section 7 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            7. Интеллектуальная собственность
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed">
                            Весь контент Сервиса, включая тексты, графику, логотипы, изображения и программное обеспечение, 
                            является собственностью Joozlet Marketplace или его лицензиаров и защищен законами об интеллектуальной собственности.
                        </p>
                    </section>

                    <!-- Section 8 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            8. Ограничение ответственности
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mb-3">
                            Сервис предоставляется «как есть» без каких-либо гарантий. Мы не гарантируем, что Сервис будет работать 
                            без ошибок или перерывов.
                        </p>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed">
                            Мы не несем ответственности за любые прямые, косвенные, случайные или последующие убытки, возникшие в результате 
                            использования или невозможности использования Сервиса.
                        </p>
                    </section>

                    <!-- Section 9 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            9. Изменения условий
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed">
                            Мы оставляем за собой право изменять настоящие Условия в любое время. О существенных изменениях мы уведомим 
                            вас через Сервис или по электронной почте. Продолжение использования Сервиса после внесения изменений означает 
                            ваше согласие с новыми Условиями.
                        </p>
                    </section>

                    <!-- Section 10 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            10. Контакты
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed">
                            По всем вопросам, связанным с настоящими Условиями, вы можете связаться с нами через форму обратной связи 
                            в приложении или по электронной почте.
                        </p>
                    </section>
                </div>

                <!-- Back Button -->
                <div class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-700">
                    <Link 
                        href="/login"
                        class="inline-flex items-center gap-2 text-primary hover:text-primary/80 transition-colors text-sm sm:text-base font-medium"
                    >
                        <span class="material-icons-outlined text-lg">arrow_back</span>
                        Вернуться к входу
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
</script>
