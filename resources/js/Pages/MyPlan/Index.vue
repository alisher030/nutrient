<template>
    <AppLayout>
        <div class="max-w-md mx-auto bg-white dark:bg-slate-900 min-h-screen">
            <!-- Header -->
            <div class="sticky top-0 bg-white dark:bg-slate-900 z-20 px-4 py-4 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-xl font-bold text-slate-900 dark:text-white">
                            Мой план
                        </h1>
                        <p class="text-xs font-semibold text-green-600 dark:text-green-400">
                            {{ completionPercentage }}% ВЫПОЛНЕНО
                        </p>
                    </div>
                    <button
                        v-if="favorites.length > 0"
                        @click="confirmClearPlan"
                        :disabled="clearLoading"
                        class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl transition-colors disabled:opacity-50"
                    >
                        <span class="material-icons-outlined text-lg">delete_sweep</span>
                        <span>Очистить план</span>
                    </button>
                </div>
            </div>

            <!-- Empty State (when no items in plan) -->
            <div v-if="favorites.length === 0" class="px-4 py-6">
                <div class="text-center py-12">
                    <span class="material-icons-outlined text-slate-400 text-6xl mb-4">fact_check</span>
                    <h2 class="text-xl font-semibold text-slate-900 dark:text-white mb-2">
                        Ваш план пуст
                    </h2>
                    <p class="text-slate-600 dark:text-slate-400 mb-6">
                        Добавьте продукты в план, чтобы отслеживать их прием
                    </p>
                    <Link
                        href="/catalog"
                        class="inline-flex items-center gap-2 bg-primary hover:bg-green-600 text-white px-6 py-3 rounded-xl font-medium transition-colors"
                    >
                        <span class="material-icons-outlined">shopping_bag</span>
                        Перейти в каталог
                    </Link>
                </div>
            </div>

            <!-- Calendar — плавный бесконечный скролл по месяцам -->
            <div v-if="favorites.length > 0" class="px-4 py-6 border-b border-slate-100 dark:border-slate-800">
                <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">Прокрутите влево/вправо — выбор дня</p>
                <div
                    ref="calendarScrollRef"
                    class="calendar-scroll flex gap-2 overflow-x-auto overflow-y-hidden pb-2 -mx-4 px-4"
                >
                    <div
                        v-for="day in scrollableDays"
                        :key="day.date"
                        :data-date="day.date"
                        @click="selectDate(day.date)"
                        :class="[
                            'calendar-day flex-shrink-0 w-12 sm:w-14 text-center py-2 sm:py-3 rounded-2xl transition-all cursor-pointer min-h-[60px] sm:min-h-[70px] flex flex-col items-center justify-center',
                            day.date === selectedDate
                                ? 'bg-green-500 text-white'
                                : day.completed
                                ? 'bg-green-400 dark:bg-green-600 text-white'
                                : day.isToday
                                ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400'
                                : day.isCurrentMonth
                                ? 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700'
                                : 'bg-slate-50/50 dark:bg-slate-800/50 text-slate-400 dark:text-slate-500'
                        ]"
                    >
                        <div class="text-[10px] sm:text-xs font-medium mb-1">{{ day.dayName }}</div>
                        <div class="text-sm sm:text-lg font-bold mb-1">{{ day.dayNumber }}</div>
                        <div v-if="day.monthLabel" class="text-[9px] text-slate-400 dark:text-slate-500 mt-0.5">{{ day.monthLabel }}</div>
                        <div class="h-4 sm:h-5 flex items-center justify-center mt-0.5">
                            <span v-if="day.completed" class="material-icons-outlined text-xs sm:text-sm text-white">check</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Schedule List (only when plan has items) -->
            <div v-if="favorites.length > 0" class="px-4 py-6 space-y-4">
                <!-- Morning -->
                <div>
                    <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-2xl p-4 mb-3 shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                                    <span class="material-icons-outlined text-white text-xl">wb_sunny</span>
                                </div>
                                <div>
                                    <h2 class="font-bold text-white">Утро</h2>
                                    <p class="text-xs text-orange-100">08:00 - 11:00</p>
                                </div>
                            </div>
                            <div class="text-white text-sm font-semibold bg-white/20 px-3 py-1 rounded-full">
                                {{ morningItems.length }}
                            </div>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div
                            v-for="item in morningItems"
                            :key="item.id"
                            @click="toggleComplete(item.id)"
                            class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-100 dark:border-slate-700 cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-700 transition-all"
                        >
                            <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0">
                                <span class="material-icons-outlined text-blue-600 dark:text-blue-400">
                                    {{ getProductIcon(item.product.name) }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-sm text-slate-900 dark:text-white truncate">
                                    {{ item.product.name }}
                                </h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ item.dosage }}, {{ item.intake_condition }}
                                </p>
                            </div>
                            <div
                                :class="[
                                    'w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 transition-all',
                                    item.completed_today
                                        ? 'bg-green-500'
                                        : 'border-2 border-slate-300 dark:border-slate-600'
                                ]"
                            >
                                <span v-if="item.completed_today" class="material-icons-outlined text-white text-sm">
                                    check
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lunch -->
                <div>
                    <div class="bg-gradient-to-r from-amber-500 to-amber-600 rounded-2xl p-4 mb-3 shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                                    <span class="material-icons text-white text-xl">star</span>
                                </div>
                                <div>
                                    <h2 class="font-bold text-white">Обед</h2>
                                    <p class="text-xs text-amber-100">13:00 - 15:00</p>
                                </div>
                            </div>
                            <div class="text-white text-sm font-semibold bg-white/20 px-3 py-1 rounded-full">
                                {{ lunchItems.length }}
                            </div>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div
                            v-for="item in lunchItems"
                            :key="item.id"
                            @click="toggleComplete(item.id)"
                            class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-100 dark:border-slate-700 cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-700 transition-all"
                        >
                            <div class="w-10 h-10 rounded-xl bg-green-100 dark:bg-green-900/30 flex items-center justify-center flex-shrink-0">
                                <span class="material-icons-outlined text-green-600 dark:text-green-400">
                                    {{ getProductIcon(item.product.name) }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-sm text-slate-900 dark:text-white truncate">
                                    {{ item.product.name }}
                                </h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ item.dosage }}, {{ item.intake_condition }}
                                </p>
                            </div>
                            <div
                                :class="[
                                    'w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 transition-all',
                                    item.completed_today
                                        ? 'bg-green-500'
                                        : 'border-2 border-slate-300 dark:border-slate-600'
                                ]"
                            >
                                <span v-if="item.completed_today" class="material-icons-outlined text-white text-sm">
                                    check
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Evening -->
                <div>
                    <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-2xl p-4 mb-3 shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                                    <span class="material-icons-outlined text-white text-xl">nightlight</span>
                                </div>
                                <div>
                                    <h2 class="font-bold text-white">Вечер</h2>
                                    <p class="text-xs text-indigo-100">20:00 - 22:30</p>
                                </div>
                            </div>
                            <div class="text-white text-sm font-semibold bg-white/20 px-3 py-1 rounded-full">
                                {{ eveningItems.length }}
                            </div>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div
                            v-for="item in eveningItems"
                            :key="item.id"
                            @click="toggleComplete(item.id)"
                            class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-100 dark:border-slate-700 cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-700 transition-all"
                        >
                            <div class="w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center flex-shrink-0">
                                <span class="material-icons-outlined text-purple-600 dark:text-purple-400">
                                    {{ getProductIcon(item.product.name) }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-sm text-slate-900 dark:text-white truncate">
                                    {{ item.product.name }}
                                </h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ item.dosage }}, {{ item.intake_condition }}
                                </p>
                            </div>
                            <div
                                :class="[
                                    'w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 transition-all',
                                    item.completed_today
                                        ? 'bg-green-500'
                                        : 'border-2 border-slate-300 dark:border-slate-600'
                                ]"
                            >
                                <span v-if="item.completed_today" class="material-icons-outlined text-white text-sm">
                                    check
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Water Balance -->
                <div 
                    :class="[
                        'rounded-3xl p-6 border transition-all duration-500',
                        waterIntake >= waterGoal
                            ? 'bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border-green-100 dark:border-green-800'
                            : 'bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20 border-blue-100 dark:border-blue-800'
                    ]"
                >
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <span 
                                :class="[
                                    'material-icons-outlined text-xl transition-colors duration-500',
                                    waterIntake >= waterGoal ? 'text-green-600 dark:text-green-400' : 'text-blue-600 dark:text-blue-400'
                                ]"
                            >water_drop</span>
                            <h2 class="font-semibold text-slate-900 dark:text-white">Водный баланс</h2>
                        </div>
                        <span 
                            :class="[
                                'text-sm font-bold transition-colors duration-500',
                                waterIntake >= waterGoal ? 'text-green-600 dark:text-green-400' : 'text-blue-600 dark:text-blue-400'
                            ]"
                        >
                            {{ (waterIntake / 1000).toFixed(2) }} / {{ (waterGoal / 1000).toFixed(1) }} л
                        </span>
                    </div>
                    
                    <!-- Progress Bar -->
                    <div 
                        :class="[
                            'mb-4 h-2 rounded-full overflow-hidden transition-colors duration-500',
                            waterIntake >= waterGoal ? 'bg-green-200 dark:bg-green-900/50' : 'bg-blue-200 dark:bg-blue-900/50'
                        ]"
                    >
                        <div 
                            :class="[
                                'h-full rounded-full transition-all duration-500',
                                waterIntake >= waterGoal ? 'bg-green-500' : 'bg-blue-500'
                            ]"
                            :style="{ width: `${Math.min((waterIntake / waterGoal) * 100, 100)}%` }"
                        ></div>
                    </div>

                    <!-- Quick Add Buttons -->
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <button
                            @click="addWater(90)"
                            :class="[
                                'flex-1 py-2 sm:py-2.5 px-2 sm:px-3 bg-white dark:bg-slate-800 rounded-xl text-[10px] sm:text-xs font-semibold text-slate-700 dark:text-slate-300 transition-colors border flex items-center justify-center gap-1 min-h-[44px] touch-manipulation',
                                waterIntake >= waterGoal 
                                    ? 'hover:bg-green-100 dark:hover:bg-green-900/30 border-green-200 dark:border-green-800'
                                    : 'hover:bg-blue-100 dark:hover:bg-blue-900/30 border-blue-200 dark:border-blue-800'
                            ]"
                        >
                            <span class="material-icons-outlined text-xs sm:text-sm">local_drink</span>
                            <span class="hidden sm:inline">+90мл</span>
                            <span class="sm:hidden">90</span>
                        </button>
                        <button
                            @click="addWater(250)"
                            :class="[
                                'flex-1 py-2 sm:py-2.5 px-2 sm:px-3 bg-white dark:bg-slate-800 rounded-xl text-[10px] sm:text-xs font-semibold text-slate-700 dark:text-slate-300 transition-colors border flex items-center justify-center gap-1 min-h-[44px] touch-manipulation',
                                waterIntake >= waterGoal 
                                    ? 'hover:bg-green-100 dark:hover:bg-green-900/30 border-green-200 dark:border-green-800'
                                    : 'hover:bg-blue-100 dark:hover:bg-blue-900/30 border-blue-200 dark:border-blue-800'
                            ]"
                        >
                            <span class="material-icons-outlined text-xs sm:text-sm">local_drink</span>
                            <span class="hidden sm:inline">+250мл</span>
                            <span class="sm:hidden">250</span>
                        </button>
                        <button
                            @click="addWater(500)"
                            :class="[
                                'flex-1 py-2 sm:py-2.5 px-2 sm:px-3 bg-white dark:bg-slate-800 rounded-xl text-[10px] sm:text-xs font-semibold text-slate-700 dark:text-slate-300 transition-colors border flex items-center justify-center gap-1 min-h-[44px] touch-manipulation',
                                waterIntake >= waterGoal 
                                    ? 'hover:bg-green-100 dark:hover:bg-green-900/30 border-green-200 dark:border-green-800'
                                    : 'hover:bg-blue-100 dark:hover:bg-blue-900/30 border-blue-200 dark:border-blue-800'
                            ]"
                        >
                            <span class="material-icons-outlined text-xs sm:text-sm">local_drink</span>
                            <span class="hidden sm:inline">+500мл</span>
                            <span class="sm:hidden">500</span>
                        </button>
                        <button
                            @click="showWaterModal = true"
                            :class="[
                                'w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center text-white rounded-xl sm:rounded-2xl transition-all shadow-lg min-h-[44px] touch-manipulation',
                                waterIntake >= waterGoal 
                                    ? 'bg-green-500 hover:bg-green-600'
                                    : 'bg-blue-500 hover:bg-blue-600'
                            ]"
                        >
                            <span class="material-icons-outlined text-lg sm:text-2xl">add</span>
                        </button>
                    </div>
                </div>

                <!-- Stock Remaining -->
                <div class="bg-slate-900 dark:bg-slate-800 rounded-3xl p-6 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-semibold flex items-center gap-2">
                            <span class="material-icons-outlined text-xl">inventory_2</span>
                            Остаток в банке
                        </h2>
                        <span v-if="favorites.length > 0" class="text-xs text-slate-400">
                            {{ favorites.length }} {{ favorites.length === 1 ? 'препарат' : 'препаратов' }}
                        </span>
                    </div>
                    
                    <div v-if="favorites.length > 0" class="space-y-4">
                        <div
                            v-for="item in favorites"
                            :key="item.id"
                            class="bg-slate-800 dark:bg-slate-700 rounded-2xl p-4"
                        >
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="font-semibold text-sm">{{ item.product.name }}</h3>
                                <span 
                                    :class="[
                                        'text-xs font-bold',
                                        getStockTextColor(item.remaining_quantity, item.total_quantity)
                                    ]"
                                >
                                    {{ item.remaining_quantity }} / {{ item.total_quantity }} капс.
                                </span>
                            </div>
                            
                            <!-- Progress Bar -->
                            <div class="mb-3 h-1.5 bg-slate-700 dark:bg-slate-600 rounded-full overflow-hidden">
                                <div 
                                    :class="[
                                        'h-full rounded-full transition-all',
                                        getStockColor(item.remaining_quantity, item.total_quantity)
                                    ]"
                                    :style="{ width: `${(item.remaining_quantity / item.total_quantity) * 100}%` }"
                                ></div>
                            </div>

                            <button
                                v-if="item.remaining_quantity < item.total_quantity * 0.3"
                                @click="reorderProduct(item.product.id)"
                                class="w-full py-2 bg-slate-700 dark:bg-slate-600 hover:bg-slate-600 dark:hover:bg-slate-500 rounded-xl text-xs font-semibold transition-colors flex items-center justify-center gap-2"
                            >
                                <span class="material-icons-outlined text-sm">shopping_cart</span>
                                Купить снова
                            </button>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div v-else class="text-center py-8">
                        <span class="material-icons-outlined text-slate-600 text-4xl mb-2">inventory_2</span>
                        <p class="text-sm text-slate-400">Нет добавок в плане</p>
                    </div>
                </div>
            </div>

            <!-- Water Modal -->
            <Teleport to="body">
                <div
                    v-if="showWaterModal"
                    @click="showWaterModal = false"
                    class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-end sm:items-center justify-center p-4"
                >
                    <div
                        @click.stop
                        class="bg-white dark:bg-slate-800 rounded-3xl p-6 w-full max-w-sm"
                    >
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4">
                            Добавить воду
                        </h3>
                        <input
                            v-model.number="customWaterAmount"
                            type="number"
                            placeholder="Введите количество (мл)"
                            class="w-full px-4 py-3 bg-slate-100 dark:bg-slate-700 rounded-xl text-slate-900 dark:text-white border-none focus:ring-2 focus:ring-blue-500 mb-4"
                        />
                        <div class="flex gap-3">
                            <button
                                @click="showWaterModal = false"
                                class="flex-1 py-3 bg-slate-200 dark:bg-slate-700 hover:bg-slate-300 dark:hover:bg-slate-600 rounded-xl font-semibold text-slate-900 dark:text-white transition-colors"
                            >
                                Отмена
                            </button>
                            <button
                                @click="addCustomWater"
                                class="flex-1 py-3 bg-blue-500 hover:bg-blue-600 text-white rounded-xl font-semibold transition-colors"
                            >
                                Добавить
                            </button>
                        </div>
                    </div>
                </div>
            </Teleport>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, computed, watch, nextTick } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    favorites: Array,
    waterIntake: Number,
    waterGoal: Number,
    completionPercentage: Number,
});

