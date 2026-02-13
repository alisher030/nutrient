<template>
    <AppLayout>
        <!-- Back Button -->
        <button 
            type="button"
            @click="goBack" 
            class="flex items-center gap-2 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition mb-4"
        >
            <span class="material-icons-outlined text-xl">arrow_back</span>
            <span class="text-sm font-medium">Назад</span>
        </button>

        <!-- Product Image -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-4 sm:p-6 md:p-8 mb-6 border border-slate-100 dark:border-slate-700">
            <div class="aspect-square w-full bg-slate-50 dark:bg-slate-900 rounded-2xl flex items-center justify-center overflow-hidden">
                <img 
                    :src="product.image_url" 
                    :alt="product.name"
                    class="w-full h-full object-contain mix-blend-multiply dark:mix-blend-normal"
                />
            </div>
        </div>

        <!-- Product Info -->
        <div class="space-y-4">
            <!-- Research Badge -->
            <div class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-full text-xs sm:text-sm font-bold">
                <span class="material-icons-outlined text-sm sm:text-base">verified</span>
                {{ product.research_count }} ИССЛЕДОВАНИЙ
            </div>

            <!-- Product Name -->
            <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-slate-900 dark:text-white leading-tight">
                {{ product.name }}
            </h1>

            <!-- Form & Capsules -->
            <div class="flex flex-wrap items-center gap-3 text-slate-600 dark:text-slate-400">
                <div v-if="product.form" class="flex items-center gap-2">
                    <span class="material-icons-outlined text-sm">medication</span>
                    <span class="text-sm">{{ product.form }}</span>
                </div>
                <div v-if="product.capsules_count" class="flex items-center gap-2">
                    <span class="material-icons-outlined text-sm">inventory_2</span>
                    <span class="text-sm">{{ product.capsules_count }} капсул в упаковке</span>
                </div>
            </div>

            <!-- Rating -->
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-1">
                    <span 
                        v-for="star in 5" 
                        :key="star"
                        class="material-icons text-xl"
                        :class="star <= Math.round(product.rating) ? 'text-yellow-400' : 'text-slate-300 dark:text-slate-600'"
                    >
                        star
                    </span>
                </div>
                <span class="text-lg font-semibold text-slate-900 dark:text-white">
                    {{ product.rating }}
                </span>
                <span class="text-sm text-slate-500 dark:text-slate-400">
                    ({{ product.reviews_count }} отзывов)
                </span>
            </div>

            <!-- Price -->
            <div class="bg-primary/10 dark:bg-primary/20 rounded-2xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-1">Цена</p>
                        <p class="text-3xl font-bold text-primary whitespace-nowrap">
                            {{ formatPrice(product.price) }}
                        </p>
                    </div>
                    <button 
                        v-if="!$page.props.auth?.user"
                        @click="goToLogin"
                        class="px-6 py-3 bg-primary text-white rounded-xl font-bold hover:bg-green-600 transition-colors"
                    >
                        Войти
                    </button>
                    <button 
                        v-else
                        @click="toggleFavorite"
                        :disabled="loading"
                        class="px-6 py-3 rounded-xl font-bold transition-all flex items-center gap-2"
                        :class="isInFavorites 
                            ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 hover:bg-green-200' 
                            : 'bg-primary text-white hover:bg-green-600'"
                    >
                        <span class="material-icons-outlined">{{ isInFavorites ? 'check_circle' : 'add_circle' }}</span>
                        <span>{{ isInFavorites ? 'В плане' : 'Добавить в план' }}</span>
                    </button>
                </div>
            </div>

            <!-- Categories -->
            <div v-if="product.categories && product.categories.length > 0" class="flex flex-wrap gap-2">
                <span 
                    v-for="category in product.categories" 
                    :key="category.id"
                    class="px-3 py-1.5 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-lg text-sm font-medium"
                >
                    {{ category.name }}
                </span>
            </div>

            <!-- Description -->
            <div v-if="product.description" class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Описание</h2>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed whitespace-pre-line">
                    {{ product.description }}
                </p>
            </div>

            <!-- Research Section -->
            <div class="bg-blue-50 dark:bg-blue-900/10 rounded-3xl p-6 border border-blue-100 dark:border-blue-900/30">
                <div class="flex items-start gap-4">
                    <div class="bg-white dark:bg-slate-800 w-12 h-12 rounded-2xl flex items-center justify-center shadow-sm shrink-0">
                        <span class="material-icons-outlined text-blue-600 dark:text-blue-400">science</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-slate-800 dark:text-slate-100 mb-2">
                            Научная база
                        </h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            Этот продукт подтвержден {{ product.research_count }} научными исследованиями. 
                            Все добавки в нашем каталоге проверены клинической командой Joozlet и сопоставлены 
                            с рецензируемыми медицинскими журналами.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Quality Section -->
            <div class="bg-emerald-50 dark:bg-emerald-900/10 rounded-3xl p-6 border border-emerald-100 dark:border-emerald-900/30">
                <div class="flex items-start gap-4">
                    <div class="bg-white dark:bg-slate-800 w-12 h-12 rounded-2xl flex items-center justify-center shadow-sm shrink-0">
                        <span class="material-icons-outlined text-emerald-600 dark:text-emerald-400">verified_user</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-slate-800 dark:text-slate-100 mb-2">
                            Гарантия качества
                        </h3>
                        <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                            <li class="flex items-center gap-2">
                                <span class="material-icons-outlined text-xs text-emerald-600">check_circle</span>
                                Сертифицированный продукт
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-icons-outlined text-xs text-emerald-600">check_circle</span>
                                Проверенный состав
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-icons-outlined text-xs text-emerald-600">check_circle</span>
                                Подтвержденная эффективность
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Nutrients Section -->
            <div v-if="product.nutrients && product.nutrients.length > 0" class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Нутриенты</h2>
                <div class="flex flex-wrap gap-3">
                    <div 
                        v-for="nutrient in product.nutrients" 
                        :key="nutrient.id"
                        class="flex items-center gap-2 px-4 py-2 bg-slate-50 dark:bg-slate-900 rounded-xl"
                    >
                        <span 
                            class="material-icons-outlined text-base" 
                            :style="{ color: nutrient.color }"
                        >
                            {{ nutrient.icon }}
                        </span>
                        <span class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            {{ nutrient.name }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Protocols Section -->
            <div v-if="protocols && protocols.length > 0" class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">
                        Протоколы с этим товаром
                    </h2>
                    <Link 
                        href="/protocols"
                        class="text-sm text-primary hover:text-green-600 font-medium flex items-center gap-1"
                    >
                        Все протоколы
                        <span class="material-icons-outlined text-base">arrow_forward</span>
                    </Link>
                </div>
                <div class="space-y-3">
                    <Link
                        v-for="protocol in protocols"
                        :key="protocol.id"
                        :href="`/protocols/${protocol.id}`"
                        class="block p-4 rounded-2xl transition-all hover:shadow-lg"
                        :style="{
                            background: `linear-gradient(135deg, ${protocol.gradient_from}, ${protocol.gradient_to})`
                        }"
                    >
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="material-icons-outlined text-white text-2xl">
                                    {{ protocol.icon }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-3 mb-1">
                                    <h3 class="text-lg font-bold text-white">
                                        {{ protocol.title }}
                                    </h3>
                                    <span class="text-xs text-white/80 bg-white/20 px-2 py-1 rounded-lg whitespace-nowrap">
                                        {{ protocol.products_count }} товаров
                                    </span>
                                </div>
                                <p v-if="protocol.subtitle" class="text-sm text-white/90 mb-1">
                                    {{ protocol.subtitle }}
                                </p>
                                <p v-if="protocol.description" class="text-xs text-white/70 line-clamp-2">
                                    {{ protocol.description }}
                                </p>
                            </div>
                        </div>
                    </Link>
                </div>
            </div>

            <!-- Synergies Section -->
            <div v-if="synergies && synergies.length > 0" class="bg-emerald-50 dark:bg-emerald-900/10 rounded-3xl p-6 border border-emerald-100 dark:border-emerald-900/30">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                    <span class="material-icons-outlined text-emerald-600 dark:text-emerald-400">link</span>
                    Синергии с другими продуктами
                </h2>
                <div class="space-y-3">
                    <div
                        v-for="synergy in synergies"
                        :key="synergy.id"
                        class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-emerald-200 dark:border-emerald-900/50"
                    >
                        <div class="flex items-start gap-3">
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <span class="material-icons-outlined text-emerald-600 dark:text-emerald-400">
                                    add
                                </span>
                            </div>
                            <div class="flex-1">
                                <Link
                                    v-if="synergy.synergy_product_slug"
                                    :href="`/products/${synergy.synergy_product_slug}`"
                                    class="font-semibold text-lg text-primary hover:text-green-600 transition-colors"
                                >
                                    {{ synergy.synergy_product_name }}
                                </Link>
                                <p class="text-sm text-slate-700 dark:text-slate-300 mt-2">
                                    {{ synergy.description }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Text synergies (if no structured synergies) -->
            <div v-else-if="product.synergies" class="bg-emerald-50 dark:bg-emerald-900/10 rounded-3xl p-6 border border-emerald-100 dark:border-emerald-900/30">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                    <span class="material-icons-outlined text-emerald-600 dark:text-emerald-400">link</span>
                    Синергии с другими продуктами
                </h2>
                <div class="prose dark:prose-invert max-w-none text-sm text-slate-700 dark:text-slate-300 whitespace-pre-line">
                    {{ product.synergies }}
                </div>
            </div>

            <!-- Sources Section -->
            <div v-if="sources && sources.length > 0" class="bg-blue-50 dark:bg-blue-900/10 rounded-3xl p-6 border border-blue-100 dark:border-blue-900/30">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                    <span class="material-icons-outlined text-blue-600 dark:text-blue-400">science</span>
                    Научные источники
                </h2>
                <div class="space-y-3">
                    <a
                        v-for="source in sources"
                        :key="source.id"
                        :href="source.url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="block bg-white dark:bg-slate-800 rounded-2xl p-4 border border-blue-200 dark:border-blue-900/50 hover:shadow-md transition-all group"
                    >
                        <div class="flex items-start gap-3">
                            <span class="material-icons-outlined text-blue-600 dark:text-blue-400 group-hover:text-blue-700 dark:group-hover:text-blue-300 transition-colors">
                                open_in_new
                            </span>
                            <div class="flex-1">
                                <p class="font-semibold text-slate-900 dark:text-white mb-1 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                    {{ source.title }}
                                </p>
                                <p v-if="source.description" class="text-sm text-slate-600 dark:text-slate-400 mb-2">
                                    {{ source.description }}
                                </p>
                                <p class="text-xs text-blue-600 dark:text-blue-400 truncate">
                                    {{ source.url }}
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">
                        Отзывы {{ reviews.length > 0 ? `(${reviews.length})` : '' }}
                    </h2>
                </div>

                <!-- Write Review Form (only if authenticated and hasn't reviewed yet) -->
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
                                placeholder="Поделитесь своим опытом использования..."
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

                <!-- Login prompt if not authenticated -->
                <div v-else-if="!$page.props.auth?.user" class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-200 dark:border-blue-800">
                    <p class="text-sm text-blue-800 dark:text-blue-200 mb-3">
                        Войдите, чтобы оставить отзыв
                    </p>
                    <button
                        @click="goToLogin"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium text-sm transition-colors"
                    >
                        Войти
                    </button>
                </div>

                <!-- Already reviewed message -->
                <div v-else-if="userHasReviewed" class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 rounded-xl border border-green-200 dark:border-green-800">
                    <p class="text-sm text-green-800 dark:text-green-200">
                        ✓ Вы уже оставили отзыв на этот товар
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
                                    <span 
                                        v-if="review.is_verified_purchase"
                                        class="text-xs px-2 py-0.5 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-full font-medium"
                                    >
                                        Подтвержденная покупка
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

            <!-- Related Products -->
            <div v-if="relatedProducts && relatedProducts.length > 0" class="mt-8">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4">Похожие товары</h2>
                <div class="grid grid-cols-2 gap-4">
                    <ProductCard 
                        v-for="relatedProduct in relatedProducts" 
                        :key="relatedProduct.id"
                        :product="relatedProduct"
                    />
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed, ref, reactive } from 'vue';
import { router, usePage, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ProductCard from '@/Components/ProductCard.vue';

const page = usePage();

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    relatedProducts: {
        type: Array,
        default: () => [],
    },
    protocols: {
        type: Array,
        default: () => [],
    },
    reviews: {
        type: Array,
        default: () => [],
    },
    userHasReviewed: {
        type: Boolean,
        default: false,
    },
    sources: {
        type: Array,
        default: () => [],
    },
    synergies: {
        type: Array,
        default: () => [],
    },
});

const loading = ref(false);
const reviewLoading = ref(false);

const reviewForm = reactive({
    rating: 0,
    comment: '',
});

const userFavorites = computed(() => page.props.userFavorites || []);

const isInFavorites = computed(() => {
    return userFavorites.value.includes(props.product.id);
});

const formatPrice = (price) => {
    const numPrice = parseFloat(price);
    if (isNaN(numPrice)) return '—';
    
    // Remove decimals and format with thousand separators (spaces)
    const formatted = Math.round(numPrice).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
    return `${formatted} ₸`;
};

const toggleFavorite = () => {
    if (loading.value) return;
    
    loading.value = true;
    
    router.post(`/favorites/${props.product.id}`, {}, {
        preserveScroll: true,
        onFinish: () => {
            loading.value = false;
        },
    });
};

const submitReview = () => {
    if (reviewLoading.value || !reviewForm.rating || reviewForm.comment.length < 10) return;
    
    reviewLoading.value = true;
    
    router.post(`/products/${props.product.id}/reviews`, {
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

const goToLogin = () => {
    router.visit('/login');
};

const goBack = () => {
    try {
        // Предпочтительно: переход по referrer того же сайта через Inertia
        if (typeof document !== 'undefined' && document.referrer) {
            const refUrl = new URL(document.referrer);
            if (refUrl.origin === window.location.origin) {
                const path = refUrl.pathname + refUrl.search;
                if (path && path !== window.location.pathname) {
                    router.visit(path);
                    return;
                }
            }
        }
        // Иначе — браузерная история (не используем $router — в Inertia его нет)
        const history = typeof window !== 'undefined' ? window.history : null;
        if (history && history.length > 1) {
            history.back();
        } else {
            router.visit('/catalog');
        }
    } catch (_) {
        router.visit('/catalog');
    }
};
</script>
