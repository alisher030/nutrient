<template>
    <AdminLayout>
        <div class="max-w-3xl mx-auto space-y-6">
            <!-- Page Header -->
            <div>
                <Link
                    :href="route('admin.users.index')"
                    class="inline-flex items-center gap-1 text-sm text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white mb-4"
                >
                    <span class="material-icons-outlined text-sm">arrow_back</span>
                    Назад к пользователям
                </Link>
                <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">
                    Редактировать пользователя
                </h1>
                <p class="text-slate-600 dark:text-slate-400">
                    Обновите информацию пользователя
                </p>
            </div>

            <!-- Success Message -->
            <div
                v-if="$page.props.flash?.message"
                class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4 flex items-center gap-3"
            >
                <span class="material-icons-outlined text-green-600 dark:text-green-400">check_circle</span>
                <p class="text-sm text-green-800 dark:text-green-200">
                    {{ $page.props.flash.message }}
                </p>
            </div>

            <!-- Form -->
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Имя *
                        </label>
                        <input
                            v-model="form.name"
                            type="text"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            required
                        />
                        <p v-if="errors.name" class="mt-1 text-sm text-red-600 dark:text-red-400">
                            {{ errors.name }}
                        </p>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Email *
                        </label>
                        <input
                            v-model="form.email"
                            type="email"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            required
                        />
                        <p v-if="errors.email" class="mt-1 text-sm text-red-600 dark:text-red-400">
                            {{ errors.email }}
                        </p>
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Телефон
                        </label>
                        <input
                            v-model="form.phone"
                            type="tel"
                            placeholder="+7 777 123 4567"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        />
                        <p v-if="errors.phone" class="mt-1 text-sm text-red-600 dark:text-red-400">
                            {{ errors.phone }}
                        </p>
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Новый пароль
                        </label>
                        <input
                            v-model="form.password"
                            type="password"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        />
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Оставьте пустым, если не хотите менять пароль
                        </p>
                        <p v-if="errors.password" class="mt-1 text-sm text-red-600 dark:text-red-400">
                            {{ errors.password }}
                        </p>
                    </div>

                    <!-- Role -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Роль *
                        </label>
                        <select
                            v-model="form.role"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            required
                        >
                            <option v-for="role in roles" :key="role.value" :value="role.value">
                                {{ role.label }}
                            </option>
                        </select>
                        <p v-if="errors.role" class="mt-1 text-sm text-red-600 dark:text-red-400">
                            {{ errors.role }}
                        </p>
                    </div>

                    <!-- Is Pro -->
                    <div>
                        <label class="flex items-center cursor-pointer">
                            <input
                                v-model="form.is_pro"
                                type="checkbox"
                                class="w-4 h-4 text-blue-600 bg-slate-100 dark:bg-slate-700 border-slate-300 dark:border-slate-600 rounded focus:ring-blue-500 focus:ring-2"
                            />
                            <span class="ml-3 text-sm font-medium text-slate-700 dark:text-slate-300">
                                PRO аккаунт
                            </span>
                        </label>
                    </div>

                    <!-- Pro Expires At -->
                    <div v-if="form.is_pro">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Дата окончания PRO
                        </label>
                        <input
                            v-model="form.pro_expires_at"
                            type="date"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        />
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Оставьте пустым для бессрочной подписки
                        </p>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex gap-3 pt-4">
                        <Link
                            :href="route('admin.users.index')"
                            class="flex-1 py-3 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-900 dark:text-white rounded-lg font-medium transition-colors text-center"
                        >
                            Отмена
                        </Link>
                        <button
                            type="submit"
                            :disabled="loading"
                            class="flex-1 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ loading ? 'Сохранение...' : 'Сохранить изменения' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    user: Object,
    roles: Array,
});

const { errors } = usePage().props;
const loading = ref(false);

const form = reactive({
    name: props.user.name,
    email: props.user.email,
    phone: props.user.phone,
    password: '',
    role: props.user.role,
    is_pro: props.user.is_pro,
    pro_expires_at: props.user.pro_expires_at || '',
});

const submit = () => {
    loading.value = true;

    router.put(route('admin.users.update', props.user.id), form, {
        preserveScroll: true,
        onFinish: () => {
            loading.value = false;
        },
    });
};
</script>
