<template>
    <AppLayout>
        <div class="max-w-md mx-auto bg-white dark:bg-slate-900 min-h-screen">
            <!-- Header -->
            <div class="sticky top-0 bg-white dark:bg-slate-900 z-20 px-4 py-4 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center justify-between">
                    <h1 class="text-xl font-bold text-slate-900 dark:text-white">
                        Личный кабинет
                    </h1>
                    <button
                        @click="showSettings = true"
                        class="w-10 h-10 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full transition-colors"
                    >
                        <span class="material-icons-outlined">settings</span>
                    </button>
                </div>
            </div>

            <!-- Profile Card -->
            <div class="px-4 py-6">
                <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700 mb-6">
                    <!-- Avatar & Name -->
                    <div class="flex flex-col items-center text-center mb-6">
                        <div class="relative mb-4">
                            <div class="w-24 h-24 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full flex items-center justify-center overflow-hidden">
                                <img
                                    v-if="user.avatar || avatarPreview"
                                    :src="avatarPreview || user.avatar"
                                    :alt="user.name"
                                    class="w-full h-full object-cover"
                                />
                                <span v-else class="material-icons-outlined text-white text-5xl">person</span>
                            </div>
                            
                            <!-- Verified Badge -->
                            <div 
                                v-if="user.is_verified"
                                class="absolute top-0 right-0 w-7 h-7 bg-blue-500 rounded-full flex items-center justify-center border-2 border-white dark:border-slate-800 shadow-lg"
                                title="Верифицированный пользователь"
                            >
                                <span class="material-icons text-white text-sm">verified</span>
                            </div>
                            
                            <!-- Edit Avatar Button -->
                            <button
                                @click="triggerAvatarUpload"
                                class="absolute bottom-0 right-0 w-8 h-8 bg-blue-500 hover:bg-blue-600 rounded-full flex items-center justify-center border-2 border-white dark:border-slate-800 transition-colors shadow-lg"
                                title="Изменить фото"
                            >
                                <span class="material-icons-outlined text-white text-sm">photo_camera</span>
                            </button>
                            <!-- Hidden file input -->
                            <input
                                ref="avatarInput"
                                type="file"
                                accept="image/*"
                                @change="handleAvatarChange"
                                class="hidden"
                            />
                        </div>

                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-1">
                            {{ user.name }}
                        </h2>
                        <p class="text-sm text-purple-600 dark:text-purple-400 font-medium mb-2">
                            {{ user.role_label || 'Клиент' }}
                        </p>
                        
                        <!-- Subscription Status -->
                        <div class="mb-4">
                            <div 
                                v-if="user.is_pro_active"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-amber-400 to-orange-500 text-white rounded-full text-xs font-semibold"
                            >
                                <span class="material-icons-outlined text-sm">workspace_premium</span>
                                <span>Pro подписка активна</span>
                            </div>
                            <div 
                                v-else
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400 rounded-full text-xs font-medium"
                            >
                                <span class="material-icons-outlined text-sm">block</span>
                                <span>Нет подписки</span>
                            </div>
                            <p 
                                v-if="user.is_pro_active && user.pro_expires_at_formatted" 
                                class="text-xs text-slate-500 dark:text-slate-400 mt-2"
                            >
                                Действует до {{ user.pro_expires_at_formatted }}
                            </p>
                        </div>

                        <!-- Stats Grid -->
                        <div class="grid grid-cols-3 gap-4 w-full mb-6">
                            <div class="text-center">
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">ВОЗРАСТ</p>
                                <p class="text-lg font-bold text-slate-900 dark:text-white">
                                    {{ profile?.age || '—' }} {{ profile?.age ? 'года' : '' }}
                                </p>
                            </div>
                            <div class="text-center">
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">РОСТ</p>
                                <p class="text-lg font-bold text-slate-900 dark:text-white">
                                    {{ profile?.height || '—' }} {{ profile?.height ? 'см' : '' }}
                                </p>
                            </div>
                            <div class="text-center">
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">ВЕС</p>
                                <p class="text-lg font-bold text-slate-900 dark:text-white">
                                    {{ profile?.weight || '—' }} {{ profile?.weight ? 'кг' : '' }}
                                </p>
                            </div>
                        </div>

                        <!-- Goal -->
                        <div class="w-full mb-6">
                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-2">ЦЕЛЬ</p>
                            <p class="text-base font-semibold text-green-600 dark:text-green-400">
                                {{ profile?.goals || 'Биохакинг' }}
                            </p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-3 w-full">
                            <button
                                @click="showEditModal = true"
                                class="flex-1 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold transition-colors flex items-center justify-center gap-2"
                            >
                                <span class="material-icons-outlined text-sm">edit</span>
                                Изменить анкету
                            </button>
                        </div>
                        <button
                            @click="share"
                            class="mt-3 w-full py-3 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-900 dark:text-white rounded-xl font-semibold transition-colors flex items-center justify-center gap-2"
                        >
                            <span class="material-icons-outlined text-sm">share</span>
                            Поделиться
                        </button>
                    </div>
                </div>

                <!-- My Plan Card -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                            Мой план
                        </h3>
                        <Link
                            href="/my-plan"
                            class="text-sm font-semibold text-green-600 dark:text-green-400 hover:text-green-700"
                        >
                            АКТИВЕН
                        </Link>
                    </div>

                    <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700">
                        <!-- Protocol Info -->
                        <div class="flex items-start gap-4 mb-4">
                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="material-icons-outlined text-blue-600 dark:text-blue-400 text-xl">
                                    assignment
                                </span>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-slate-900 dark:text-white mb-1">
                                    Протокол: Долголетие
                                </h4>
                                <p class="text-sm text-slate-600 dark:text-slate-400">
                                    {{ planStats.totalProducts }} препаратов в отслеживании
                                </p>
                            </div>
                        </div>

                        <!-- Progress -->
                        <div class="mb-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-medium text-slate-600 dark:text-slate-400">
                                    Прогресс сегодня
                                </span>
                                <span class="text-xs font-bold text-green-600 dark:text-green-400">
                                    {{ planStats.completionPercentage }}%
                                </span>
                            </div>
                            <div class="h-2 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                                <div
                                    class="h-full bg-green-500 rounded-full transition-all duration-500"
                                    :style="{ width: `${planStats.completionPercentage}%` }"
                                ></div>
                            </div>
                        </div>

                        <!-- Time Stats -->
                        <div class="flex items-center justify-between">
                            <div class="text-center flex-1">
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">ОСТАЛОСЬ</p>
                                <p class="text-base font-bold text-slate-900 dark:text-white">
                                    {{ planStats.daysRemaining || 12 }} дней
                                </p>
                            </div>
                            <div class="w-px h-8 bg-slate-200 dark:bg-slate-700"></div>
                            <div class="text-center flex-1">
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">СЛЕД. ПРИЕМ</p>
                                <p class="text-base font-bold text-blue-600 dark:text-blue-400">
                                    {{ planStats.nextIntakeTime }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- My Subscriptions -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                            Мои подписки
                        </h3>
                        <button class="text-sm font-semibold text-green-600 dark:text-green-400 hover:text-green-700">
                            Все эксперты
                        </button>
                    </div>

                    <div class="flex gap-4 overflow-x-auto no-scrollbar pb-2">
                        <Link
                            v-for="expert in subscriptions"
                            :key="expert.id"
                            :href="`/experts/${expert.id}`"
                            class="flex-shrink-0 cursor-pointer"
                        >
                            <div class="relative w-20">
                                <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-white dark:border-slate-800 shadow-md mx-auto hover:opacity-80 transition-opacity">
                                    <img
                                        :src="expert.avatar"
                                        :alt="expert.name"
                                        class="w-full h-full object-cover"
                                    />
                                </div>
                                <!-- Online Badge -->
                                <div class="absolute top-0 right-2 w-3 h-3 bg-green-500 rounded-full border-2 border-white dark:border-slate-900"></div>
                                <p class="text-xs text-center text-slate-900 dark:text-white font-medium mt-2 truncate">
                                    {{ expert.name }}
                                </p>
                            </div>
                        </Link>
                    </div>
                </div>

                <!-- Intake History -->
                <div class="mb-6">
                    <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-base font-bold text-slate-900 dark:text-white">
                                История приема
                            </h3>
                            <div class="text-right">
                                <p class="text-xs font-semibold text-green-600 dark:text-green-400">
                                    +12% к
                                </p>
                                <p class="text-xs text-green-600 dark:text-green-400">
                                    прошлой неделе
                                </p>
                            </div>
                        </div>

                        <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">
                            Соблюдение графика за последние 7 дней
                        </p>

                        <!-- Week Chart -->
                        <div class="flex items-end justify-between gap-2 h-32 mb-2">
                            <div
                                v-for="(day, index) in weekHistory"
                                :key="index"
                                class="flex-1 flex flex-col items-center gap-2"
                            >
                                <div class="flex-1 w-full flex items-end">
                                    <div
                                        :class="[
                                            'w-full rounded-t-lg transition-all',
                                            day.completed >= 80 ? 'bg-green-500' : 'bg-slate-200 dark:bg-slate-700'
                                        ]"
                                        :style="{ height: `${day.completed}%` }"
                                    ></div>
                                </div>
                                <span class="text-xs font-medium text-slate-600 dark:text-slate-400">
                                    {{ day.label }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Health Status -->
                <div class="mb-6">
                    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-3xl p-6 text-white">
                        <div class="flex items-start gap-3 mb-3">
                            <span class="material-icons-outlined text-2xl">verified</span>
                            <div class="flex-1">
                                <p class="text-xs font-semibold opacity-90 mb-1">СТАТУС</p>
                                <h3 class="text-2xl font-bold mb-2">Оптимальный</h3>
                                <p class="text-sm opacity-90 leading-relaxed">
                                    Ваши показатели здоровья на 95% лучше среднего уровня для вашей возрастной группы.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Streak -->
                <div class="mb-6">
                    <button class="w-full bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-100 dark:border-slate-700 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-orange-100 dark:bg-orange-900/30 rounded-xl flex items-center justify-center">
                                <span class="material-icons-outlined text-orange-600 dark:text-orange-400">local_fire_department</span>
                            </div>
                            <div class="text-left">
                                <p class="text-xs text-slate-500 dark:text-slate-400">STREAK</p>
                                <p class="text-lg font-bold text-slate-900 dark:text-white">14 Дней</p>
                            </div>
                        </div>
                        <span class="material-icons-outlined text-slate-400">chevron_right</span>
                    </button>
                </div>

                <!-- My Protocols (only for nutritionists) -->
                <div v-if="canCreateProtocols" class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                            Мои протоколы
                        </h3>
                        <Link
                            href="/user-protocols/create"
                            class="w-10 h-10 bg-green-500 hover:bg-green-600 text-white rounded-full flex items-center justify-center transition-colors"
                        >
                            <span class="material-icons-outlined text-xl">add</span>
                        </Link>
                    </div>

                    <div v-if="userProtocols.length > 0" class="grid grid-cols-2 gap-4 mb-6">
                        <div
                            v-for="protocol in userProtocols"
                            :key="protocol.id"
                            class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-100 dark:border-slate-700 relative group"
                        >
                            <div
                                :style="{
                                    background: `linear-gradient(135deg, ${protocol.gradient_from}, ${protocol.gradient_to})`
                                }"
                                class="w-10 h-10 rounded-xl flex items-center justify-center mb-3"
                            >
                                <span class="material-icons-outlined text-white">{{ protocol.icon }}</span>
                            </div>
                            <h4 class="font-semibold text-sm text-slate-900 dark:text-white mb-2">
                                {{ protocol.title }}
                            </h4>
                            <p v-if="protocol.description" class="text-xs text-slate-600 dark:text-slate-400 mb-3 line-clamp-2">
                                {{ protocol.description }}
                            </p>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500 dark:text-slate-400">{{ protocol.created_at }}</span>
                                <span class="text-green-600 dark:text-green-400 font-semibold">
                                    {{ protocol.products_count }} добавок
                                </span>
                            </div>
                            
                            <!-- Edit/Delete buttons on hover -->
                            <div class="absolute top-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <Link
                                    :href="`/user-protocols/${protocol.id}/edit`"
                                    class="w-8 h-8 bg-blue-500 hover:bg-blue-600 text-white rounded-lg flex items-center justify-center"
                                >
                                    <span class="material-icons-outlined text-sm">edit</span>
                                </Link>
                                <button
                                    @click="confirmDelete(protocol)"
                                    class="w-8 h-8 bg-red-500 hover:bg-red-600 text-white rounded-lg flex items-center justify-center"
                                >
                                    <span class="material-icons-outlined text-sm">delete</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div v-else class="text-center py-8">
                        <span class="material-icons-outlined text-slate-300 dark:text-slate-600 text-5xl mb-3">layers_clear</span>
                        <p class="text-slate-500 dark:text-slate-400 mb-4">
                            У вас пока нет протоколов
                        </p>
                        <Link
                            href="/user-protocols/create"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold transition-colors"
                        >
                            <span class="material-icons-outlined text-sm">add</span>
                            Создать первый протокол
                        </Link>
                    </div>
                </div>

                <!-- Saved Protocols -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                            Сохраненные протоколы
                        </h3>
                        <Link
                            href="/protocols"
                            class="text-sm font-semibold text-green-600 dark:text-green-400 hover:text-green-700"
                        >
                            Все протоколы
                        </Link>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Saved Protocol Card 1 -->
                        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-100 dark:border-slate-700">
                            <div class="w-10 h-10 bg-teal-100 dark:bg-teal-900/30 rounded-xl flex items-center justify-center mb-3">
                                <span class="material-icons-outlined text-teal-600 dark:text-teal-400">psychology</span>
                            </div>
                            <h4 class="font-semibold text-sm text-slate-900 dark:text-white mb-2">
                                Когнитивная поддержка
                            </h4>
                            <p class="text-xs text-slate-600 dark:text-slate-400 mb-3">
                                Комплекс для улучшения памяти и концентрации в стрессовые периоды...
                            </p>
                            <div class="flex items-center gap-2 mb-3">
                                <div class="flex -space-x-2">
                                    <div class="w-6 h-6 rounded-full bg-red-400 border-2 border-white dark:border-slate-800 flex items-center justify-center">
                                        <img src="https://ui-avatars.com/api/?name=A+Petrov&background=ef4444&color=fff" class="w-full h-full rounded-full" />
                                    </div>
                                </div>
                                <span class="text-xs text-slate-600 dark:text-slate-400">Д-р А. Петров</span>
                            </div>
                            <button class="text-xs text-green-600 dark:text-green-400 font-semibold">
                                4 добавки
                            </button>
                        </div>

                        <!-- Saved Protocol Card 2 -->
                        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-100 dark:border-slate-700">
                            <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center mb-3">
                                <span class="material-icons-outlined text-blue-600 dark:text-blue-400">fitness_center</span>
                            </div>
                            <h4 class="font-semibold text-sm text-slate-900 dark:text-white mb-2">
                                Спортивное питание
                            </h4>
                            <p class="text-xs text-slate-600 dark:text-slate-400 mb-3">
                                Ускоренное восстановление и оптимизация...
                            </p>
                            <div class="flex items-center gap-2 mb-3">
                                <div class="flex -space-x-2">
                                    <div class="w-6 h-6 rounded-full bg-green-400 border-2 border-white dark:border-slate-800 flex items-center justify-center">
                                        <img src="https://ui-avatars.com/api/?name=R+Sinha&background=10b981&color=fff" class="w-full h-full rounded-full" />
                                    </div>
                                </div>
                                <span class="text-xs text-slate-600 dark:text-slate-400">Д-р Р. Синха</span>
                            </div>
                            <button class="text-xs text-green-600 dark:text-green-400 font-semibold">
                                6 добавок
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Logout Button -->
                <Link
                    method="post"
                    href="/logout"
                    as="button"
                    class="w-full py-3 bg-red-500 hover:bg-red-600 text-white rounded-xl font-semibold transition-colors flex items-center justify-center gap-2"
                >
                    <span class="material-icons-outlined text-sm">logout</span>
                    Выйти из аккаунта
                </Link>
            </div>

            <!-- Edit Modal -->
            <Teleport to="body">
                <div
                    v-if="showEditModal"
                    @click.self="showEditModal = false"
                    class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-black/50 backdrop-blur-sm p-4"
                >
                    <div
                        @click.stop
                        class="bg-white dark:bg-slate-800 rounded-3xl w-full max-w-md max-h-[90vh] overflow-y-auto"
                    >
                        <!-- Modal Header -->
                        <div class="sticky top-0 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 p-4 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                Редактировать профиль
                            </h3>
                            <button
                                @click="showEditModal = false"
                                class="w-8 h-8 flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 rounded-full hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
                            >
                                <span class="material-icons-outlined text-xl">close</span>
                            </button>
                        </div>

                        <!-- Form -->
                        <form @submit.prevent="updateProfile" class="p-6 space-y-4">
                            <!-- Avatar Upload -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                    Фото профиля
                                </label>
                                <div class="flex items-center gap-4">
                                    <div class="w-20 h-20 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full flex items-center justify-center overflow-hidden flex-shrink-0">
                                        <img
                                            v-if="user.avatar || avatarPreview"
                                            :src="avatarPreview || user.avatar"
                                            :alt="user.name"
                                            class="w-full h-full object-cover"
                                        />
                                        <span v-else class="material-icons-outlined text-white text-3xl">person</span>
                                    </div>
                                    <button
                                        type="button"
                                        @click="triggerAvatarUpload"
                                        class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg font-medium transition-colors text-sm"
                                    >
                                        Выбрать фото
                                    </button>
                                </div>
                                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                    JPG, PNG или GIF. Максимум 5MB.
                                </p>
                            </div>

                            <!-- Name -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                    Имя
                                </label>
                                <input
                                    v-model="form.name"
                                    type="text"
                                    class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-700 border-none rounded-xl text-slate-900 dark:text-white focus:ring-2 focus:ring-green-500"
                                    required
                                />
                            </div>

                            <!-- Age -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                    Возраст
                                </label>
                                <input
                                    v-model.number="form.age"
                                    type="number"
                                    min="10"
                                    max="120"
                                    class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-700 border-none rounded-xl text-slate-900 dark:text-white focus:ring-2 focus:ring-green-500"
                                />
                            </div>

                            <!-- Height -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                    Рост (см)
                                </label>
                                <input
                                    v-model.number="form.height"
                                    type="number"
                                    min="100"
                                    max="250"
                                    class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-700 border-none rounded-xl text-slate-900 dark:text-white focus:ring-2 focus:ring-green-500"
                                />
                            </div>

                            <!-- Weight -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                    Вес (кг)
                                </label>
                                <input
                                    v-model.number="form.weight"
                                    type="number"
                                    min="30"
                                    max="300"
                                    step="0.1"
                                    class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-700 border-none rounded-xl text-slate-900 dark:text-white focus:ring-2 focus:ring-green-500"
                                />
                            </div>

                            <!-- Gender -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                    Пол
                                </label>
                                <select
                                    v-model="form.gender"
                                    class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-700 border-none rounded-xl text-slate-900 dark:text-white focus:ring-2 focus:ring-green-500"
                                >
                                    <option value="">Не указан</option>
                                    <option value="male">Мужской</option>
                                    <option value="female">Женский</option>
                                    <option value="other">Другой</option>
                                </select>
                            </div>

                            <!-- Goals -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                    Цель
                                </label>
                                <input
                                    v-model="form.goals"
                                    type="text"
                                    placeholder="Биохакинг, долголетие, здоровье..."
                                    class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-700 border-none rounded-xl text-slate-900 dark:text-white focus:ring-2 focus:ring-green-500"
                                />
                            </div>

                            <!-- Buttons -->
                            <div class="flex gap-3 pt-4">
                                <button
                                    type="button"
                                    @click="showEditModal = false"
                                    class="flex-1 py-3 bg-slate-200 dark:bg-slate-700 hover:bg-slate-300 dark:hover:bg-slate-600 text-slate-900 dark:text-white rounded-xl font-semibold transition-colors"
                                >
                                    Отмена
                                </button>
                                <button
                                    type="submit"
                                    :disabled="loading"
                                    class="flex-1 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold transition-colors disabled:opacity-50"
                                >
                                    {{ loading ? 'Сохранение...' : 'Сохранить' }}
                                </button>
                            </div>
                        </form>

                        <!-- Success Message -->
                        <div v-if="$page.props.flash?.message" class="px-6 pb-6">
                            <div class="p-3 bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-200 rounded-xl text-sm font-medium">
                                {{ $page.props.flash.message }}
                            </div>
                        </div>
                    </div>
                </div>
            </Teleport>

            <!-- Settings Modal -->
            <Teleport to="body">
                <div
                    v-if="showSettings"
                    @click.self="showSettings = false"
                    class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-black/50 backdrop-blur-sm p-4"
                >
                    <div
                        @click.stop
                        class="bg-white dark:bg-slate-800 rounded-3xl w-full max-w-md"
                    >
                        <div class="p-6 border-b border-slate-200 dark:border-slate-700">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                Настройки
                            </h3>
                        </div>
                        <div class="p-4 space-y-2">
                            <Link
                                href="/subscription"
                                class="flex items-center gap-3 p-4 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-xl transition-colors"
                            >
                                <span class="material-icons-outlined text-amber-600">workspace_premium</span>
                                <span class="flex-1 font-medium text-slate-900 dark:text-white">Подписка Pro</span>
                                <span class="material-icons-outlined text-slate-400">chevron_right</span>
                            </Link>
                            <Link
                                href="/privacy"
                                @click="showSettings = false"
                                class="flex items-center gap-3 p-4 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-xl transition-colors"
                            >
                                <span class="material-icons-outlined text-slate-600 dark:text-slate-400">privacy_tip</span>
                                <span class="flex-1 font-medium text-slate-900 dark:text-white">Конфиденциальность</span>
                                <span class="material-icons-outlined text-slate-400">chevron_right</span>
                            </Link>
                            <Link
                                href="/help"
                                @click="showSettings = false"
                                class="flex items-center gap-3 p-4 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-xl transition-colors"
                            >
                                <span class="material-icons-outlined text-slate-600 dark:text-slate-400">help</span>
                                <span class="flex-1 font-medium text-slate-900 dark:text-white">Помощь</span>
                                <span class="material-icons-outlined text-slate-400">chevron_right</span>
                            </Link>
                        </div>
                        <div class="p-4">
                            <button
                                @click="showSettings = false"
                                class="w-full py-3 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-900 dark:text-white rounded-xl font-semibold transition-colors"
                            >
                                Закрыть
                            </button>
                        </div>
                    </div>
                </div>
            </Teleport>

            <!-- Delete Protocol Confirmation Modal -->
            <Teleport to="body">
                <div
                    v-if="deleteProtocolModal.show"
                    @click.self="deleteProtocolModal.show = false"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
                >
                    <div class="bg-white dark:bg-slate-800 rounded-2xl max-w-md w-full p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center">
                                <span class="material-icons-outlined text-red-600 dark:text-red-400 text-2xl">warning</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                    Удалить протокол?
                                </h3>
                                <p class="text-sm text-slate-600 dark:text-slate-400">
                                    Это действие нельзя отменить
                                </p>
                            </div>
                        </div>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-6">
                            Вы уверены, что хотите удалить протокол <strong>{{ deleteProtocolModal.protocol?.title }}</strong>?
                        </p>
                        <div class="flex gap-3">
                            <button
                                @click="deleteProtocolModal.show = false"
                                class="flex-1 py-2 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-900 dark:text-white rounded-lg font-medium transition-colors"
                            >
                                Отмена
                            </button>
                            <button
                                @click="deleteProtocol"
                                class="flex-1 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors"
                            >
                                Удалить
                            </button>
                        </div>
                    </div>
                </div>
            </Teleport>
        </div>
    </AppLayout>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    user: Object,
    profile: Object,
    planStats: Object,
    subscriptions: Array,
    userProtocols: Array,
    canCreateProtocols: Boolean,
});

