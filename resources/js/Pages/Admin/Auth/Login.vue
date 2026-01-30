<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-slate-900 flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            <!-- Logo & Title -->
            <div class="text-center mb-8">
                <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-2xl">
                    <span class="material-icons-outlined text-white text-4xl">admin_panel_settings</span>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">
                    Админ-панель
                </h1>
                <p class="text-slate-300">
                    Joozlet Marketplace
                </p>
            </div>

            <!-- Login Card -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl p-8">
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-6">
                    Вход в систему
                </h2>

                <!-- Errors -->
                <div v-if="errors.email" class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                    <p class="text-sm text-red-600 dark:text-red-400">
                        {{ errors.email }}
                    </p>
                </div>

                <form @submit.prevent="submit">
                    <!-- Email -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Email
                        </label>
                        <input
                            v-model="form.email"
                            type="email"
                            autocomplete="username"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                            placeholder="admin@example.com"
                            required
                            autofocus
                        />
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Пароль
                        </label>
                        <div class="relative">
                            <input
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                autocomplete="current-password"
                                class="w-full px-4 py-3 pr-12 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                placeholder="••••••••"
                                required
                            />
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300"
                            >
                                <span class="material-icons-outlined text-xl">
                                    {{ showPassword ? 'visibility_off' : 'visibility' }}
                                </span>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="mb-6">
                        <label class="flex items-center cursor-pointer">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="w-4 h-4 text-blue-600 bg-slate-100 dark:bg-slate-700 border-slate-300 dark:border-slate-600 rounded focus:ring-blue-500 focus:ring-2"
                            />
                            <span class="ml-2 text-sm text-slate-700 dark:text-slate-300">
                                Запомнить меня
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        :disabled="loading"
                        class="w-full py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white rounded-lg font-semibold transition-all disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-blue-500/30"
                    >
                        <span v-if="loading" class="flex items-center justify-center gap-2">
                            <span class="material-icons-outlined animate-spin text-sm">refresh</span>
                            Вход...
                        </span>
                        <span v-else class="flex items-center justify-center gap-2">
                            <span class="material-icons-outlined text-sm">login</span>
                            Войти
                        </span>
                    </button>
                </form>

                <!-- Back to Site -->
                <div class="mt-6 text-center">
                    <a
                        href="/"
                        class="text-sm text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors inline-flex items-center gap-1"
                    >
                        <span class="material-icons-outlined text-sm">arrow_back</span>
                        Вернуться на сайт
                    </a>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-6 text-center text-slate-400 text-sm">
                <p>© 2026 Joozlet. Все права защищены.</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { router, usePage } from '@inertiajs/vue3';

const { errors } = usePage().props;

const loading = ref(false);
const showPassword = ref(false);

const form = reactive({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    loading.value = true;

    router.post('/admin/login', form, {
        onFinish: () => {
            loading.value = false;
        },
    });
};
</script>