// Локальная дата (YYYY-MM-DD) — до refs, чтобы инициализировать selectedDate
const getLocalDateString = (d) => {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
};

const selectedDate = ref(getLocalDateString(new Date()));
const showWaterModal = ref(false);
const customWaterAmount = ref(250);
const clearLoading = ref(false);
const calendarScrollRef = ref(null);

const scrollToToday = () => {
    nextTick(() => {
        const container = calendarScrollRef.value;
        if (!container) return;
        const todayStr = getLocalDateString(new Date());
        const todayEl = container.querySelector(`[data-date="${todayStr}"]`);
        if (todayEl) {
            todayEl.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'auto' });
        }
    });
};

watch(() => props.favorites?.length, (len) => {
    if (len > 0) scrollToToday();
}, { immediate: true });

// Month names in Russian
const monthNames = [
    'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь',
    'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'
];

const dayNames = ['ПН', 'ВТ', 'СР', 'ЧТ', 'ПТ', 'СБ', 'ВС'];

// Лента дней: несколько месяцев назад и вперёд для плавного скролла
const MONTHS_BACK = 2;
const MONTHS_FORWARD = 4;

const scrollableDays = computed(() => {
    const days = [];
    const today = new Date();
    const todayStr = getLocalDateString(today);
    const todayMonth = today.getMonth();
    const todayYear = today.getFullYear();

    const start = new Date(todayYear, todayMonth - MONTHS_BACK, 1);
    const end = new Date(todayYear, todayMonth + MONTHS_FORWARD + 1, 0);

    const d = new Date(start);
    while (d <= end) {
        const dateStr = getLocalDateString(d);
        const dayOfWeek = d.getDay();
        const dayName = dayNames[dayOfWeek === 0 ? 6 : dayOfWeek - 1];
        const isFirstOfMonth = d.getDate() === 1;
        const monthLabel = isFirstOfMonth ? monthNames[d.getMonth()].slice(0, 3) : '';

        days.push({
            date: dateStr,
            dayName,
            dayNumber: d.getDate(),
            monthLabel,
            isCurrentMonth: d.getMonth() === todayMonth && d.getFullYear() === todayYear,
            isToday: dateStr === todayStr,
            completed: dateStr === todayStr && props.completionPercentage === 100,
        });

        d.setDate(d.getDate() + 1);
    }

    return days;
});

