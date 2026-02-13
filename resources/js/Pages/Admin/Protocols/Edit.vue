<template>
    <AdminLayout>
        <div class="max-w-5xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link
                    :href="route('admin.protocols.index')"
                    class="w-10 h-10 flex items-center justify-center rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-600 dark:text-slate-400 transition-colors"
                >
                    <span class="material-icons-outlined">arrow_back</span>
                </Link>
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Редактировать протокол</h1>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                        {{ protocol.title }}
                    </p>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Основная информация -->
                <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 space-y-4">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Основная информация</h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Название протокола *
                        </label>
                        <input
                            v-model="form.title"
                            type="text"
                            required
                            placeholder="Например: Базовая поддержка"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                        />
                        <p v-if="errors.title" class="mt-1 text-sm text-red-600">{{ errors.title }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Подзаголовок
                        </label>
                        <input
                            v-model="form.subtitle"
                            type="text"
                            placeholder="Краткое описание"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Описание
                        </label>
                        <textarea
                            v-model="form.description"
                            rows="3"
                            placeholder="Полное описание протокола"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                        ></textarea>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Градиент (от)
                            </label>
                            <input
                                v-model="form.gradient_from"
                                type="text"
                                placeholder="blue-400"
                                class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Градиент (до)
                            </label>
                            <input
                                v-model="form.gradient_to"
                                type="text"
                                placeholder="purple-600"
                                class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Иконка
                            </label>
                            <input
                                v-model="form.icon"
                                type="text"
                                placeholder="science"
                                class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                            />
                        </div>
                    </div>
                </div>

                <!-- Товары в протоколе -->
                <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Товары в протоколе</h3>
                        <button
                            type="button"
                            @click="addProduct"
                            class="flex items-center gap-2 px-4 py-2 bg-green-50 hover:bg-green-100 dark:bg-green-900/20 dark:hover:bg-green-900/30 text-green-600 dark:text-green-400 rounded-lg transition-colors text-sm"
                        >
                            <span class="material-icons-outlined text-sm">add</span>
                            Добавить товар
                        </button>
                    </div>

                    <div v-if="form.products.length === 0" class="text-center py-8 text-slate-500 dark:text-slate-400">
                        Товары не добавлены. Нажмите "Добавить товар" чтобы начать.
                    </div>

                    <div v-else class="space-y-3">
                        <div
                            v-for="(item, index) in form.products"
                            :key="index"
                            class="border border-slate-200 dark:border-slate-700 rounded-lg p-4 space-y-3"
                        >
                            <div class="flex items-start gap-3">
                                <span class="text-slate-500 dark:text-slate-400 font-medium">{{ index + 1 }}.</span>
                                <div class="flex-1 space-y-3">
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                Товар *
                                            </label>
                                            <VueSelect
                                                v-model="item.product_id"
                                                :options="productOptions"
                                                :reduce="option => option.value"
                                                label="label"
                                                placeholder="Поиск товара..."
                                                :clearable="false"
                                                class="vue-select-custom"
                                            >
                                                <template #no-options>
                                                    Товары не найдены
                                                </template>
                                            </VueSelect>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                Дозировка
                                            </label>
                                            <input
                                                v-model="item.dosage"
                                                type="text"
                                                placeholder="1 капсула"
                                                class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                Время приема
                                            </label>
                                            <VueSelect
                                                v-model="item.time_of_day"
                                                :options="timeOfDayOptions"
                                                :reduce="option => option.value"
                                                label="label"
                                                placeholder="Выберите время"
                                                multiple
                                                :clearable="true"
                                                class="vue-select-custom"
                                            >
                                                <template #no-options>
                                                    Опции не найдены
                                                </template>
                                            </VueSelect>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                Примечания
                                            </label>
                                            <VueSelect
                                                v-model="item.notes"
                                                :options="notesOptions"
                                                :reduce="option => option.value"
                                                label="label"
                                                placeholder="Выберите примечания"
                                                multiple
                                                :clearable="true"
                                                :taggable="true"
                                                class="vue-select-custom"
                                            >
                                                <template #no-options>
                                                    Введите свой вариант...
                                                </template>
                                            </VueSelect>
                                        </div>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    @click="removeProduct(index)"
                                    class="text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300"
                                >
                                    <span class="material-icons-outlined">close</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end gap-3">
                    <Link
                        :href="route('admin.protocols.index')"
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
import { ref, computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import VueSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';

const props = defineProps({
    protocol: Object,
    products: Array,
    errors: Object,
});

const form = useForm({
    title: props.protocol.title,
    subtitle: props.protocol.subtitle,
    description: props.protocol.description,
    gradient_from: props.protocol.gradient_from,
    gradient_to: props.protocol.gradient_to,
    icon: props.protocol.icon,
    products: props.protocol.products || [],
});

const processing = ref(false);

// Подготовка опций для vue-select
const productOptions = computed(() => {
    return props.products.map(product => ({
        value: product.id,
        label: `${product.name}${product.form ? ` (${product.form})` : ''}`
    }));
});

// Опции для времени приема
const timeOfDayOptions = [
    { value: 'Утро', label: 'Утро' },
    { value: 'Обед', label: 'Обед' },
    { value: 'Вечер', label: 'Вечер' },
    { value: 'Перед сном', label: 'Перед сном' },
];

// Опции для примечаний
const notesOptions = [
    { value: 'С едой', label: 'С едой' },
    { value: 'Натощак', label: 'Натощак' },
    { value: 'До еды', label: 'До еды' },
    { value: 'После еды', label: 'После еды' },
    { value: 'Во время еды', label: 'Во время еды' },
    { value: 'Запивать водой', label: 'Запивать водой' },
    { value: 'Не разжевывать', label: 'Не разжевывать' },
];

const addProduct = () => {
    form.products.push({
        product_id: '',
        order: form.products.length,
        dosage: '',
        time_of_day: [],
        notes: [],
    });
};

const removeProduct = (index) => {
    form.products.splice(index, 1);
    // Обновляем порядок
    form.products.forEach((item, idx) => {
        item.order = idx;
    });
};

const submit = () => {
    processing.value = true;
    form.put(route('admin.protocols.update', props.protocol.id), {
        onFinish: () => {
            processing.value = false;
        },
    });
};
</script>
