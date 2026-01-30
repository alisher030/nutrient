<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto bg-white dark:bg-slate-900 min-h-screen p-4">
            <!-- Header -->
            <div class="mb-6">
                <Link
                    href="/profile"
                    class="inline-flex items-center gap-1 text-sm text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white mb-4"
                >
                    <span class="material-icons-outlined text-sm">arrow_back</span>
                    Назад к профилю
                </Link>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">
                    Редактировать протокол
                </h1>
                <p class="text-slate-600 dark:text-slate-400">
                    Обновите информацию о вашем протоколе
                </p>
            </div>

            <!-- Success Message -->
            <div
                v-if="$page.props.flash?.message"
                class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl p-4 flex items-center gap-3"
            >
                <span class="material-icons-outlined text-green-600 dark:text-green-400">check_circle</span>
                <p class="text-sm text-green-800 dark:text-green-200">
                    {{ $page.props.flash.message }}
                </p>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Basic Info Card -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200 dark:border-slate-700">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">
                        Основная информация
                    </h2>

                    <!-- Title -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Название протокола *
                        </label>
                        <input
                            v-model="form.title"
                            type="text"
                            placeholder="Например: Базовый стек"
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-xl text-slate-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            required
                        />
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Описание
                        </label>
                        <textarea
                            v-model="form.description"
                            rows="3"
                            placeholder="Краткое описание вашего протокола..."
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-xl text-slate-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-transparent"
                        ></textarea>
                    </div>

                    <!-- Icon -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Иконка
                        </label>
                        <div class="grid grid-cols-6 gap-3">
                            <button
                                v-for="icon in iconOptions"
                                :key="icon"
                                type="button"
                                @click="form.icon = icon"
                                :class="[
                                    'p-3 rounded-xl border-2 transition-all',
                                    form.icon === icon
                                        ? 'border-green-500 bg-green-50 dark:bg-green-900/20'
                                        : 'border-slate-200 dark:border-slate-700 hover:border-slate-300'
                                ]"
                            >
                                <span :class="[
                                    'material-icons-outlined text-2xl',
                                    form.icon === icon ? 'text-green-600 dark:text-green-400' : 'text-slate-400'
                                ]">{{ icon }}</span>
                            </button>
                        </div>
                    </div>

                    <!-- Gradient Colors -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Цвет градиента (начало)
                            </label>
                            <input
                                v-model="form.gradient_from"
                                type="color"
                                class="w-full h-12 rounded-xl cursor-pointer"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Цвет градиента (конец)
                            </label>
                            <input
                                v-model="form.gradient_to"
                                type="color"
                                class="w-full h-12 rounded-xl cursor-pointer"
                            />
                        </div>
                    </div>

                    <!-- Preview -->
                    <div class="mt-4">
                        <p class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Предпросмотр
                        </p>
                        <div
                            :style="{
                                background: `linear-gradient(135deg, ${form.gradient_from}, ${form.gradient_to})`
                            }"
                            class="p-4 rounded-xl flex items-center gap-3 text-white"
                        >
                            <span class="material-icons-outlined text-3xl">{{ form.icon }}</span>
                            <div>
                                <p class="font-bold">{{ form.title || 'Название протокола' }}</p>
                                <p class="text-sm opacity-90">{{ form.description || 'Описание' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Card -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200 dark:border-slate-700">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">
                        Добавки в протоколе *
                    </h2>

                    <!-- Search -->
                    <div class="mb-4">
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Поиск добавок..."
                            class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-xl text-slate-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-transparent"
                        />
                    </div>

                    <!-- Selected Products -->
                    <div v-if="selectedProducts.length > 0" class="mb-4">
                        <p class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Выбрано: {{ selectedProducts.length }}
                        </p>
                        <div class="space-y-2">
                            <div
                                v-for="(product, index) in selectedProducts"
                                :key="product.id"
                                class="flex items-center gap-3 p-3 bg-green-50 dark:bg-green-900/20 rounded-xl"
                            >
                                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">
                                    {{ index + 1 }}
                                </span>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-slate-900 dark:text-white">
                                        {{ product.name }}
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        {{ product.category }}
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    @click="removeProduct(product.id)"
                                    class="text-red-600 dark:text-red-400 hover:text-red-700"
                                >
                                    <span class="material-icons-outlined text-lg">close</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Available Products -->
                    <div class="max-h-96 overflow-y-auto space-y-2">
                        <button
                            v-for="product in filteredProducts"
                            :key="product.id"
                            type="button"
                            @click="toggleProduct(product)"
                            :class="[
                                'w-full flex items-center gap-3 p-3 rounded-xl border transition-all text-left',
                                isSelected(product.id)
                                    ? 'border-green-500 bg-green-50 dark:bg-green-900/20'
                                    : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600'
                            ]"
                        >
                            <span :class="[
                                'material-icons-outlined',
                                isSelected(product.id) ? 'text-green-600 dark:text-green-400' : 'text-slate-400'
                            ]">
                                {{ isSelected(product.id) ? 'check_circle' : 'radio_button_unchecked' }}
                            </span>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-slate-900 dark:text-white">
                                    {{ product.name }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ product.category }}
                                </p>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex gap-3">
                    <Link
                        href="/profile"
                        class="flex-1 py-3 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-900 dark:text-white rounded-xl font-semibold transition-colors text-center"
                    >
                        Отмена
                    </Link>
                    <button
                        type="submit"
                        :disabled="loading || selectedProducts.length === 0"
                        class="flex-1 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        {{ loading ? 'Сохранение...' : 'Сохранить изменения' }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, computed, reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    protocol: Object,
    products: Array,
    selectedProducts: Array,
});

const loading = ref(false);
const searchQuery = ref('');
const selectedProducts = ref(props.selectedProducts || []);

const form = reactive({
    title: props.protocol.title,
    description: props.protocol.description,
    gradient_from: props.protocol.gradient_from,
    gradient_to: props.protocol.gradient_to,
    icon: props.protocol.icon,
    product_ids: [],
});

const iconOptions = [
    'layers', 'bolt', 'favorite', 'fitness_center', 'psychology', 'healing',
    'spa', 'eco', 'science', 'shield', 'self_improvement', 'local_fire_department'
];

const filteredProducts = computed(() => {
    if (!searchQuery.value) {
        return props.products.filter(p => !isSelected(p.id));
    }
    return props.products.filter(p => 
        !isSelected(p.id) && 
        p.name.toLowerCase().includes(searchQuery.value.toLowerCase())
    );
});

const isSelected = (productId) => {
    return selectedProducts.value.some(p => p.id === productId);
};

const toggleProduct = (product) => {
    if (isSelected(product.id)) {
        removeProduct(product.id);
    } else {
        selectedProducts.value.push(product);
    }
};

const removeProduct = (productId) => {
    selectedProducts.value = selectedProducts.value.filter(p => p.id !== productId);
};

const submit = () => {
    form.product_ids = selectedProducts.value.map(p => p.id);
    
    loading.value = true;

    router.put(`/user-protocols/${props.protocol.id}`, form, {
        preserveScroll: true,
        onFinish: () => {
            loading.value = false;
        },
    });
};
</script>