const selectDate = (dateStr) => {
    selectedDate.value = dateStr;
    nextTick(() => {
        const container = calendarScrollRef.value;
        if (!container) return;
        const el = container.querySelector(`[data-date="${dateStr}"]`);
        if (el) {
            el.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'smooth' });
        }
    });
};

// Filter items by time of day
const morningItems = computed(() => props.favorites.filter(f => f.time_of_day === 'morning'));
const lunchItems = computed(() => props.favorites.filter(f => f.time_of_day === 'lunch'));
const eveningItems = computed(() => props.favorites.filter(f => f.time_of_day === 'evening'));

// Low stock items (less than 20 capsules remaining)
const lowStockItems = computed(() => 
    props.favorites.filter(f => f.remaining_quantity && f.remaining_quantity < 20)
);

const getProductIcon = (productName) => {
    const name = productName.toLowerCase();
    if (name.includes('цинк') || name.includes('zinc')) return 'science';
    if (name.includes('магний') || name.includes('magnesium')) return 'bedtime';
    if (name.includes('энзим') || name.includes('digest')) return 'restaurant';
    if (name.includes('берберин') || name.includes('berberine')) return 'eco';
    return 'medication';
};

const getStockColor = (remaining, total) => {
    const percentage = (remaining / total) * 100;
    if (percentage < 20) return 'bg-red-500';
    if (percentage < 50) return 'bg-amber-500';
    return 'bg-green-500';
};

