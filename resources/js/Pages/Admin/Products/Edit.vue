<template>
    <AdminLayout>
        <div class="max-w-4xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link
                    :href="route('admin.products.index')"
                    class="w-10 h-10 flex items-center justify-center rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-600 dark:text-slate-400 transition-colors"
                >
                    <span class="material-icons-outlined">arrow_back</span>
                </Link>
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Редактировать товар</h1>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                        {{ product.name }}
                    </p>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 space-y-6">
                <!-- Основная информация -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Основная информация</h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Название *
                        </label>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                        />
                        <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Форма выпуска
                        </label>
                        <input
                            v-model="form.form"
                            type="text"
                            placeholder="Например: таблетки, капсулы, порошок"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Категории
                        </label>
                        <div class="space-y-2 max-h-40 overflow-y-auto border border-slate-300 dark:border-slate-600 rounded-lg p-3">
                            <label v-for="cat in categories" :key="cat.id" class="flex items-center gap-2">
                                <input
                                    type="checkbox"
                                    :value="cat.id"
                                    v-model="form.category_ids"
                                    class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                />
                                <span class="text-sm text-slate-700 dark:text-slate-300">{{ cat.name }}</span>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Цена (₸)
                            </label>
                            <input
                                v-model.number="form.price"
                                type="number"
                                step="0.01"
                                min="0"
                                class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Рейтинг
                            </label>
                            <input
                                v-model.number="form.rating"
                                type="number"
                                step="0.1"
                                min="0"
                                max="5"
                                class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Исследований
                            </label>
                            <input
                                v-model.number="form.research_count"
                                type="number"
                                min="0"
                                class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                            />
                        </div>
                    </div>

                    <!-- Intake Information -->
                    <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-4">Информация о приеме</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                    Дозировка
                                </label>
                                <input
                                    v-model="form.dosage"
                                    type="text"
                                    placeholder="Например: 1-2 капсулы"
                                    class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                                />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                    Время приема
                                </label>
                                <input
                                    v-model="form.time_of_day"
                                    type="text"
                                    placeholder="Например: Утро, День, Вечер"
                                    class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                                />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                    Примечания
                                </label>
                                <input
                                    v-model="form.intake_notes"
                                    type="text"
                                    placeholder="Например: Натощак, До еды, После еды"
                                    class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                                />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                    Количество капсул в упаковке
                                </label>
                                <input
                                    v-model.number="form.capsules_count"
                                    type="number"
                                    min="1"
                                    max="9999"
                                    placeholder="Например: 60"
                                    class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                                />
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Изображение товара
                        </label>
                        <div class="space-y-3">
                            <!-- Preview -->
                            <div v-if="imagePreview || form.image_url" class="relative w-48 h-48 border border-slate-300 dark:border-slate-600 rounded-lg overflow-hidden">
                                <img
                                    :src="imagePreview || form.image_url"
                                    alt="Preview"
                                    class="w-full h-full object-cover"
                                />
                                <button
                                    v-if="imagePreview"
                                    type="button"
                                    @click="clearImage"
                                    class="absolute top-2 right-2 p-1 bg-red-600 hover:bg-red-700 text-white rounded-full transition-colors"
                                >
                                    <span class="material-icons-outlined text-sm">close</span>
                                </button>
                            </div>
                            
                            <!-- File input -->
                            <div>
                                <input
                                    type="file"
                                    ref="fileInput"
                                    @change="handleFileChange"
                                    accept="image/*"
                                    class="hidden"
                                />
                                <button
                                    type="button"
                                    @click="$refs.fileInput.click()"
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors flex items-center gap-2"
                                >
                                    <span class="material-icons-outlined text-sm">upload</span>
                                    {{ form.image_url ? 'Изменить изображение' : 'Загрузить изображение' }}
                                </button>
                            </div>
                            
                            <!-- URL input as alternative -->
                            <div class="pt-2 border-t border-slate-200 dark:border-slate-600">
                                <label class="block text-xs text-slate-500 dark:text-slate-400 mb-1">
                                    Или укажите URL изображения
                                </label>
                                <input
                                    v-model="form.image_url"
                                    type="url"
                                    placeholder="https://example.com/image.jpg"
                                    class="w-full px-4 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Детальная информация -->
                <div class="space-y-4 pt-6 border-t border-slate-200 dark:border-slate-700">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Детальная информация</h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Описание
                        </label>
                        <textarea
                            v-model="form.description"
                            rows="3"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                        ></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Почему важно
                        </label>
                        <textarea
                            v-model="form.why_important"
                            rows="3"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                        ></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Ключевые функции
                        </label>
                        <textarea
                            v-model="form.key_functions"
                            rows="3"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                        ></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Источники (научные ссылки)
                        </label>
                        <div class="space-y-3">
                            <div
                                v-for="(source, index) in form.product_sources"
                                :key="index"
                                class="p-4 border border-slate-300 dark:border-slate-600 rounded-lg bg-slate-50 dark:bg-slate-700/50 space-y-2"
                            >
                                <div class="flex items-start gap-2">
                                    <div class="flex-1 space-y-2">
                                        <input
                                            v-model="source.title"
                                            type="text"
                                            placeholder="Название источника"
                                            class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                                        />
                                        <input
                                            v-model="source.url"
                                            type="url"
                                            placeholder="https://example.com"
                                            class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                                        />
                                        <textarea
                                            v-model="source.description"
                                            rows="2"
                                            placeholder="Описание (опционально)"
                                            class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                                        ></textarea>
                                    </div>
                                    <button
                                        type="button"
                                        @click="removeSource(index)"
                                        class="px-3 py-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors"
                                    >
                                        <span class="material-icons-outlined text-sm">delete</span>
                                    </button>
                                </div>
                            </div>
                            <button
                                type="button"
                                @click="addSource"
                                class="w-full px-4 py-2 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-500 transition-colors flex items-center justify-center gap-2"
                            >
                                <span class="material-icons-outlined text-sm">add</span>
                                Добавить источник
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Пищевые источники
                        </label>
                        <textarea
                            v-model="form.food_sources"
                            rows="2"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                        ></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Риски безопасности
                        </label>
                        <textarea
                            v-model="form.safety_risks"
                            rows="2"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                        ></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Синергии с другими продуктами
                        </label>
                        <div class="space-y-3">
                            <div
                                v-for="(synergy, index) in form.product_synergies"
                                :key="index"
                                class="p-4 border border-slate-300 dark:border-slate-600 rounded-lg bg-slate-50 dark:bg-slate-700/50 space-y-2"
                            >
                                <div class="flex items-start gap-2">
                                    <div class="flex-1 space-y-2">
                                        <VueSelect
                                            v-model="synergy.synergy_product_id"
                                            :options="productOptions"
                                            :reduce="option => option.value"
                                            label="label"
                                            placeholder="Поиск продукта..."
                                            :clearable="false"
                                            class="vue-select-custom"
                                        >
                                            <template #no-options>
                                                Продукты не найдены
                                            </template>
                                        </VueSelect>
                                        <textarea
                                            v-model="synergy.description"
                                            rows="2"
                                            placeholder="Описание синергии (опционально)"
                                            class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                                        ></textarea>
                                    </div>
                                    <button
                                        type="button"
                                        @click="removeSynergy(index)"
                                        class="px-3 py-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors"
                                    >
                                        <span class="material-icons-outlined text-sm">delete</span>
                                    </button>
                                </div>
                            </div>
                            <button
                                type="button"
                                @click="addSynergy"
                                class="w-full px-4 py-2 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-500 transition-colors flex items-center justify-center gap-2"
                            >
                                <span class="material-icons-outlined text-sm">add</span>
                                Добавить синергию
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Научное заключение
                        </label>
                        <textarea
                            v-model="form.scientific_conclusion"
                            rows="3"
                            class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                        ></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Нутриенты (питательные вещества)
                        </label>
                        <div class="space-y-3">
                            <div
                                v-for="(nutrient, index) in form.nutrients"
                                :key="index"
                                class="p-4 border border-slate-300 dark:border-slate-600 rounded-lg bg-slate-50 dark:bg-slate-700/50"
                            >
                                <div class="flex items-start gap-2">
                                    <div class="flex-1 grid grid-cols-3 gap-2">
                                        <VueSelect
                                            v-model="nutrient.nutrient_id"
                                            :options="nutrientOptions"
                                            :reduce="option => option.value"
                                            label="label"
                                            placeholder="Поиск нутриента..."
                                            :clearable="false"
                                            class="vue-select-custom"
                                        >
                                            <template #no-options>
                                                Нутриенты не найдены
                                            </template>
                                        </VueSelect>
                                        <input
                                            v-model="nutrient.amount"
                                            type="text"
                                            placeholder="Количество (напр. 500)"
                                            class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                                        />
                                        <input
                                            v-model="nutrient.unit"
                                            type="text"
                                            placeholder="Единица (напр. мг)"
                                            class="w-full px-3 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white"
                                        />
                                    </div>
                                    <button
                                        type="button"
                                        @click="removeNutrient(index)"
                                        class="px-3 py-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors"
                                    >
                                        <span class="material-icons-outlined text-sm">delete</span>
                                    </button>
                                </div>
                            </div>
                            <button
                                type="button"
                                @click="addNutrient"
                                class="w-full px-4 py-2 border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-500 transition-colors flex items-center justify-center gap-2"
                            >
                                <span class="material-icons-outlined text-sm">add</span>
                                Добавить нутриент
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end gap-3 pt-6 border-t border-slate-200 dark:border-slate-700">
                    <Link
                        :href="route('admin.products.index')"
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
    product: Object,
    categories: Array,
    allProducts: Array,
    nutrients: Array,
    errors: Object,
});

