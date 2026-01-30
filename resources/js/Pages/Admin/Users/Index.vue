<template>
    <AdminLayout>
        <div class="space-y-6">
            <!-- Page Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">
                        Управление пользователями
                    </h1>
                    <p class="text-slate-600 dark:text-slate-400">
                        Всего пользователей: {{ users.total }}
                    </p>
                </div>
                <Link
                    :href="route('admin.users.create')"
                    class="flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors shadow-lg shadow-blue-500/30"
                >
                    <span class="material-icons-outlined text-sm">add</span>
                    Добавить пользователя
                </Link>
            </div>

            <!-- Filters -->
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Search -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Поиск
                        </label>
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Имя, email или телефон..."
                            class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            @input="debounceSearch"
                        />
                    </div>

                    <!-- Role Filter -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Роль
                        </label>
                        <select
                            v-model="roleFilter"
                            class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            @change="applyFilters"
                        >
                            <option value="">Все роли</option>
                            <option v-for="role in roles" :key="role.value" :value="role.value">
                                {{ role.label }}
                            </option>
                        </select>
                    </div>

                    <!-- Pro Filter -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Статус PRO
                        </label>
                        <select
                            v-model="proFilter"
                            class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            @change="applyFilters"
                        >
                            <option value="">Все</option>
                            <option value="1">PRO</option>
                            <option value="0">Обычные</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50 dark:bg-slate-700/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Пользователь
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Контакты
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Роль
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Профиль
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Дата регистрации
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                    Действия
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            <tr
                                v-for="user in users.data"
                                :key="user.id"
                                class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors"
                            >
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full flex items-center justify-center flex-shrink-0">
                                            <span class="material-icons-outlined text-white text-lg">person</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-slate-900 dark:text-white">
                                                {{ user.name }}
                                            </p>
                                            <div v-if="user.is_pro" class="flex items-center gap-1 mt-1">
                                                <span class="material-icons-outlined text-xs text-amber-600 dark:text-amber-400">workspace_premium</span>
                                                <span class="text-xs text-amber-600 dark:text-amber-400">PRO</span>
                                                <span v-if="user.pro_expires_at" class="text-xs text-slate-500 dark:text-slate-400">
                                                    до {{ user.pro_expires_at }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <p class="text-sm text-slate-900 dark:text-white">{{ user.email }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ user.phone }}</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="[
                                        'inline-flex px-2 py-1 text-xs font-medium rounded-full',
                                        getRoleBadgeClass(user.role)
                                    ]">
                                        {{ user.role_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div v-if="user.profile" class="text-xs text-slate-600 dark:text-slate-400">
                                        <p v-if="user.profile.age">{{ user.profile.age }} лет</p>
                                        <p v-if="user.profile.height && user.profile.weight">
                                            {{ user.profile.height }}см, {{ user.profile.weight }}кг
                                        </p>
                                    </div>
                                    <span v-else class="text-xs text-slate-400 dark:text-slate-500">
                                        Не заполнен
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                                    {{ user.created_at }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end gap-2">
                                        <Link
                                            :href="route('admin.users.edit', user.id)"
                                            class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300"
                                        >
                                            <span class="material-icons-outlined text-lg">edit</span>
                                        </Link>
                                        <button
                                            @click="confirmDelete(user)"
                                            class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300"
                                        >
                                            <span class="material-icons-outlined text-lg">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="users.links.length > 3" class="px-6 py-4 border-t border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            Показано {{ users.from }} - {{ users.to }} из {{ users.total }}
                        </p>
                        <div class="flex gap-2">
                            <Link
                                v-for="(link, index) in users.links"
                                :key="index"
                                :href="link.url"
                                :class="[
                                    'px-3 py-1 rounded-lg text-sm font-medium transition-colors',
                                    link.active
                                        ? 'bg-blue-600 text-white'
                                        : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700',
                                    !link.url && 'opacity-50 cursor-not-allowed'
                                ]"
                                v-html="link.label"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <Teleport to="body">
            <div
                v-if="deleteModal.show"
                @click.self="deleteModal.show = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
            >
                <div class="bg-white dark:bg-slate-800 rounded-2xl max-w-md w-full p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center">
                            <span class="material-icons-outlined text-red-600 dark:text-red-400 text-2xl">warning</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                Удалить пользователя?
                            </h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">
                                Это действие нельзя отменить
                            </p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-6">
                        Вы уверены, что хотите удалить пользователя <strong>{{ deleteModal.user?.name }}</strong>?
                    </p>
                    <div class="flex gap-3">
                        <button
                            @click="deleteModal.show = false"
                            class="flex-1 py-2 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-900 dark:text-white rounded-lg font-medium transition-colors"
                        >
                            Отмена
                        </button>
                        <button
                            @click="deleteUser"
                            class="flex-1 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors"
                        >
                            Удалить
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
    </AdminLayout>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    users: Object,
    roles: Array,
    filters: Object,
});

const search = ref(props.filters.search || '');
const roleFilter = ref(props.filters.role || '');
const proFilter = ref(props.filters.is_pro || '');

const deleteModal = reactive({
    show: false,
    user: null,
});

let searchTimeout = null;

const debounceSearch = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        applyFilters();
    }, 500);
};

const applyFilters = () => {
    router.get(route('admin.users.index'), {
        search: search.value,
        role: roleFilter.value,
        is_pro: proFilter.value,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const getRoleBadgeClass = (role) => {
    const classes = {
        admin: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
        manager: 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400',
        nutritionist: 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
        client: 'bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-400',
    };
    return classes[role] || classes.client;
};

const confirmDelete = (user) => {
    deleteModal.user = user;
    deleteModal.show = true;
};

const deleteUser = () => {
    router.delete(route('admin.users.destroy', deleteModal.user.id), {
        onSuccess: () => {
            deleteModal.show = false;
            deleteModal.user = null;
        },
    });
};
</script>
