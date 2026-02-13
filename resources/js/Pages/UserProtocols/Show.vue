<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto px-4 py-6">
            <!-- Back Button -->
            <Link 
                href="/protocols"
                class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-400 hover:text-primary mb-6 transition-colors"
            >
                <span class="material-icons-outlined">arrow_back</span>
                <span>Назад к каталогу</span>
            </Link>

            <!-- Protocol Header -->
            <div 
                class="bg-gradient-to-br rounded-3xl p-6 sm:p-8 text-white mb-6 shadow-xl"
                :style="`background: linear-gradient(135deg, ${protocol.gradient_from}, ${protocol.gradient_to})`"
            >
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <span class="material-icons-outlined text-3xl">{{ protocol.icon }}</span>
                    </div>
                    <div class="flex-1">
                        <h1 class="text-2xl sm:text-3xl font-bold mb-2">{{ protocol.title }}</h1>
                        <p v-if="protocol.description" class="text-white/90 text-lg">
                            {{ protocol.description }}
                        </p>
                    </div>
                </div>

                <!-- Stats -->
                <div class="flex flex-wrap gap-4 text-sm text-white/80">
                    <div class="flex items-center gap-2">
                        <span class="material-icons-outlined text-lg">inventory_2</span>
                        <span>{{ protocol.products.length }} продуктов</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-icons-outlined text-lg">calendar_today</span>
                        <span>Создан {{ protocol.created_at }}</span>
                    </div>
                </div>
            </div>

            <!-- Author Card -->
            <Link 
                :href="`/users/${protocol.user.id}`"
                class="block bg-white dark:bg-slate-800 rounded-2xl p-6 mb-6 hover:shadow-lg transition-all border border-slate-200 dark:border-slate-700"
            >
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-slate-200 dark:bg-slate-700 rounded-full flex items-center justify-center overflow-hidden flex-shrink-0">
                        <img
                            v-if="protocol.user.avatar"
                            :src="protocol.user.avatar"
                            :alt="protocol.user.name"
                            class="w-full h-full object-cover"
                        />
                        <span v-else class="material-icons-outlined text-slate-400 text-3xl">person</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                {{ protocol.user.name }}
                            </h3>
                            <span v-if="protocol.user.is_verified" class="material-icons-outlined text-primary text-sm">
                                verified
                            </span>
                        </div>
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            Автор протокола
                        </p>
                    </div>
                    <span class="material-icons-outlined text-slate-400">arrow_forward</span>
                </div>
            </Link>

            <!-- Products Section -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200 dark:border-slate-700">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                    <span class="material-icons-outlined text-primary">inventory_2</span>
                    Продукты в протоколе
                </h2>

                <div class="space-y-4">
                    <Link
                        v-for="product in protocol.products"
                        :key="product.id"
                        :href="`/products/${product.slug}`"
                        class="block bg-slate-50 dark:bg-slate-700 rounded-xl p-4 hover:bg-slate-100 dark:hover:bg-slate-600 transition-colors"
                    >
                        <div class="flex items-center gap-4">
                            <!-- Product Number -->
                            <div class="w-10 h-10 bg-primary text-white rounded-lg flex items-center justify-center font-bold flex-shrink-0">
                                {{ product.order + 1 }}
                            </div>

                            <!-- Product Image -->
                            <div class="w-16 h-16 bg-white dark:bg-slate-600 rounded-lg flex items-center justify-center overflow-hidden flex-shrink-0">
                                <img
                                    v-if="product.image_url"
                                    :src="product.image_url"
                                    :alt="product.name"
                                    class="w-full h-full object-cover"
                                />
                                <span v-else class="material-icons-outlined text-slate-400">inventory_2</span>
                            </div>

                            <!-- Product Info -->
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-slate-900 dark:text-white mb-1 truncate">
                                    {{ product.name }}
                                </h3>
                                <div class="flex flex-wrap gap-2 text-xs">
                                    <span 
                                        v-for="category in product.categories"
                                        :key="category.id"
                                        class="px-2 py-1 bg-slate-200 dark:bg-slate-600 text-slate-700 dark:text-slate-300 rounded-lg"
                                    >
                                        {{ category.name }}
                                    </span>
                                </div>
                            </div>

                            <!-- Product Price & Rating -->
                            <div class="text-right flex-shrink-0">
                                <div class="text-lg font-bold text-primary mb-1">
                                    {{ formatPrice(product.price) }} ₸
                                </div>
                                <div class="flex items-center gap-1 text-xs text-slate-600 dark:text-slate-400">
                                    <span class="material-icons-outlined text-sm text-amber-500">star</span>
                                    <span>{{ product.rating }}</span>
                                    <span class="text-slate-400">({{ product.reviews_count }})</span>
                                </div>
                            </div>
                        </div>
                    </Link>
                </div>

                <!-- Total Price -->
                <div class="mt-6 pt-4 border-t border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-semibold text-slate-900 dark:text-white">
                            Общая стоимость:
                        </span>
                        <span class="text-2xl font-bold text-primary">
                            {{ totalPrice }} ₸
                        </span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 flex gap-3">
                    <button
                        @click="addAllToFavorites"
                        class="flex-1 bg-primary hover:bg-green-600 text-white py-3 rounded-xl font-semibold transition-colors flex items-center justify-center gap-2"
                    >
                        <span class="material-icons-outlined">favorite_border</span>
                        <span>Добавить все в план</span>
                    </button>
                    <button
                        @click="shareProtocol"
                        class="px-6 py-3 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 rounded-xl font-semibold transition-colors flex items-center justify-center gap-2"
                    >
                        <span class="material-icons-outlined">share</span>
                    </button>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200 dark:border-slate-700 mt-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <span class="material-icons-outlined text-primary">rate_review</span>
                            Отзывы о протоколе
                            <span v-if="reviews.length > 0" class="text-slate-500 text-base">({{ reviews.length }})</span>
                        </h2>
                        <div v-if="protocol.reviews_count > 0" class="flex items-center gap-2 mt-2">
                            <div class="flex items-center gap-1">
                                <span 
                                    v-for="star in 5" 
                                    :key="star"
                                    class="material-icons text-base"
                                    :class="star <= Math.round(protocol.average_rating) ? 'text-yellow-400' : 'text-slate-300 dark:text-slate-600'"
                                >
                                    star
                                </span>
                            </div>
                            <span class="text-lg font-semibold text-slate-900 dark:text-white">
                                {{ protocol.average_rating }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Write Review Form -->
                <div v-if="$page.props.auth?.user && !userHasReviewed" class="mb-6 p-4 bg-slate-50 dark:bg-slate-900 rounded-xl">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-4">Оставить отзыв</h3>
                    <form @submit.prevent="submitReview">
                        <!-- Rating -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Ваша оценка
                            </label>
                            <div class="flex gap-2">
                                <button
                                    v-for="star in 5"
                                    :key="star"
                                    type="button"
                                    @click="reviewForm.rating = star"
                                    class="focus:outline-none transition-transform hover:scale-110"
                                >
                                    <span 
                                        class="material-icons text-3xl"
                                        :class="star <= reviewForm.rating ? 'text-yellow-400' : 'text-slate-300 dark:text-slate-600'"
                                    >
                                        {{ star <= reviewForm.rating ? 'star' : 'star_border' }}
                                    </span>
                                </button>
                            </div>
                        </div>

                        <!-- Comment -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                Ваш отзыв (минимум 10 символов)
                            </label>
                            <textarea
                                v-model="reviewForm.comment"
                                rows="4"
                                class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-xl text-slate-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-transparent resize-none"
                                placeholder="Поделитесь своим мнением о протоколе..."
                                required
                                minlength="10"
                                maxlength="1000"
                            ></textarea>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                {{ reviewForm.comment.length }}/1000 символов
                            </p>
                        </div>

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            :disabled="!reviewForm.rating || reviewForm.comment.length < 10 || reviewLoading"
                            class="w-full py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ reviewLoading ? 'Отправка...' : 'Отправить отзыв' }}
                        </button>
                    </form>
                </div>

                <!-- Login prompt -->
                <div v-else-if="!$page.props.auth?.user" class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-200 dark:border-blue-800">
                    <p class="text-sm text-blue-800 dark:text-blue-200 mb-3">
                        Войдите, чтобы оставить отзыв
                    </p>
                    <Link
                        href="/login"
                        class="inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium text-sm transition-colors"
                    >
                        Войти
                    </Link>
                </div>

                <!-- Already reviewed message -->
                <div v-else-if="userHasReviewed" class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 rounded-xl border border-green-200 dark:border-green-800">
                    <p class="text-sm text-green-800 dark:text-green-200">
                        ✓ Вы уже оставили отзыв на этот протокол
                    </p>
                </div>

                <!-- Reviews List -->
                <div v-if="reviews.length > 0" class="space-y-4">
                    <div 
                        v-for="review in reviews"
                        :key="review.id"
                        class="p-4 bg-slate-50 dark:bg-slate-900 rounded-xl"
                    >
                        <!-- Review Header -->
                        <div class="flex items-center gap-3 mb-3">
                            <!-- User Avatar -->
                            <Link 
                                :href="`/profile/${review.user.id}`"
                                class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center overflow-hidden flex-shrink-0 hover:opacity-80 transition-opacity"
                            >
                                <img
                                    v-if="review.user.avatar"
                                    :src="review.user.avatar"
                                    :alt="review.user.name"
                                    class="w-full h-full object-cover"
                                />
                                <span v-else class="material-icons-outlined text-white text-xl">person</span>
                            </Link>
                            <div>
                                <div class="flex items-center gap-2">
                                    <Link 
                                        :href="`/profile/${review.user.id}`"
                                        class="font-semibold text-slate-900 dark:text-white hover:text-primary dark:hover:text-primary transition-colors"
                                    >
                                        {{ review.user.name }}
                                    </Link>
                                    <span 
                                        v-if="review.user.is_verified"
                                        class="material-icons text-blue-500 text-sm"
                                        title="Верифицированный пользователь"
                                    >
                                        verified
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ review.created_at_human }}
                                </p>
                            </div>
                        </div>

                        <!-- Rating Stars -->
                        <div class="flex items-center gap-1 mb-2">
                            <span 
                                v-for="star in 5"
                                :key="star"
                                class="material-icons text-base"
                                :class="star <= review.rating ? 'text-yellow-400' : 'text-slate-300 dark:text-slate-600'"
                            >
                                star
                            </span>
                        </div>

                        <!-- Review Comment -->
                        <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
                            {{ review.comment }}
                        </p>
                    </div>
                </div>

                <!-- No reviews message -->
                <div v-else class="text-center py-8">
                    <span class="material-icons-outlined text-slate-300 dark:text-slate-600 text-5xl mb-3">rate_review</span>
                    <p class="text-slate-500 dark:text-slate-400">
                        Пока нет отзывов. Будьте первым!
                    </p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed, reactive, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    protocol: Object,
    reviews: Array,
    userHasReviewed: Boolean,
});

