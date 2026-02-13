<template>
    <div class="min-h-screen bg-gradient-to-br from-green-50 via-white to-blue-50 dark:from-slate-900 dark:via-slate-900 dark:to-slate-800 flex items-center justify-center p-4">
        <div class="w-full max-w-lg">
            <!-- Progress Bar -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-slate-600 dark:text-slate-400">
                        Шаг {{ currentStep }} из {{ totalSteps }}
                    </span>
                    <span class="text-sm font-medium text-green-600 dark:text-green-400">
                        {{ Math.round((currentStep / totalSteps) * 100) }}%
                    </span>
                </div>
                <div class="h-2 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                    <div
                        class="h-full bg-gradient-to-r from-green-500 to-blue-500 rounded-full transition-all duration-500"
                        :style="{ width: `${(currentStep / totalSteps) * 100}%` }"
                    ></div>
                </div>
            </div>

            <!-- Card -->
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl p-8">
                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-blue-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <span class="material-icons-outlined text-white text-3xl">
                            {{ currentStepIcon }}
                        </span>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">
                        {{ currentStepTitle }}
                    </h1>
                    <p class="text-sm text-slate-600 dark:text-slate-400">
                        {{ currentStepDescription }}
                    </p>
                </div>

                <!-- Form -->
                <form @submit.prevent="handleNext">
                    <!-- Step 1: Age -->
                    <div v-if="currentStep === 1" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Укажите ваш возраст
                            </label>
                            <input
                                v-model.number="form.age"
                                type="number"
                                min="10"
                                max="120"
                                placeholder="Например, 30"
                                class="w-full px-4 py-4 bg-slate-100 dark:bg-slate-700 border-none rounded-xl text-slate-900 dark:text-white text-lg font-semibold focus:ring-2 focus:ring-green-500 transition-all"
                                required
                                autofocus
                            />
                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                Возраст помогает персонализировать рекомендации
                            </p>
                        </div>
                    </div>

                    <!-- Step 2: Height -->
                    <div v-if="currentStep === 2" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Укажите ваш рост (в см)
                            </label>
                            <input
                                v-model.number="form.height"
                                type="number"
                                min="100"
                                max="250"
                                placeholder="Например, 175"
                                class="w-full px-4 py-4 bg-slate-100 dark:bg-slate-700 border-none rounded-xl text-slate-900 dark:text-white text-lg font-semibold focus:ring-2 focus:ring-green-500 transition-all"
                                required
                                autofocus
                            />
                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                Рост необходим для расчета индекса массы тела
                            </p>
                        </div>
                    </div>

                    <!-- Step 3: Weight -->
                    <div v-if="currentStep === 3" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Укажите ваш вес (в кг)
                            </label>
                            <input
                                v-model.number="form.weight"
                                type="number"
                                min="30"
                                max="300"
                                step="0.1"
                                placeholder="Например, 70"
                                class="w-full px-4 py-4 bg-slate-100 dark:bg-slate-700 border-none rounded-xl text-slate-900 dark:text-white text-lg font-semibold focus:ring-2 focus:ring-green-500 transition-all"
                                required
                                autofocus
                            />
                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                Вес используется для персонализации рекомендаций
                            </p>
                        </div>
                    </div>

                    <!-- Step 4: Gender -->
                    <div v-if="currentStep === 4" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                Выберите ваш пол
                            </label>
                            <div class="grid grid-cols-3 gap-3">
                                <button
                                    v-for="option in genderOptions"
                                    :key="option.value"
                                    type="button"
                                    @click="form.gender = option.value"
                                    :class="[
                                        'p-4 rounded-xl border-2 transition-all',
                                        form.gender === option.value
                                            ? 'border-green-500 bg-green-50 dark:bg-green-900/20'
                                            : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600'
                                    ]"
                                >
                                    <span class="material-icons-outlined text-3xl mb-2 block" :class="[
                                        form.gender === option.value 
                                            ? 'text-green-600 dark:text-green-400' 
                                            : 'text-slate-400 dark:text-slate-500'
                                    ]">
                                        {{ option.icon }}
                                    </span>
                                    <span :class="[
                                        'text-sm font-semibold block',
                                        form.gender === option.value 
                                            ? 'text-green-600 dark:text-green-400' 
                                            : 'text-slate-700 dark:text-slate-300'
                                    ]">
                                        {{ option.label }}
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 5: Goals (множественный выбор) -->
                    <div v-if="currentStep === 5" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">
                                Выберите одну или несколько целей
                            </label>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">
                                Можно отметить несколько вариантов
                            </p>
                            <div class="space-y-3">
                                <button
                                    v-for="goal in goalOptions"
                                    :key="goal.value"
                                    type="button"
                                    @click="toggleGoal(goal.value)"
                                    :class="[
                                        'w-full p-4 rounded-xl border-2 transition-all text-left',
                                        form.goals.includes(goal.value)
                                            ? 'border-green-500 bg-green-50 dark:bg-green-900/20'
                                            : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600'
                                    ]"
                                >
                                    <div class="flex items-center gap-3">
                                        <span class="material-icons-outlined text-2xl flex-shrink-0" :class="[
                                            form.goals.includes(goal.value)
                                                ? 'text-green-600 dark:text-green-400' 
                                                : 'text-slate-400 dark:text-slate-500'
                                        ]">
                                            {{ goal.icon }}
                                        </span>
                                        <div class="flex-1 min-w-0">
                                            <p :class="[
                                                'font-semibold mb-1',
                                                form.goals.includes(goal.value)
                                                    ? 'text-green-600 dark:text-green-400' 
                                                    : 'text-slate-900 dark:text-white'
                                            ]">
                                                {{ goal.label }}
                                            </p>
                                            <p class="text-xs text-slate-600 dark:text-slate-400">
                                                {{ goal.description }}
                                            </p>
                                        </div>
                                        <span v-if="form.goals.includes(goal.value)" class="material-icons-outlined text-green-600 dark:text-green-400 flex-shrink-0">
                                            check_circle
                                        </span>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-3 mt-8">
                        <button
                            v-if="currentStep > 1"
                            type="button"
                            @click="previousStep"
                            class="flex items-center justify-center gap-2 px-6 py-4 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-900 dark:text-white rounded-xl font-semibold transition-colors"
                        >
                            <span class="material-icons-outlined text-sm">arrow_back</span>
                            Назад
                        </button>
                        <button
                            type="submit"
                            :disabled="!canProceed || loading"
                            class="flex-1 flex items-center justify-center gap-2 py-4 bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 text-white rounded-xl font-semibold transition-all disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-green-500/30"
                        >
                            <span v-if="loading" class="material-icons-outlined animate-spin">refresh</span>
                            <span v-else>{{ currentStep === totalSteps ? 'Завершить' : 'Далее' }}</span>
                            <span v-if="!loading && currentStep < totalSteps" class="material-icons-outlined text-sm">arrow_forward</span>
                        </button>
                    </div>

                    <!-- Skip link (optional) -->
                    <div v-if="currentStep < totalSteps" class="text-center mt-4">
                        <button
                            type="button"
                            @click="skipOnboarding"
                            class="text-sm text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300 transition-colors"
                        >
                            Пропустить сейчас (можно заполнить позже)
                        </button>
                    </div>
                </form>
            </div>

            <!-- Welcome Message -->
            <div class="mt-6 text-center">
                <p class="text-sm text-slate-600 dark:text-slate-400">
                    Добро пожаловать в <span class="font-bold text-green-600 dark:text-green-400">Joozlet</span>! 👋
                </p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive, ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    user: Object,
    profile: Object,
});

