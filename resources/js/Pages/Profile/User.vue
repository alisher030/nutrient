<template>
    <AppLayout>
        <div class="max-w-md mx-auto bg-white dark:bg-slate-900 min-h-screen">
            <!-- Header -->
            <div class="sticky top-0 bg-white dark:bg-slate-900 z-20 px-4 py-4 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center gap-4">
                    <Link
                        href="/feed"
                        class="w-10 h-10 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full transition-colors"
                    >
                        <span class="material-icons-outlined">arrow_back</span>
                    </Link>
                    <h1 class="text-xl font-bold text-slate-900 dark:text-white">
                        Профиль
                    </h1>
                </div>
            </div>

            <!-- Profile Card -->
            <div class="px-4 py-6">
                <!-- Create Post (only for own profile and nutritionists) -->
                <div 
                    v-if="isOwnProfile && (user.role === 'nutritionist' || user.role === 'admin')" 
                    class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-100 dark:border-slate-700 mb-6"
                >
                    <h3 class="font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                        <span class="material-icons-outlined text-primary">edit_note</span>
                        Создать пост
                    </h3>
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

                <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-100 dark:border-slate-700 mb-6">
                    <!-- Avatar & Name -->
                    <div class="flex flex-col items-center text-center mb-6">
                        <div class="relative mb-4">
                            <div class="w-24 h-24 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full flex items-center justify-center overflow-hidden">
                                <img
                                    v-if="user.avatar"
                                    :src="user.avatar"
                                    :alt="user.name"
                                    class="w-full h-full object-cover"
                                />
                                <span v-else class="material-icons-outlined text-white text-5xl">person</span>
                            </div>
                            
                            <!-- Verified Badge -->
                            <div 
                                v-if="user.is_verified"
                                class="absolute top-0 right-0 w-7 h-7 bg-primary rounded-full flex items-center justify-center border-2 border-white dark:border-slate-800 shadow-lg"
                                title="Верифицированный специалист"
                            >
                                <span class="material-icons text-white text-sm">verified</span>
                            </div>
                        </div>

                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-1">
                            {{ user.name }}
                        </h2>
                        <p class="text-sm text-purple-600 dark:text-purple-400 font-medium mb-2">
                            {{ user.role_label || 'Клиент' }}
                        </p>
                        
                        <!-- Subscription Status -->
                        <div class="mb-4" v-if="user.is_pro_active">
                            <div 
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-amber-400 to-orange-500 text-white rounded-full text-xs font-semibold"
                            >
                                <span class="material-icons-outlined text-sm">workspace_premium</span>
                                <span>Pro подписка</span>
                            </div>
                        </div>

                        <!-- Stats Grid -->
                        <div class="grid grid-cols-3 gap-4 w-full mb-6" v-if="profile?.age || profile?.height || profile?.weight">
                            <div class="text-center" v-if="profile?.age">
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">ВОЗРАСТ</p>
                                <p class="text-lg font-bold text-slate-900 dark:text-white">
                                    {{ profile.age }} {{ profile.age ? 'года' : '' }}
                                </p>
                            </div>
                            <div class="text-center" v-if="profile?.height">
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">РОСТ</p>
                                <p class="text-lg font-bold text-slate-900 dark:text-white">
                                    {{ profile.height }} см
                                </p>
                            </div>
                            <div class="text-center" v-if="profile?.weight">
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">ВЕС</p>
                                <p class="text-lg font-bold text-slate-900 dark:text-white">
                                    {{ profile.weight }} кг
                                </p>
                            </div>
                        </div>

                        <!-- Goals -->
                        <div v-if="profile?.goals" class="w-full text-left">
                            <div class="bg-slate-50 dark:bg-slate-700 rounded-2xl p-4">
                                <div class="flex items-start gap-3">
                                    <span class="material-icons-outlined text-primary">flag</span>
                                    <div>
                                        <h3 class="font-semibold text-slate-900 dark:text-white mb-1">Цели</h3>
                                        <p class="text-sm text-slate-600 dark:text-slate-300 whitespace-pre-wrap">{{ profile.goals }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Back to own profile button if viewing own profile -->
                    <Link
                        v-if="isOwnProfile"
                        href="/profile"
                        class="w-full bg-primary hover:bg-green-600 text-white py-3 rounded-xl font-medium transition-colors text-center block"
                    >
                        Перейти в личный кабинет
                    </Link>
                </div>

                <!-- User Posts -->
                <div v-if="userPosts.data && userPosts.data.length > 0" class="mb-6">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                        <span class="material-icons-outlined text-primary">article</span>
                        Посты
                    </h2>
                    
                    <div class="space-y-4">
                        <div
                            v-for="post in userPosts.data"
                            :key="post.id"
                            class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-100 dark:border-slate-700"
                        >
                            <!-- Post Title -->
                            <h3 v-if="post.title" class="text-lg font-bold text-slate-900 dark:text-white mb-2">{{ post.title }}</h3>

                            <!-- Post Content -->
                            <p class="text-slate-700 dark:text-slate-300 mb-3 text-sm whitespace-pre-wrap line-clamp-3">{{ post.content }}</p>

                            <!-- Post Image -->
                            <img
                                v-if="post.image"
                                :src="post.image"
                                :alt="post.title"
                                class="w-full rounded-xl mb-3"
                            />

                            <!-- Post Actions -->
                            <div class="flex items-center gap-4 text-slate-500 dark:text-slate-400 text-xs">
                                <button 
                                    @click="toggleLike(post.id)"
                                    :disabled="!$page.props.auth?.user"
                                    :class="[
                                        'flex items-center gap-1.5 transition-colors',
                                        post.is_liked 
                                            ? 'text-red-500 hover:text-red-600' 
                                            : 'hover:text-primary',
                                        !$page.props.auth?.user && 'opacity-50 cursor-not-allowed'
                                    ]"
                                >
                                    <span class="material-icons-outlined text-base">{{ post.is_liked ? 'favorite' : 'favorite_border' }}</span>
                                    <span>{{ post.likes_count }}</span>
                                </button>
                                <button 
                                    @click="toggleComments(post.id)"
                                    :class="[
                                        'flex items-center gap-1.5 transition-colors',
                                        showComments[post.id] ? 'text-primary' : 'hover:text-primary'
                                    ]"
                                >
                                    <span class="material-icons-outlined text-base">comment</span>
                                    <span>{{ post.comments_count }}</span>
                                </button>
                                <button 
                                    @click="sharePost(post)"
                                    class="flex items-center gap-1.5 hover:text-primary transition-colors"
                                >
                                    <span class="material-icons-outlined text-base">share</span>
                                </button>
                                <span class="text-slate-400 ml-auto">{{ formatDate(post.created_at) }}</span>
                            </div>

                            <!-- Comments -->
                            <div v-if="showComments[post.id] && post.comments?.length > 0" class="border-t border-slate-200 dark:border-slate-700 mt-3 pt-3 space-y-2">
                                <div
                                    v-for="comment in post.comments"
                                    :key="comment.id"
                                    class="flex gap-2"
                                >
                                    <Link 
                                        :href="`/users/${comment.user?.id}`"
                                        class="w-7 h-7 bg-slate-200 dark:bg-slate-700 rounded-full flex items-center justify-center flex-shrink-0 overflow-hidden hover:ring-2 hover:ring-primary transition-all"
                                    >
                                        <img
                                            v-if="comment.user?.avatar"
                                            :src="comment.user.avatar"
                                            :alt="comment.user.name"
                                            class="w-full h-full object-cover"
                                        />
                                        <span v-else class="material-icons-outlined text-slate-400 text-xs">person</span>
                                    </Link>
                                    <div class="flex-1">
                                        <div class="bg-slate-100 dark:bg-slate-700 rounded-xl px-3 py-1.5">
                                            <Link 
                                                :href="`/users/${comment.user?.id}`"
                                                class="font-semibold text-xs text-slate-900 dark:text-white hover:text-primary transition-colors"
                                            >
                                                {{ comment.user?.name }}
                                            </Link>
                                            <p class="text-slate-700 dark:text-slate-300 text-xs">{{ comment.content }}</p>
                                        </div>
                                        <p class="text-xs text-slate-400 mt-0.5 ml-3">{{ formatDate(comment.created_at) }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Add Comment -->
                            <form v-if="showComments[post.id] && $page.props.auth?.user" @submit.prevent="addComment(post.id)" class="mt-3 flex gap-2">
                                <input
                                    v-model="commentForms[post.id]"
                                    type="text"
                                    placeholder="Написать комментарий..."
                                    class="flex-1 px-3 py-1.5 text-sm border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                />
                                <button
                                    type="submit"
                                    :disabled="!commentForms[post.id]?.trim()"
                                    class="px-4 py-1.5 text-sm bg-primary hover:bg-green-600 text-white rounded-lg font-medium transition-colors disabled:opacity-50"
                                >
                                    Отправить
                                </button>
                            </form>
                            
                            <!-- Login to Comment -->
                            <Link 
                                v-else-if="showComments[post.id]"
                                href="/login"
                                class="mt-3 block text-center px-3 py-2 text-sm bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-900 dark:text-white rounded-lg font-medium transition-colors"
                            >
                                Войдите, чтобы оставить комментарий
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- User Protocols (for nutritionists) -->
                <div v-if="userProtocols.length > 0" class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                            Протоколы специалиста
                        </h2>
                    </div>
                    
                    <div class="grid grid-cols-1 gap-4">
                        <Link
                            v-for="protocol in userProtocols"
                            :key="protocol.id"
                            :href="`/protocols/${protocol.id}`"
                            class="block rounded-3xl p-6 text-white relative overflow-hidden shadow-lg transition-transform hover:scale-[1.02]"
                            :style="{
                                background: `linear-gradient(to bottom right, ${protocol.gradient_from}, ${protocol.gradient_to})`
                            }"
                        >
                            <h3 class="text-lg font-bold mb-2">{{ protocol.title }}</h3>
                            <p class="text-sm text-white/90 mb-4 line-clamp-2">{{ protocol.description }}</p>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-1 text-xs">
                                    <span class="material-icons-outlined text-sm">inventory_2</span>
                                    <span>{{ protocol.products_count }} продуктов</span>
                                </div>
                                <span class="text-xs">{{ protocol.created_at }}</span>
                            </div>
                            
                            <span 
                                class="material-icons-outlined absolute -right-4 -bottom-4 text-white/10"
                                style="font-size: 100px;"
                            >
                                {{ protocol.icon }}
                            </span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';


