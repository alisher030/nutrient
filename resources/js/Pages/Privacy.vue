<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto px-4 py-6 sm:py-8">
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-lg p-6 sm:p-8 border border-slate-100 dark:border-slate-700">
                <!-- Header -->
                <div class="mb-6 sm:mb-8">
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white mb-2">
                        Политика конфиденциальности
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
                            1. Введение
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mb-3">
                            Настоящая Политика конфиденциальности (далее — «Политика») описывает, как Joozlet Marketplace 
                            (далее — «Сервис», «мы», «нас») собирает, использует, хранит и защищает вашу персональную информацию.
                        </p>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed">
                            Используя наш Сервис, вы соглашаетесь с условиями настоящей Политики. Если вы не согласны с какими-либо 
                            положениями, пожалуйста, не используйте наш Сервис.
                        </p>
                    </section>

                    <!-- Section 2 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            2. Собираемая информация
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mb-3">
                            Мы собираем следующие типы информации:
                        </p>
                        
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-2 mt-4">
                            2.1. Информация, предоставляемая вами
                        </h3>
                        <ul class="list-disc list-inside space-y-2 text-sm sm:text-base text-slate-700 dark:text-slate-300">
                            <li>Номер телефона для регистрации и входа в систему</li>
                            <li>Имя и фотография профиля</li>
                            <li>Информация о здоровье: возраст, рост, вес, цели здоровья</li>
                            <li>История приема добавок и протоколы здоровья</li>
                            <li>Сообщения в чате с AI-ассистентом</li>
                        </ul>

                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-2 mt-4">
                            2.2. Автоматически собираемая информация
                        </h3>
                        <ul class="list-disc list-inside space-y-2 text-sm sm:text-base text-slate-700 dark:text-slate-300">
                            <li>IP-адрес и местоположение</li>
                            <li>Тип устройства и браузера</li>
                            <li>История просмотра страниц и взаимодействия с Сервисом</li>
                            <li>Данные об использовании приложения (время сеансов, функции)</li>
                            <li>Файлы cookie и аналогичные технологии</li>
                        </ul>
                    </section>

                    <!-- Section 3 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            3. Использование информации
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mb-3">
                            Мы используем собранную информацию для следующих целей:
                        </p>
                        <ul class="list-disc list-inside space-y-2 text-sm sm:text-base text-slate-700 dark:text-slate-300">
                            <li>Предоставление и улучшение наших услуг</li>
                            <li>Персонализация рекомендаций по добавкам и протоколам здоровья</li>
                            <li>Аутентификация и безопасность учетной записи</li>
                            <li>Отправка уведомлений о приеме добавок и важных обновлениях</li>
                            <li>Анализ использования Сервиса и улучшение пользовательского опыта</li>
                            <li>Обработка платежей и транзакций</li>
                            <li>Обеспечение соблюдения наших условий использования</li>
                            <li>Связь с вами по поводу вашей учетной записи или Сервиса</li>
                        </ul>
                    </section>

                    <!-- Section 4 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            4. Передача информации третьим лицам
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mb-3">
                            Мы можем передавать вашу информацию следующим третьим лицам:
                        </p>
                        <ul class="list-disc list-inside space-y-2 text-sm sm:text-base text-slate-700 dark:text-slate-300">
                            <li><strong>Поставщикам услуг:</strong> для обработки платежей, хостинга, аналитики и других технических услуг</li>
                            <li><strong>Нутрициологам:</strong> если вы используете консультационные услуги специалистов</li>
                            <li><strong>По закону:</strong> если это требуется законом, судебным постановлением или для защиты наших прав</li>
                        </ul>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mt-3">
                            Мы не продаем и не передаем вашу персональную информацию третьим лицам в маркетинговых целях.
                        </p>
                    </section>

                    <!-- Section 5 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            5. Хранение и защита данных
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mb-3">
                            Мы применяем разумные технические и организационные меры для защиты вашей информации:
                        </p>
                        <ul class="list-disc list-inside space-y-2 text-sm sm:text-base text-slate-700 dark:text-slate-300">
                            <li>Шифрование данных при передаче (SSL/TLS)</li>
                            <li>Защищенное хранение данных на серверах</li>
                            <li>Ограниченный доступ сотрудников к персональным данным</li>
                            <li>Регулярные аудиты безопасности</li>
                            <li>Двухфакторная аутентификация (SMS-коды)</li>
                        </ul>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mt-3">
                            Однако ни один метод передачи данных через Интернет или метод электронного хранения не является 
                            полностью безопасным. Мы не можем гарантировать абсолютную безопасность вашей информации.
                        </p>
                    </section>

                    <!-- Section 6 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            6. Ваши права
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mb-3">
                            В отношении ваших персональных данных вы имеете следующие права:
                        </p>
                        <ul class="list-disc list-inside space-y-2 text-sm sm:text-base text-slate-700 dark:text-slate-300">
                            <li><strong>Доступ:</strong> запросить копию ваших персональных данных</li>
                            <li><strong>Исправление:</strong> исправить неточные или неполные данные</li>
                            <li><strong>Удаление:</strong> запросить удаление ваших данных («право на забвение»)</li>
                            <li><strong>Ограничение:</strong> ограничить обработку ваших данных</li>
                            <li><strong>Переносимость:</strong> получить ваши данные в структурированном формате</li>
                            <li><strong>Возражение:</strong> возразить против обработки ваших данных</li>
                            <li><strong>Отзыв согласия:</strong> в любое время отозвать ранее данное согласие</li>
                        </ul>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mt-3">
                            Для реализации этих прав свяжитесь с нами через форму обратной связи в приложении.
                        </p>
                    </section>

                    <!-- Section 7 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            7. Файлы cookie
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mb-3">
                            Мы используем файлы cookie и аналогичные технологии для:
                        </p>
                        <ul class="list-disc list-inside space-y-2 text-sm sm:text-base text-slate-700 dark:text-slate-300">
                            <li>Запоминания ваших предпочтений и настроек</li>
                            <li>Аналитики использования Сервиса</li>
                            <li>Обеспечения безопасности и предотвращения мошенничества</li>
                            <li>Улучшения производительности Сервиса</li>
                        </ul>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mt-3">
                            Вы можете управлять настройками файлов cookie в своем браузере, но отключение некоторых файлов 
                            cookie может ограничить функциональность Сервиса.
                        </p>
                    </section>

                    <!-- Section 8 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            8. Дети
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed">
                            Наш Сервис не предназначен для лиц младше 18 лет. Мы сознательно не собираем персональную информацию 
                            от детей. Если вам стало известно, что ребенок предоставил нам персональную информацию, пожалуйста, 
                            свяжитесь с нами, и мы примем меры для удаления такой информации.
                        </p>
                    </section>

                    <!-- Section 9 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            9. Международная передача данных
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed">
                            Ваша информация может обрабатываться в странах, отличных от страны вашего проживания. 
                            Мы принимаем меры для обеспечения того, чтобы ваши данные получали адекватный уровень защиты 
                            в соответствии с применимым законодательством.
                        </p>
                    </section>

                    <!-- Section 10 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            10. Изменения в политике
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed">
                            Мы можем периодически обновлять настоящую Политику. О существенных изменениях мы уведомим вас 
                            через Сервис, по электронной почте или другим способом. Дата последнего обновления указана в начале документа. 
                            Продолжение использования Сервиса после внесения изменений означает ваше согласие с обновленной Политикой.
                        </p>
                    </section>

                    <!-- Section 11 -->
                    <section>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-3">
                            11. Контактная информация
                        </h2>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed mb-3">
                            Если у вас есть вопросы о настоящей Политике конфиденциальности или обработке ваших данных, 
                            пожалуйста, свяжитесь с нами:
                        </p>
                        <ul class="list-none space-y-2 text-sm sm:text-base text-slate-700 dark:text-slate-300">
                            <li class="flex items-start gap-2">
                                <span class="material-icons-outlined text-slate-500 text-lg">email</span>
                                <span>Через форму обратной связи в приложении</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="material-icons-outlined text-slate-500 text-lg">location_on</span>
                                <span>Казахстан, г. Алматы</span>
                            </li>
                        </ul>
                    </section>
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
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
</script>