const form = useForm({
    name: props.product.name,
    form: props.product.form,
    category_type: props.product.category_type,
    description: props.product.description,
    why_important: props.product.why_important,
    key_functions: props.product.key_functions,
    sources: props.product.sources,
    food_sources: props.product.food_sources,
    safety_risks: props.product.safety_risks,
    synergies: props.product.synergies,
    scientific_conclusion: props.product.scientific_conclusion,
    price: props.product.price,
    image_url: props.product.image_url,
    image: null,
    rating: props.product.rating,
    research_count: props.product.research_count,
    reviews_count: props.product.reviews_count,
    dosage: props.product.dosage,
    time_of_day: props.product.time_of_day,
    intake_notes: props.product.intake_notes,
    capsules_count: props.product.capsules_count ?? null,
    category_ids: props.product.category_ids || [],
    product_sources: props.product.product_sources || [],
    product_synergies: props.product.product_synergies || [],
    nutrients: props.product.nutrients || [],
});

const processing = ref(false);
const imagePreview = ref(null);
const fileInput = ref(null);

// Подготовка опций для vue-select
const productOptions = computed(() => {
    return props.allProducts.map(product => ({
        value: product.id,
        label: product.name
    }));
});

const nutrientOptions = computed(() => {
    return props.nutrients.map(nutrient => ({
        value: nutrient.id,
        label: nutrient.name
    }));
});

const handleFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.image = file;
        
        // Create preview
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
        
        // Clear image_url when file is selected
        form.image_url = '';
    }
};

const clearImage = () => {
    form.image = null;
    imagePreview.value = null;
    if (fileInput.value) {
        fileInput.value.value = '';
    }
    // Restore original image URL if exists
    form.image_url = props.product.image_url || '';
};

const addSource = () => {
    form.product_sources.push({
        title: '',
        url: '',
        description: '',
    });
};

const removeSource = (index) => {
    form.product_sources.splice(index, 1);
};

const addSynergy = () => {
    form.product_synergies.push({
        synergy_product_id: '',
        description: '',
    });
};

const removeSynergy = (index) => {
    form.product_synergies.splice(index, 1);
};

const addNutrient = () => {
    form.nutrients.push({
        nutrient_id: '',
        amount: '',
        unit: '',
    });
};

const removeNutrient = (index) => {
    form.nutrients.splice(index, 1);
};

const submit = () => {
    processing.value = true;
    form.post(route('admin.products.update', props.product.id), {
        _method: 'put',
        forceFormData: true,
        onFinish: () => {
            processing.value = false;
        },
    });
};
</script>