const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
    profile: {
        type: Object,
        default: () => ({}),
    },
    userProtocols: {
        type: Array,
        default: () => [],
    },
    userPosts: {
        type: Object,
        default: () => ({ data: [] }),
    },
    isOwnProfile: {
        type: Boolean,
        default: false,
    },
});

const newPost = ref({
    content: '',
});

const showComments = ref({});
const commentForms = ref({});

const createPost = () => {
    router.post('/feed/posts', {
        content: newPost.value.content,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            newPost.value.content = '';
            // Reload the page to show the new post
            router.reload();
        },
    });
};

const toggleLike = (postId) => {
    router.post(`/feed/posts/${postId}/like`, {}, {
        preserveScroll: true,
    });
};

const toggleComments = (postId) => {
    showComments.value[postId] = !showComments.value[postId];
};

const addComment = (postId) => {
    if (!commentForms.value[postId]?.trim()) return;
    
    router.post(`/feed/posts/${postId}/comments`, {
        content: commentForms.value[postId],
    }, {
        preserveScroll: true,
        onSuccess: () => {
            commentForms.value[postId] = '';
        },
    });
};

const sharePost = async (post) => {
    const shareUrl = `${window.location.origin}/feed?post=${post.id}`;
    const shareData = {
        title: post.title || 'Пост в Joozlet',
        text: post.content.substring(0, 100) + '...',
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

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('ru-RU', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
    });
};
</script>
