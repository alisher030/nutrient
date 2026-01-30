<template>
    <AppLayout>
        <div class="max-w-md mx-auto py-8">
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-lg p-8 border border-slate-100 dark:border-slate-700">
                <!-- Logo -->
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-primary mb-2">Вход в аккаунт</h1>
                    <p class="text-slate-600 dark:text-slate-400">Войдите, чтобы использовать все возможности</p>
                </div>

                <!-- Step 1: Phone Input -->
                <form v-if="!codeSent" @submit.prevent="sendCode" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Номер телефона
                        </label>
                        <input
                            v-model="form.phone"
                            v-maska
                            data-maska="+7 (###) ###-##-##"
                            type="tel"
                            placeholder="+7 (700) 123-45-67"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent"
                            required
                        />
                        <div v-if="errors.phone" class="mt-2 text-sm text-red-600">
                            {{ errors.phone }}
                        </div>
                    </div>

                    <button
                        type="submit"
                        :disabled="loading"
                        class="w-full bg-primary hover:bg-green-600 text-white font-semibold py-3 rounded-xl transition-colors disabled:opacity-50"
                    >
                        <span v-if="!loading">Получить код</span>
                        <span v-else>Отправка...</span>
                    </button>
                </form>

                <!-- Step 2: Code Verification -->
                <form v-else @submit.prevent="verifyCode" class="space-y-4">
                    <!-- Hidden phone field -->
                    <input type="hidden" v-model="form.phone" />
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                            Код из SMS
                        </label>
                        <input
                            v-model="form.code"
                            type="text"
                            maxlength="6"
                            placeholder="000000"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white text-center text-2xl tracking-widest focus:ring-2 focus:ring-primary focus:border-transparent"
                            required
                        />
                        <div v-if="errors.code" class="mt-2 text-sm text-red-600">
                            {{ errors.code }}
                        </div>
                    </div>

                    <div class="text-center text-sm text-slate-600 dark:text-slate-400">
                        Код отправлен на {{ $page.props.flash?.phone_formatted || form.phone }}
                        <button 
                            type="button" 
                            @click="resetForm" 
                            class="text-primary hover:underline ml-1"
                        >
                            Изменить
                        </button>
                    </div>

                    <button
                        type="submit"
                        :disabled="loading || form.code.length !== 6"
                        class="w-full bg-primary hover:bg-green-600 text-white font-semibold py-3 rounded-xl transition-colors disabled:opacity-50"
                    >
                        <span v-if="!loading">Войти</span>
                        <span v-else>Проверка...</span>
                    </button>

                    <button
                        type="button"
                        @click="sendCode"
                        :disabled="loading || countdown > 0"
                        class="w-full text-primary hover:underline text-sm disabled:opacity-50"
                    >
                        <span v-if="countdown > 0">Отправить повторно через {{ countdown }}с</span>
                        <span v-else>Отправить код повторно</span>
                    </button>
                </form>

                <!-- Success Message -->
                <div v-if="$page.props.flash?.message" class="mt-4 p-3 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-lg text-sm text-center">
                    {{ $page.props.flash.message }}
                </div>

                <!-- Test Code Display -->
                <div v-if="$page.props.flash?.test_code" class="mt-4 p-4 bg-blue-50 dark:bg-blue-900/30 border-2 border-blue-300 dark:border-blue-700 rounded-xl">
                    <div class="text-center">
                        <p class="text-xs font-semibold text-blue-700 dark:text-blue-300 mb-2">КОД ДЛЯ ВХОДА</p>
                        <p class="text-2xl font-bold text-blue-600 dark:text-blue-400 tracking-widest">
                            {{ $page.props.flash.test_code }}
                        </p>
                        <p class="text-xs text-blue-600 dark:text-blue-400 mt-2">Введите этот код для входа</p>
                    </div>
                </div>

                <!-- Info -->
                <p class="text-center text-xs text-slate-500 dark:text-slate-400 mt-6">
                    Входя в систему, вы соглашаетесь с 
                    <Link href="/terms" class="text-primary hover:text-primary/80 underline transition-colors">
                        условиями использования
                    </Link>
                </p>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const page = usePage();
const codeSent = ref(false);
const loading = ref(false);
const countdown = ref(0);

const form = reactive({
    phone: '',
    code: '',
});

const errors = computed(() => page.props.errors || {});

let countdownInterval = null;

const sendCode = () => {
    loading.value = true;
    
    router.post('/auth/send-code', { phone: form.phone }, {
        onSuccess: () => {
            codeSent.value = true;
            startCountdown();
        },
        onFinish: () => {
            loading.value = false;
        },
    });
};

const verifyCode = () => {
    loading.value = true;
    
    router.post('/auth/verify', form, {
        onFinish: () => {
            loading.value = false;
        },
    });
};

const resetForm = () => {
    codeSent.value = false;
    form.code = '';
    if (countdownInterval) {
        clearInterval(countdownInterval);
    }
};

const startCountdown = () => {
    countdown.value = 60;
    if (countdownInterval) {
        clearInterval(countdownInterval);
    }
    
    countdownInterval = setInterval(() => {
        countdown.value--;
        if (countdown.value <= 0) {
            clearInterval(countdownInterval);
        }
    }, 1000);
};
</script>
