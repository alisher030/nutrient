<template>
    <AdminLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Протоколы</h1>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                        Управление протоколами приема добавок
                    </p>
                </div>
                <Link
                    :href="route('admin.protocols.create')"
                    class="flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors"
                >
                    <span class="material-icons-outlined text-sm">add</span>
                    Добавить протокол
                </Link>
            </div>

            <!-- Search -->
            <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border border-slate-200 dark:border-slate-700">
                <form @submit.prevent="applySearch" class="flex gap-4">
                    <div class="flex-1">
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Поиск по названию..."
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                        />
                    </div>
                    <button
                        type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors"
                    >
                        Поиск
                    </button>
                    <button
                        v-if="search"
                        type="button"
                        @click="clearSearch"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 rounded-lg transition-colors"
                    >
                        Сбросить
                    </button>
                </form>
            </div>

            <!-- Protocols Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div
                    v-for="protocol in protocols.data"
                    :key="protocol.id"
                    class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden hover:shadow-lg transition-shadow"
                >
                    <!-- Protocol Header -->
                    <div :class="`bg-gradient-to-br from-${protocol.gradient_from} to-${protocol.gradient_to} p-6 text-slate-900`">
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 bg-slate-900/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="material-icons-outlined text-2xl">{{ protocol.icon }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-lg font-bold truncate">{{ protocol.title }}</h3>
                                <p v-if="protocol.subtitle" class="text-sm opacity-70 truncate">{{ protocol.subtitle }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Protocol Info -->
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                                <span class="material-icons-outlined text-lg">inventory_2</span>
                                <span>{{ protocol.products_count }} товаров</span>
                            </div>
                            <div class="text-xs text-slate-500 dark:text-slate-500">
                                {{ protocol.created_at }}
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2">
                            <Link
                                :href="route('admin.protocols.edit', protocol.id)"
                                class="flex-1 flex items-center justify-center gap-2 px-4 py-2 bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/20 dark:hover:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-lg transition-colors text-sm font-medium"
                            >
                                <span class="material-icons-outlined text-sm">edit</span>
                                Изменить
                            </Link>
                            <button
                                @click="deleteProtocol(protocol.id)"
                                class="flex items-center justify-center px-4 py-2 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:hover:bg-red-900/30 text-red-600 dark:text-red-400 rounded-lg transition-colors"
                            >
                                <span class="material-icons-outlined text-sm">delete</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="protocols.links.length > 3" class="flex justify-center">
                <div class="flex flex-wrap gap-2">
                    <Link
                        v-for="link in protocols.links"
                        :key="link.label"
                        :href="link.url"
                        :class="[
                            'px-3 py-1 rounded-lg text-sm transition-colors',
                            link.active
                                ? 'bg-blue-600 text-white'
                                : 'bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300'
                        ]"
                        v-html="link.label"
                    />
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    protocols: Object,
    filters: Object,
});

const search = ref(props.filters.search || '');

const applySearch = () => {
    router.get(route('admin.protocols.index'), { search: search.value }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const clearSearch = () => {
    search.value = '';
    router.get(route('admin.protocols.index'));
};

const deleteProtocol = (id) => {
    if (confirm('Вы уверены, что хотите удалить этот протокол?')) {
        router.delete(route('admin.protocols.destroy', id));
    }
};
</script>
