<template>
    <AdminLayout>
        <div class="max-w-2xl mx-auto">
            <div class="mb-6">
                <a 
                    :href="route('admin.banners.index')"
                    class="text-sm text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 mb-2 inline-flex items-center"
                >
                    <span class="material-icons-outlined text-sm mr-1">arrow_back</span>
                    Назад к списку
                </a>
                <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100 mt-2">Редактировать баннер</h1>
            </div>

            <!-- Preview -->
            <div 
                class="rounded-3xl p-6 text-white relative overflow-hidden shadow-lg mb-6"
                :style="{ background: `linear-gradient(to bottom right, ${form.gradient_from}, ${form.gradient_to})` }"
            >
                <div class="relative z-10 max-w-[65%]">
                    <h3 class="text-lg font-bold leading-tight mb-2">{{ form.title || 'Заголовок баннера' }}</h3>
                    <p class="text-xs text-white/80 mb-4">{{ form.description || 'Описание баннера' }}</p>
                    <button class="bg-white px-4 py-2 rounded-xl text-xs font-bold" :style="{ color: form.gradient_from }">
                        {{ form.link_text || 'Изучить' }}
                    </button>
                </div>
                <span class="material-icons-outlined absolute -right-4 -bottom-4 text-white/20 text-[120px] rotate-12">
                    {{ form.icon || 'science' }}
                </span>
            </div>

            <form @submit.prevent="submit" class="bg-white dark:bg-slate-800 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700">
                <!-- Title -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Заголовок *
                    </label>
                    <input 
                        v-model="form.title"
                        type="text"
                        class="w-full px-4 py-3 border border-slate-200 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-slate-700 dark:text-slate-100"
                        placeholder="Метаболическое здоровье"
                        required
                    />
                    <p v-if="errors.title" class="text-red-500 text-xs mt-1">{{ errors.title }}</p>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Описание *
                    </label>
                    <textarea 
                        v-model="form.description"
                        rows="3"
                        class="w-full px-4 py-3 border border-slate-200 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-slate-700 dark:text-slate-100"
                        placeholder="Научно-обоснованное руководство по контролю сахара в крови"
                        required
                    ></textarea>
                    <p v-if="errors.description" class="text-red-500 text-xs mt-1">{{ errors.description }}</p>
                </div>

                <!-- Link URL -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Ссылка на материал
                    </label>
                    <input 
                        v-model="form.link_url"
                        type="url"
                        class="w-full px-4 py-3 border border-slate-200 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-slate-700 dark:text-slate-100"
                        placeholder="https://example.com/article"
                    />
                    <p v-if="errors.link_url" class="text-red-500 text-xs mt-1">{{ errors.link_url }}</p>
                </div>

                <!-- Link Text -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Текст кнопки
                    </label>
                    <input 
                        v-model="form.link_text"
                        type="text"
                        class="w-full px-4 py-3 border border-slate-200 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-slate-700 dark:text-slate-100"
                        placeholder="Изучить"
                    />
                    <p v-if="errors.link_text" class="text-red-500 text-xs mt-1">{{ errors.link_text }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <!-- Gradient From -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Цвет градиента (начало) *
                        </label>
                        <div class="flex gap-2">
                            <input 
                                v-model="form.gradient_from"
                                type="color"
                                class="w-12 h-12 border-0 rounded-xl cursor-pointer"
                            />
                            <input 
                                v-model="form.gradient_from"
                                type="text"
                                class="flex-1 px-4 py-3 border border-slate-200 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-slate-700 dark:text-slate-100"
                                placeholder="#4F46E5"
                            />
                        </div>
                        <p v-if="errors.gradient_from" class="text-red-500 text-xs mt-1">{{ errors.gradient_from }}</p>
                    </div>

                    <!-- Gradient To -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Цвет градиента (конец) *
                        </label>
                        <div class="flex gap-2">
                            <input 
                                v-model="form.gradient_to"
                                type="color"
                                class="w-12 h-12 border-0 rounded-xl cursor-pointer"
                            />
                            <input 
                                v-model="form.gradient_to"
                                type="text"
                                class="flex-1 px-4 py-3 border border-slate-200 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-slate-700 dark:text-slate-100"
                                placeholder="#60A5FA"
                            />
                        </div>
                        <p v-if="errors.gradient_to" class="text-red-500 text-xs mt-1">{{ errors.gradient_to }}</p>
                    </div>
                </div>

                <!-- Icon -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Иконка (Material Icons) *
                    </label>
                    <input 
                        v-model="form.icon"
                        type="text"
                        class="w-full px-4 py-3 border border-slate-200 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-slate-700 dark:text-slate-100"
                        placeholder="science"
                        required
                    />
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Название иконки из Material Icons (например: science, favorite, settings)
                    </p>
                    <p v-if="errors.icon" class="text-red-500 text-xs mt-1">{{ errors.icon }}</p>
                </div>

                <!-- Order -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Порядок отображения
                    </label>
                    <input 
                        v-model.number="form.order"
                        type="number"
                        min="0"
                        class="w-full px-4 py-3 border border-slate-200 dark:border-slate-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-slate-700 dark:text-slate-100"
                        placeholder="0"
                    />
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Баннеры с меньшим порядком отображаются первыми
                    </p>
                    <p v-if="errors.order" class="text-red-500 text-xs mt-1">{{ errors.order }}</p>
                </div>

                <!-- Is Active -->
                <div class="mb-6">
                    <label class="flex items-center cursor-pointer">
                        <input 
                            v-model="form.is_active"
                            type="checkbox"
                            class="w-5 h-5 text-primary border-slate-300 rounded focus:ring-primary"
                        />
                        <span class="ml-2 text-sm text-slate-700 dark:text-slate-300">Активен</span>
                    </label>
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-3">
                    <button 
                        type="submit"
                        class="bg-primary text-white px-6 py-3 rounded-xl font-bold hover:bg-primary/90 transition"
                        :disabled="processing"
                    >
                        {{ processing ? 'Сохранение...' : 'Сохранить изменения' }}
                    </button>
                    <a 
                        :href="route('admin.banners.index')"
                        class="text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 px-6 py-3"
                    >
                        Отмена
                    </a>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    banner: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    title: props.banner.title,
    description: props.banner.description,
    link_url: props.banner.link_url,
    link_text: props.banner.link_text,
    gradient_from: props.banner.gradient_from,
    gradient_to: props.banner.gradient_to,
    icon: props.banner.icon,
    order: props.banner.order,
    is_active: props.banner.is_active,
});

const errors = {};
const processing = false;

const submit = () => {
    form.put(route('admin.banners.update', props.banner.id));
};
</script>
