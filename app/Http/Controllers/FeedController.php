<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostLike;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

final class FeedController extends Controller
{
    public function index(): Response
    {
        $user = Auth::user();
        
        $posts = Post::with(['user', 'comments.user'])
            ->withCount('comments')
            ->withCount('likes')
            ->where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Добавляем информацию о лайках пользователя для каждого поста
        if ($user) {
            foreach ($posts as $post) {
                $post->is_liked = $post->isLikedBy($user);
            }
        }

        return Inertia::render('Feed/Index', [
            'posts' => $posts,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'string'],
        ]);

        $request->user()->posts()->create($validated);

        return back()->with('message', 'Пост успешно создан');
    }

    public function addComment(Request $request, int $postId): RedirectResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        $post = Post::findOrFail($postId);
        
        $post->comments()->create([
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
        ]);

        $post->increment('comments_count');

        return back()->with('message', 'Комментарий добавлен');
    }

    public function toggleLike(Request $request, int $postId): RedirectResponse
    {
        $post = Post::findOrFail($postId);
        $user = $request->user();

        $like = PostLike::where('user_id', $user->id)
            ->where('post_id', $postId)
            ->first();

        if ($like) {
            // Убрать лайк
            $like->delete();
            $post->decrement('likes_count');
        } else {
            // Поставить лайк
            PostLike::create([
                'user_id' => $user->id,
                'post_id' => $postId,
            ]);
            $post->increment('likes_count');
        }

        return back();
    }
}
