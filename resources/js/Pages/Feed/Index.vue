<template>
    <AppLayout>
        <div class="max-w-3xl mx-auto px-4 py-6">
            <!-- Create Post (only for nutritionists) -->
            <div v-if="$page.props.auth?.user?.role === 'nutritionist'" class="bg-white dark:bg-slate-800 rounded-2xl p-6 mb-6">
                <form @submit.prevent="createPost" class="space-y-4">
                    <textarea
                        v-model="newPost.content"
                        placeholder="Поделитесь своими знаниями о питании..."
                        class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent resize-none"
                        rows="4"
                    ></textarea>
                    <button
                        type="submit"
                        :disabled="!newPost.content.trim()"
                        class="w-full bg-primary hover:bg-green-600 text-white py-3 rounded-xl font-medium transition-colors disabled:opacity-50"
                    >
                        Опубликовать
                    </button>
                </form>
            </div>

            <!-- Posts Feed -->
            <div class="space-y-6">
                <div
                    v-for="post in posts.data"
                    :key="post.id"
                    class="bg-white dark:bg-slate-800 rounded-2xl p-6"
                >
                    <!-- Post Header -->
                    <Link 
                        :href="`/users/${post.user?.id}`"
                        class="flex items-start gap-3 mb-4 hover:bg-slate-50 dark:hover:bg-slate-700/50 -mx-2 px-2 py-2 rounded-xl transition-colors"
                    >
                        <div class="w-12 h-12 bg-slate-200 dark:bg-slate-700 rounded-full flex items-center justify-center flex-shrink-0 overflow-hidden">
                            <img
                                v-if="post.user?.avatar"
                                :src="post.user.avatar"
                                :alt="post.user.name"
                                class="w-full h-full object-cover"
                            />
                            <span v-else class="material-icons-outlined text-slate-400">person</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <h3 class="font-semibold text-black dark:text-white">{{ post.user?.name }}</h3>
                                <span 
                                    v-if="post.user?.is_verified" 
                                    class="material-icons-outlined text-primary text-sm"
                                    title="Верифицированный специалист"
                                >
                                    verified
                                </span>
                            </div>
                            <p class="text-sm text-black dark:text-white">{{ formatDate(post.created_at) }}</p>
                        </div>
                    </Link>

                    <!-- Post Title -->
                    <h2 v-if="post.title" class="text-xl font-bold text-black dark:text-white mb-2">{{ post.title }}</h2>

                    <!-- Post Content -->
                    <p class="text-black dark:text-white mb-4 whitespace-pre-wrap">{{ post.content }}</p>

                    <!-- Post Image -->
                    <img
                        v-if="post.image"
                        :src="post.image"
                        :alt="post.title"
                        class="w-full rounded-xl mb-4"
                    />

                    <!-- Post Actions -->
                    <div class="flex items-center gap-6 text-slate-600 dark:text-slate-400 text-sm mb-4">
                        <button 
                            @click="toggleLike(post.id)"
                            :disabled="!$page.props.auth?.user"
                            :class="[
                                'flex items-center gap-2 transition-colors',
                                post.is_liked 
                                    ? 'text-red-500 hover:text-red-600' 
                                    : 'hover:text-primary',
                                !$page.props.auth?.user && 'opacity-50 cursor-not-allowed'
                            ]"
                        >
                            <span class="material-icons-outlined">{{ post.is_liked ? 'favorite' : 'favorite_border' }}</span>
                            <span>{{ post.likes_count }}</span>
                        </button>
                        <button 
                            @click="toggleComments(post.id)"
                            :class="[
                                'flex items-center gap-2 transition-colors',
                                showComments[post.id] ? 'text-primary' : 'hover:text-primary'
                            ]"
                        >
                            <span class="material-icons-outlined">comment</span>
                            <span>{{ post.comments_count }}</span>
                        </button>
                        <button 
                            @click="sharePost(post)"
                            class="flex items-center gap-2 hover:text-primary transition-colors"
                        >
                            <span class="material-icons-outlined">share</span>
                        </button>
                    </div>

                    <!-- Comments -->
                    <div v-if="showComments[post.id] && post.comments?.length > 0" class="border-t border-slate-200 dark:border-slate-700 pt-4 space-y-3">
                        <div
                            v-for="comment in post.comments"
                            :key="comment.id"
                            class="flex gap-3"
                        >
                            <Link 
                                :href="`/users/${comment.user?.id}`"
                                class="w-8 h-8 bg-slate-200 dark:bg-slate-700 rounded-full flex items-center justify-center flex-shrink-0 overflow-hidden hover:ring-2 hover:ring-primary transition-all"
                            >
                                <img
                                    v-if="comment.user?.avatar"
                                    :src="comment.user.avatar"
                                    :alt="comment.user.name"
                                    class="w-full h-full object-cover"
                                />
                                <span v-else class="material-icons-outlined text-slate-400 text-sm">person</span>
                            </Link>
                            <div class="flex-1">
                                <div class="bg-slate-100 dark:bg-slate-700 rounded-2xl px-4 py-2">
                                    <Link 
                                        :href="`/users/${comment.user?.id}`"
                                        class="font-semibold text-sm text-black dark:text-white hover:text-primary transition-colors"
                                    >
                                        {{ comment.user?.name }}
                                    </Link>
                                    <p class="text-black dark:text-white text-sm">{{ comment.content }}</p>
                                </div>
                                <p class="text-xs text-black dark:text-white mt-1 ml-4">{{ formatDate(comment.created_at) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Add Comment -->
                    <div v-if="showComments[post.id]" class="mt-4">
                        <form v-if="$page.props.auth?.user" @submit.prevent="addComment(post.id)" class="flex gap-2">
                            <input
                                v-model="commentForms[post.id]"
                                type="text"
                                placeholder="Написать комментарий..."
                                class="flex-1 px-4 py-2 border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-black dark:text-white rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent"
                            />
                            <button
                                type="submit"
                                :disabled="!commentForms[post.id]?.trim()"
                                class="px-6 py-2 bg-primary hover:bg-green-600 text-white rounded-xl font-medium transition-colors disabled:opacity-50"
                            >
                                Отправить
                            </button>
                        </form>
                        
                        <!-- Login to Comment -->
                        <Link 
                            v-else
                            href="/login"
                            class="block text-center px-4 py-3 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-black dark:text-white rounded-xl font-medium transition-colors"
                        >
                            Войдите, чтобы оставить комментарий
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="posts.last_page > 1" class="mt-8 flex justify-center gap-1.5 sm:gap-2 overflow-x-auto no-scrollbar pb-2">
                <template v-for="page in visiblePages" :key="page">
                    <Link
                        v-if="page !== '...'"
                        :href="`/feed?page=${page}`"
                        :class="posts.current_page === page ? 'bg-primary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300'"
                        class="px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition-colors min-w-[36px] sm:min-w-[auto] text-center flex items-center justify-center"
                    >
                        {{ page }}
                    </Link>
                    <span
                        v-else
                        class="px-2 text-slate-400 dark:text-slate-500 text-xs sm:text-sm"
                    >
                        {{ page }}
                    </span>
                </template>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { reactive, ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    posts: Object,
});

const visiblePages = computed(() => {
    const current = props.posts.current_page;
    const total = props.posts.last_page;
    
    // На мобильных показываем максимум 5 страниц (текущая + по 2 с каждой стороны)
    // На десктопе показываем все страницы
    if (total <= 7) {
        // Если страниц мало, показываем все
        return Array.from({ length: total }, (_, i) => i + 1);
    }
    
    // На мобильных показываем только текущую и соседние
    const pages = [];
    const start = Math.max(1, current - 2);
    const end = Math.min(total, current + 2);
    
    for (let i = start; i <= end; i++) {
        pages.push(i);
    }
    
    // Добавляем первую и последнюю страницу если их нет
    if (start > 1) {
        pages.unshift(1);
        if (start > 2) pages.splice(1, 0, '...');
    }
    if (end < total) {
        if (end < total - 1) pages.push('...');
        pages.push(total);
    }
    
    return pages;
});

const newPost = reactive({
    content: '',
});

const commentForms = ref({});
const showComments = ref({});

const toggleComments = (postId) => {
    showComments.value[postId] = !showComments.value[postId];
};

const createPost = () => {
    router.post('/feed/posts', newPost, {
        preserveScroll: true,
        onSuccess: () => {
            newPost.content = '';
        },
    });
};

const addComment = (postId) => {
    router.post(`/feed/posts/${postId}/comments`, {
        content: commentForms.value[postId],
    }, {
        preserveScroll: true,
        onSuccess: () => {
            commentForms.value[postId] = '';
        },
    });
};

const formatDate = (date) => {
    const d = new Date(date);
    const now = new Date();
    const diff = Math.floor((now - d) / 1000);

    if (diff < 60) return 'только что';
    if (diff < 3600) return `${Math.floor(diff / 60)} мин назад`;
    if (diff < 86400) return `${Math.floor(diff / 3600)} ч назад`;
    if (diff < 604800) return `${Math.floor(diff / 86400)} д назад`;

    return d.toLocaleDateString('ru-RU');
};

const toggleLike = (postId) => {
    router.post(`/feed/posts/${postId}/like`, {}, {
        preserveScroll: true,
    });
};

const sharePost = async (post) => {
    const shareUrl = `${window.location.origin}/feed?post=${post.id}`;
    const shareData = {
        title: post.title || 'Пост в Joozlet',
        text: post.content.substring(0, 100) + '...',
        url: shareUrl,
    };

    // Проверяем поддержку Web Share API
    if (navigator.share) {
        try {
            await navigator.share(shareData);
        } catch (err) {
            if (err.name !== 'AbortError') {
                console.error('Ошибка при попытке поделиться:', err);
            }
        }
    } else {
        // Fallback: копируем ссылку в буфер обмена
        try {
            await navigator.clipboard.writeText(shareUrl);
            alert('Ссылка скопирована в буфер обмена!');
        } catch (err) {
            console.error('Ошибка при копировании ссылки:', err);
            // Последний fallback: показываем ссылку
            prompt('Скопируйте ссылку:', shareUrl);
        }
    }
};
</script>