const loading = ref(false);
const showEditModal = ref(false);
const showSettings = ref(false);
const avatarInput = ref(null);
const avatarPreview = ref(null);
const avatarFile = ref(null);

const deleteProtocolModal = reactive({
    show: false,
    protocol: null,
});

const form = reactive({
    name: props.user.name,
    avatar: props.user.avatar,
    height: props.profile?.height || null,
    weight: props.profile?.weight || null,
    age: props.profile?.age || null,
    gender: props.profile?.gender || '',
    goals: props.profile?.goals || '',
});

// Week history data for intake chart
const weekHistory = ref([
    { label: 'ПН', completed: 60 },
    { label: 'ВТ', completed: 95 },
    { label: 'СР', completed: 75 },
    { label: 'ЧТ', completed: 90 },
    { label: 'ПТ', completed: 100 },
    { label: 'СБ', completed: 40 },
    { label: 'ВС', completed: 35 },
]);

const triggerAvatarUpload = () => {
    avatarInput.value?.click();
};

const handleAvatarChange = (event) => {
    const file = event.target.files[0];
    if (!file) return;

    // Проверка типа файла
    if (!file.type.startsWith('image/')) {
        alert('Пожалуйста, выберите изображение');
        return;
    }

    // Проверка размера файла (максимум 5MB)
    if (file.size > 5 * 1024 * 1024) {
        alert('Размер файла не должен превышать 5MB');
        return;
    }

    avatarFile.value = file;

    // Создаем preview
    const reader = new FileReader();
    reader.onload = (e) => {
        avatarPreview.value = e.target.result;
        // Автоматически загружаем аватар
        uploadAvatar();
    };
    reader.readAsDataURL(file);
};