const currentStep = ref(1);
const totalSteps = 5;
const loading = ref(false);

function parseGoals(goals) {
    if (!goals) return [];
    if (Array.isArray(goals)) return goals;
    try {
        const parsed = JSON.parse(goals);
        return Array.isArray(parsed) ? parsed : [goals];
    } catch {
        return typeof goals === 'string' ? [goals] : [];
    }
}

const form = reactive({
    age: props.profile?.age || null,
    height: props.profile?.height || null,
    weight: props.profile?.weight || null,
    gender: props.profile?.gender || '',
    goals: parseGoals(props.profile?.goals),
});

const genderOptions = [
    { value: 'male', label: 'Мужской', icon: 'male' },
    { value: 'female', label: 'Женский', icon: 'female' },
    { value: 'other', label: 'Другой', icon: 'transgender' },
];

const goalOptions = [
    { 
        value: 'Долголетие и здоровое старение', 
        label: 'Долголетие', 
        icon: 'favorite',
        description: 'Здоровое старение и профилактика возрастных изменений'
    },
    { 
        value: 'Повышение энергии и продуктивности', 
        label: 'Энергия', 
        icon: 'bolt',
        description: 'Больше энергии для работы и повседневных задач'
    },
    { 
        value: 'Улучшение когнитивных функций', 
        label: 'Когнитивные функции', 
        icon: 'psychology',
        description: 'Улучшение памяти, концентрации и ясности мышления'
    },
    { 
        value: 'Спорт и физическая форма', 
        label: 'Спорт', 
        icon: 'fitness_center',
        description: 'Повышение выносливости и спортивных результатов'
    },
    { 
        value: 'Укрепление иммунитета', 
        label: 'Иммунитет', 
        icon: 'shield',
        description: 'Защита организма и укрепление иммунной системы'
    },
    { 
        value: 'Управление стрессом', 
        label: 'Антистресс', 
        icon: 'self_improvement',
        description: 'Снижение стресса и улучшение эмоционального состояния'
    },
];

