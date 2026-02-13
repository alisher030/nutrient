<template>
    <AdminLayout>
        <div class="max-w-2xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link
                    :href="route('admin.categories.index')"
                    class="w-10 h-10 flex items-center justify-center rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-600 dark:text-slate-400 transition-colors"
                >
                    <span class="material-icons-outlined">arrow_back</span>
                </Link>
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Редактировать категорию</h1>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                        {{ category.name }}
                    </p>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 space-y-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Название категории *
                    </label>
                    <input
                        v-model="form.name"
                        type="text"
                        required
                        placeholder="Например: Витамины, Минералы, Аминокислоты"
                        class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                    />
                    <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        Текущий slug: {{ category.slug }}
                    </p>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end gap-3 pt-6 border-t border-slate-200 dark:border-slate-700">
                    <Link
                        :href="route('admin.categories.index')"
                        class="px-6 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 rounded-lg transition-colors"
                    >
                        Отмена
                    </Link>
                    <button
                        type="submit"
                        :disabled="processing"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors disabled:opacity-50"
                    >
                        {{ processing ? 'Сохранение...' : 'Сохранить изменения' }}
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    category: Object,
    errors: Object,
});

const form = useForm({
    name: props.category.name,
});

const processing = ref(false);

const submit = () => {
    processing.value = true;
    form.put(route('admin.categories.update', props.category.id), {
        onFinish: () => {
            processing.value = false;
        },
    });
};
</script>