const getStockTextColor = (remaining, total) => {
    const percentage = (remaining / total) * 100;
    if (percentage < 20) return 'text-red-400';
    if (percentage < 50) return 'text-amber-400';
    return 'text-green-400';
};

const toggleComplete = (favoriteId) => {
    router.post(route('favorites.complete', favoriteId), {}, {
        preserveScroll: true,
    });
};

const confirmClearPlan = () => {
    if (!confirm('Удалить все добавки из плана? Это действие нельзя отменить.')) {
        return;
    }
    clearLoading.value = true;
    router.post('/favorites/clear', {}, {
        preserveScroll: false,
        onFinish: () => {
            clearLoading.value = false;
        },
    });
};

const addWater = (amount) => {
    router.post(route('water.add'), { amount }, {
        preserveScroll: true,
    });
};

const addCustomWater = () => {
    if (customWaterAmount.value > 0) {
        addWater(customWaterAmount.value);
        showWaterModal.value = false;
        customWaterAmount.value = 250;
    }
};

const reorderProduct = (productId) => {
    router.post(route('favorites.reorder', productId), {}, {
        preserveScroll: true,
    });
};
</script>

<style scoped>
/* Плавный бесконечный скролл календаря */
.calendar-scroll {
    scroll-behavior: smooth;
    scroll-snap-type: x proximity;
    -webkit-overflow-scrolling: touch;
}
.calendar-scroll::-webkit-scrollbar {
    display: none;
}
.calendar-scroll {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.calendar-day {
    scroll-snap-align: center;
}

.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