// Format price: remove .00 and add thousands separator
const formatPrice = (price) => {
    const numPrice = parseFloat(price || 0);
    const intPrice = Math.round(numPrice); // Remove decimals
    return intPrice.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' '); // Add space separator
};

const totalPrice = computed(() => {
    const total = props.protocol.products.reduce((sum, product) => sum + parseFloat(product.price || 0), 0);
    return formatPrice(total);
});

const reviewLoading = ref(false);
const reviewForm = reactive({
    rating: 0,
    comment: '',
});

const submitReview = () => {
    if (!reviewForm.rating || reviewForm.comment.length < 10) {
        return;
    }
    
    reviewLoading.value = true;
    
    router.post(`/user-protocols/${props.protocol.id}/reviews`, {
        rating: reviewForm.rating,
        comment: reviewForm.comment,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            reviewForm.rating = 0;
            reviewForm.comment = '';
        },
        onFinish: () => {
            reviewLoading.value = false;
        },
    });
};

const addAllToFavorites = () => {
    const productIds = props.protocol.products.map(product => product.id);
    
    router.post('/favorites/bulk', {
        product_ids: productIds
    }, {
        preserveScroll: true,
        onSuccess: () => {
            // Success message will be shown via flash message
        },
        onError: (errors) => {
            console.error('Ошибка при добавлении товаров:', errors);
            alert('Произошла ошибка при добавлении товаров');
        }
    });
};

const shareProtocol = async () => {
    const shareUrl = window.location.href;
    const shareData = {
        title: props.protocol.title,
        text: props.protocol.description || 'Протокол добавок',
        url: shareUrl,
    };

    if (navigator.share) {
        try {
            await navigator.share(shareData);
        } catch (err) {
            if (err.name !== 'AbortError') {
                console.error('Ошибка при попытке поделиться:', err);
            }
        }
    } else {
        try {
            await navigator.clipboard.writeText(shareUrl);
            alert('Ссылка скопирована в буфер обмена!');
        } catch (err) {
            console.error('Ошибка при копировании ссылки:', err);
            prompt('Скопируйте ссылку:', shareUrl);
        }
    }
};
</script>