const uploadAvatar = () => {
    if (!avatarFile.value) return;

    loading.value = true;

    const formData = new FormData();
    formData.append('avatar', avatarFile.value);

    router.post('/profile/avatar', formData, {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            avatarFile.value = null;
            avatarPreview.value = null;
        },
        onError: (errors) => {
            console.error('Ошибка загрузки аватара:', errors);
            alert('Ошибка при загрузке аватара. Попробуйте еще раз.');
            avatarPreview.value = null;
        },
        onFinish: () => {
            loading.value = false;
        },
    });
};

const updateProfile = () => {
    loading.value = true;
    
    router.put('/profile', form, {
        preserveScroll: true,
        onSuccess: () => {
            showEditModal.value = false;
        },
        onFinish: () => {
            loading.value = false;
        },
    });
};

const share = () => {
    if (navigator.share) {
        navigator.share({
            title: 'Мой профиль Joozlet',
            text: 'Присоединяйтесь ко мне в Joozlet!',
            url: window.location.href,
        });
    } else {
        alert('Функция "Поделиться" не поддерживается вашим браузером');
    }
};

const confirmDelete = (protocol) => {
    deleteProtocolModal.protocol = protocol;
    deleteProtocolModal.show = true;
};

const deleteProtocol = () => {
    router.delete(`/user-protocols/${deleteProtocolModal.protocol.id}`, {
        onSuccess: () => {
            deleteProtocolModal.show = false;
            deleteProtocolModal.protocol = null;
        },
    });
};
</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
