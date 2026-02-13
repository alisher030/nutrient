<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto h-[calc(100vh-120px)] sm:h-[calc(100vh-180px)] flex flex-col bg-white dark:bg-slate-800">
            <!-- Chat Header -->
            <div class="bg-white dark:bg-slate-800 p-3 sm:p-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                <div class="flex items-center gap-2 sm:gap-3">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="material-icons-outlined text-white text-lg sm:text-xl">chat</span>
                    </div>
                    <h1 class="text-sm sm:text-base font-semibold text-slate-900 dark:text-white">Joozlet AI</h1>
                </div>
                <button
                    @click="toggleMenu"
                    class="p-1.5 sm:p-1 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors touch-manipulation"
                >
                    <span class="material-icons-outlined text-slate-600 dark:text-slate-400 text-lg sm:text-xl">more_vert</span>
                </button>
            </div>

            <!-- AI Profile Info -->
            <div v-if="messages.length > 0" class="bg-white dark:bg-slate-800 px-3 sm:px-4 py-2 sm:py-3 border-b border-slate-100 dark:border-slate-700">
                <div class="flex items-center gap-2 sm:gap-3">
                    <div class="relative">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="material-icons-outlined text-white text-xs sm:text-sm">psychology</span>
                        </div>
                        <div class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 sm:w-3 sm:h-3 bg-green-500 border-2 border-white dark:border-slate-800 rounded-full"></div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-1.5 sm:gap-2">
                            <h2 class="text-xs sm:text-sm font-semibold text-slate-900 dark:text-white truncate">Нутрициолог ИИ</h2>
                            <span class="px-1 sm:px-1.5 py-0.5 bg-amber-100 text-amber-700 text-[9px] sm:text-[10px] font-bold rounded flex-shrink-0">PRO</span>
                        </div>
                        <p class="text-[10px] sm:text-xs text-green-600 dark:text-green-400 flex items-center gap-1">
                            <span class="w-1 h-1 sm:w-1.5 sm:h-1.5 bg-green-500 rounded-full"></span>
                            В сети
                        </p>
                    </div>
                </div>
            </div>

            <!-- Messages Container -->
            <div 
                ref="messagesContainer"
                class="flex-1 overflow-y-auto bg-slate-50 dark:bg-slate-900 p-3 sm:p-4 space-y-3 sm:space-y-4"
            >
                <!-- Welcome Message -->
                <div v-if="messages.length === 0" class="text-center py-8 sm:py-12 px-3 sm:px-4">
                    <div class="w-12 h-12 sm:w-16 sm:h-16 mx-auto bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mb-3 sm:mb-4">
                        <span class="material-icons-outlined text-white text-2xl sm:text-3xl">chat_bubble_outline</span>
                    </div>
                    <h2 class="text-base sm:text-lg font-semibold text-slate-900 dark:text-white mb-2">
                        Добро пожаловать! 👋
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mb-4 sm:mb-6 max-w-md mx-auto">
                        Я ваш персональный нутрициолог. Расскажите о своих целях, и я подберу добавки!
                    </p>
                    <div class="flex flex-col gap-2 max-w-sm mx-auto">
                        <button
                            v-for="suggestion in quickSuggestions"
                            :key="suggestion"
                            @click="sendMessage(suggestion)"
                            class="px-3 sm:px-4 py-2.5 sm:py-3 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-2xl text-xs sm:text-sm text-left border border-slate-200 dark:border-slate-700 transition-colors touch-manipulation min-h-[44px]"
                        >
                            {{ suggestion }}
                        </button>
                    </div>
                </div>

                <!-- Messages -->
                <div
                    v-for="message in messages"
                    :key="message.id"
                    class="flex gap-1.5 sm:gap-2"
                    :class="message.role === 'user' ? 'justify-end' : 'justify-start'"
                >
                    <!-- Audio Button for AI messages -->
                    <button
                        v-if="message.role === 'assistant'"
                        class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center text-blue-500 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-full transition-colors flex-shrink-0 mt-1 touch-manipulation"
                        @click="playAudio(message.id)"
                        title="Прослушать"
                    >
                        <span class="material-icons-outlined text-lg sm:text-xl">volume_up</span>
                    </button>

                    <!-- Message Bubble -->
                    <div
                        :class="[
                            'max-w-[85%] sm:max-w-[75%] rounded-2xl',
                            message.role === 'user' 
                                ? 'bg-blue-500 text-white px-3 py-2 sm:px-4 sm:py-3' 
                                : 'bg-white dark:bg-slate-800 text-slate-900 dark:text-white'
                        ]"
                    >
                        <div v-if="message.role === 'assistant'" class="p-3 sm:p-4">
                            <p class="text-xs sm:text-sm leading-relaxed whitespace-pre-wrap break-words">{{ message.content }}</p>
                            
                            <!-- Product Card if exists -->
                            <div v-if="message.product" class="mt-3 sm:mt-4 p-3 sm:p-4 bg-slate-50 dark:bg-slate-900 rounded-xl">
                                <div class="flex items-center gap-2 sm:gap-3 mb-2">
                                    <img 
                                        :src="message.product.image_url || 'https://via.placeholder.com/48'" 
                                        :alt="message.product.name"
                                        class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg object-cover flex-shrink-0"
                                    />
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-xs sm:text-sm font-semibold text-slate-900 dark:text-white truncate">{{ message.product.name }}</h3>
                                        <p class="text-[10px] sm:text-xs text-slate-500 dark:text-slate-400 uppercase">{{ message.product.form }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-sm sm:text-base font-bold text-blue-600 dark:text-blue-400">{{ formatPrice(message.product.price) }}</span>
                                    <button class="text-blue-500 hover:text-blue-600 text-sm font-medium flex-shrink-0">
                                        →
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- User Message -->
                        <div v-else>
                            <p class="text-xs sm:text-sm leading-relaxed whitespace-pre-wrap break-words">{{ message.content }}</p>
                        </div>
                    </div>

                    <!-- Avatar for user messages -->
                    <div
                        v-if="message.role === 'user'"
                        class="w-7 h-7 sm:w-8 sm:h-8 bg-orange-400 rounded-full flex items-center justify-center flex-shrink-0 mt-1"
                    >
                        <span class="material-icons-outlined text-white text-xs sm:text-sm">person</span>
                    </div>
                </div>

                <!-- Loading Indicator -->
                <div v-if="sending" class="flex gap-1.5 sm:gap-2 justify-start">
                    <button
                        class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center text-blue-500 rounded-full flex-shrink-0 opacity-0"
                        disabled
                    >
                        <span class="material-icons-outlined text-lg sm:text-xl">volume_up</span>
                    </button>
                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-3 sm:p-4 max-w-[85%] sm:max-w-[75%]">
                        <div class="flex gap-1 sm:gap-1.5">
                            <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0ms"></div>
                            <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 150ms"></div>
                            <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 300ms"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Input Area -->
            <form @submit.prevent="sendMessage()" class="bg-white dark:bg-slate-800 p-3 sm:p-4 border-t border-slate-200 dark:border-slate-700 safe-area-inset-bottom">
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Attach Button -->
                    <button
                        type="button"
                        class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-full transition-colors flex-shrink-0 touch-manipulation"
                        title="Прикрепить файл"
                    >
                        <span class="material-icons-outlined text-lg sm:text-xl">add_circle_outline</span>
                    </button>

                    <!-- Input Field -->
                    <input
                        v-model="newMessage"
                        type="text"
                        placeholder="Спросите ИИ о здоровье или БАДах..."
                        :disabled="sending"
                        class="flex-1 px-3 sm:px-4 py-2.5 sm:py-3 bg-slate-100 dark:bg-slate-700 border-none rounded-3xl text-xs sm:text-sm text-slate-900 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:ring-2 focus:ring-blue-500 focus:bg-white dark:focus:bg-slate-600 transition-all disabled:opacity-50"
                    />

                    <!-- Send Button -->
                    <button
                        type="submit"
                        :disabled="!newMessage.trim() || sending"
                        class="w-9 h-9 sm:w-11 sm:h-11 flex items-center justify-center bg-blue-500 hover:bg-blue-600 text-white rounded-full transition-all disabled:opacity-50 disabled:cursor-not-allowed flex-shrink-0 shadow-lg hover:shadow-xl touch-manipulation min-h-[36px] sm:min-h-[44px]"
                    >
                        <span class="material-icons-outlined text-lg sm:text-xl">send</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Pro Modal -->
        <ProModal v-model="showProModal" />
    </AppLayout>
</template>

<script setup>
import { ref, nextTick, onMounted, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProModal from '@/Components/ProModal.vue';

const props = defineProps({
    messages: {
        type: Array,
        default: () => [],
    },
    isPro: {
        type: Boolean,
        default: false,
    },
});

const newMessage = ref('');
const sending = ref(false);
const messagesContainer = ref(null);
const showProModal = ref(false);
const proModalShown = ref(false); // Чтобы показать только один раз

const quickSuggestions = [
    'Какие витамины для энергии?',
    'Как улучшить сон?',
    'Магний - для чего нужен?',
    'Помощь при стрессе',
    'Витамины для иммунитета',
];

// Watch for message count and show Pro modal after 3 user messages
watch(() => props.messages, (newMessages) => {
    if (proModalShown.value || props.isPro) return;
    
    const userMessages = newMessages.filter(msg => msg.role === 'user');
    
    // Show modal when user sends 3rd message
    if (userMessages.length >= 3) {
        setTimeout(() => {
            showProModal.value = true;
            proModalShown.value = true;
        }, 1000); // Show after 1 second delay
    }
}, { deep: true });

const sendMessage = (customMessage = null) => {
    const messageToSend = customMessage || newMessage.value;
    
    if (!messageToSend.trim() || sending.value) return;

    sending.value = true;
    const content = messageToSend;
    newMessage.value = '';

    router.post('/chat', { content }, {
        preserveScroll: true,
        onFinish: () => {
            sending.value = false;
            scrollToBottom();
        },
    });
};

const clearChat = () => {
    if (confirm('Удалить всю историю чата?')) {
        router.delete('/chat', {
            preserveScroll: true,
        });
    }
};

const scrollToBottom = () => {
    nextTick(() => {
        if (messagesContainer.value) {
            messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
        }
    });
};

const formatTime = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleTimeString('ru-RU', { 
        hour: '2-digit', 
        minute: '2-digit' 
    });
};

const formatPrice = (price) => {
    const numPrice = parseFloat(price);
    if (isNaN(numPrice)) return '—';
    
    // Remove decimals and format with thousand separators (spaces)
    const formatted = Math.round(numPrice).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
    return `${formatted} ₸`;
};

const playAudio = (messageId) => {
    // TODO: Implement text-to-speech
    console.log('Play audio for message:', messageId);
};

const toggleMenu = () => {
    const options = [
        'Очистить историю',
        'Настройки',
        'Помощь'
    ];
    
    // Simple menu toggle (you can implement a proper dropdown)
    const choice = confirm('Очистить историю чата?');
    if (choice) {
        clearChat();
    }
};

onMounted(() => {
    scrollToBottom();
});
</script>
