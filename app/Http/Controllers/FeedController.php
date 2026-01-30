<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class FeedController extends Controller
{
    public function index(): Response
    {
        $posts = Post::with(['user', 'comments.user'])
            ->where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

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
}
