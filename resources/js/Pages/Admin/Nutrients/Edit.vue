<template>
    <AdminLayout>
        <!-- Header -->
        <div class="mb-6">
            <Link
                :href="route('admin.nutrients.index')"
                class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors mb-4"
            >
                <span class="material-icons-outlined text-sm">arrow_back</span>
                <span>Назад к списку</span>
            </Link>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Редактировать нутриент</h1>
            <p class="text-slate-600 dark:text-slate-400 mt-1">{{ nutrient.name }}</p>
        </div>

        <!-- Form -->
        <form @submit.prevent="submit" class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
            <div class="space-y-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Название <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.name"
                        type="text"
                        required
                        placeholder="Например: Витамин D3"
                        class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <p v-if="form.errors.name" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        {{ form.errors.name }}
                    </p>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Краткое описание <span class="text-red-500">*</span>
                    </label>
                    <input
                        v-model="form.description"
                        type="text"
                        required
                        maxlength="500"
                        placeholder="Краткое описание для карточки"
                        class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        {{ form.description.length }}/500 символов
                    </p>
                    <p v-if="form.errors.description" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        {{ form.errors.description }}
                    </p>
                </div>

                <!-- Icon & Color -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Icon -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Иконка (Material Icons) <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-3">
                            <div
                                class="w-12 h-12 rounded-lg flex items-center justify-center text-white"
                                :style="{ backgroundColor: form.color }"
                            >
                                <span class="material-icons-outlined">{{ form.icon || 'question_mark' }}</span>
                            </div>
                            <input
                                v-model="form.icon"
                                type="text"
                                required
                                placeholder="visibility, water_drop, wb_sunny"
                                class="flex-1 px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                        </div>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            <a href="https://fonts.google.com/icons" target="_blank" class="text-blue-600 hover:underline">
                                Выбрать иконку
                            </a>
                        </p>
                        <p v-if="form.errors.icon" class="mt-1 text-sm text-red-600 dark:text-red-400">
                            {{ form.errors.icon }}
                        </p>
                    </div>

                    <!-- Color -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Цвет <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-3">
                            <input
                                v-model="form.color"
                                type="color"
                                required
                                class="w-12 h-12 rounded-lg border border-slate-300 dark:border-slate-600 cursor-pointer"
                            >
                            <input
                                v-model="form.color"
                                type="text"
                                required
                                pattern="^#[0-9A-Fa-f]{6}$"
                                placeholder="#f59e0b"
                                class="flex-1 px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                        </div>
                        <p v-if="form.errors.color" class="mt-1 text-sm text-red-600 dark:text-red-400">
                            {{ form.errors.color }}
                        </p>
                    </div>
                </div>

                <!-- Benefits -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Полезные свойства <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        v-model="form.benefits"
                        required
                        rows="4"
                        placeholder="Описание полезных свойств нутриента"
                        class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                    />
                    <p v-if="form.errors.benefits" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        {{ form.errors.benefits }}
                    </p>
                </div>

                <!-- Usage -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Применение <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        v-model="form.usage"
                        required
                        rows="3"
                        placeholder="Рекомендации по применению, дозировке и приему"
                        class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                    />
                    <p v-if="form.errors.usage" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        {{ form.errors.usage }}
                    </p>
                </div>

                <!-- Sources -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Источники <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        v-model="form.sources"
                        required
                        rows="3"
                        placeholder="Натуральные источники и добавки"
                        class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                    />
                    <p v-if="form.errors.sources" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        {{ form.errors.sources }}
                    </p>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 mt-6 pt-6 border-t border-slate-200 dark:border-slate-700">
                <Link
                    :href="route('admin.nutrients.index')"
                    class="px-6 py-2 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
                >
                    Отмена
                </Link>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="flex items-center gap-2 px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors disabled:opacity-50"
                >
                    <span class="material-icons-outlined text-sm">{{ form.processing ? 'refresh' : 'save' }}</span>
                    <span>{{ form.processing ? 'Сохранение...' : 'Сохранить' }}</span>
                </button>
            </div>
        </form>
    </AdminLayout>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    nutrient: Object,
});

const form = useForm({
    name: props.nutrient.name,
    description: props.nutrient.description,
    benefits: props.nutrient.benefits,
    usage: props.nutrient.usage,
    sources: props.nutrient.sources,
    icon: props.nutrient.icon,
    color: props.nutrient.color,
});

const submit = () => {
    form.put(route('admin.nutrients.update', props.nutrient.id));
};
</script>