const stepInfo = [
    { title: 'Ваш возраст', description: 'Это поможет нам персонализировать рекомендации', icon: 'cake' },
    { title: 'Ваш рост', description: 'Для расчета индекса массы тела и рекомендаций', icon: 'height' },
    { title: 'Ваш вес', description: 'Для точных персонализированных рекомендаций', icon: 'monitor_weight' },
    { title: 'Ваш пол', description: 'Учитываем физиологические особенности', icon: 'person' },
    { title: 'Ваша цель', description: 'Что вы хотите улучшить в первую очередь?', icon: 'flag' },
];

const currentStepTitle = computed(() => stepInfo[currentStep.value - 1].title);
const currentStepDescription = computed(() => stepInfo[currentStep.value - 1].description);
const currentStepIcon = computed(() => stepInfo[currentStep.value - 1].icon);

const canProceed = computed(() => {
    switch (currentStep.value) {
        case 1:
            return form.age && form.age >= 10 && form.age <= 120;
        case 2:
            return form.height && form.height >= 100 && form.height <= 250;
        case 3:
            return form.weight && form.weight >= 30 && form.weight <= 300;
        case 4:
            return form.gender !== '';
        case 5:
            return form.goals.length > 0;
        default:
            return false;
    }
});

const handleNext = () => {
    if (!canProceed.value) return;

    if (currentStep.value < totalSteps) {
        currentStep.value++;
    } else {
        submitForm();
    }
};

const previousStep = () => {
    if (currentStep.value > 1) {
        currentStep.value--;
    }
};

const toggleGoal = (value) => {
    const idx = form.goals.indexOf(value);
    if (idx === -1) {
        form.goals.push(value);
    } else {
        form.goals.splice(idx, 1);
    }
};

const submitForm = () => {
    loading.value = true;
    const payload = {
        age: form.age,
        height: form.height,
        weight: form.weight,
        gender: form.gender,
        goals: form.goals.length ? JSON.stringify(form.goals) : '',
    };
    router.post('/onboarding/complete', payload, {
        onSuccess: () => {},
        onError: (errors) => {
            console.error('Ошибка при сохранении профиля:', errors);
            alert('Произошла ошибка при сохранении данных. Пожалуйста, попробуйте еще раз.');
        },
        onFinish: () => {
            loading.value = false;
        },
    });
};

const skipOnboarding = () => {
    if (confirm('Вы уверены, что хотите пропустить? Вы сможете заполнить профиль позже в настройках.')) {
        router.visit('/');
    }
};
</script>

<style scoped>
/* Smooth animations */
input:focus {
    transform: scale(1.02);
}

button:active {
    transform: scale(0.98);
}
</style>
