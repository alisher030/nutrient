<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

final class ProfileController extends Controller
{
    public function show(Request $request): Response
    {
        $user = $request->user();
        $profile = $user->profile ?? new UserProfile();

        // Get user's favorites with plan info
        $favorites = $user->favorites()
            ->with('product')
            ->get();

        // Calculate plan stats
        $totalProducts = $favorites->count();
        $completedToday = $favorites->where('completed_today', true)->count();
        $completionPercentage = $totalProducts > 0 ? round(($completedToday / $totalProducts) * 100) : 0;

        // Calculate days remaining (based on lowest stock)
        $daysRemaining = null;
        if ($favorites->whereNotNull('remaining_quantity')->count() > 0) {
            $minRemaining = $favorites->whereNotNull('remaining_quantity')
                ->min('remaining_quantity');
            $daysRemaining = $minRemaining;
        }

        // Get next intake time
        $nextIntakeTime = null;
        $now = now()->format('H:i');
        $times = ['08:00' => 'morning', '13:00' => 'lunch', '20:00' => 'evening'];
        
        foreach ($times as $time => $period) {
            if ($now < $time) {
                $hasItems = $favorites->where('time_of_day', $period)->count() > 0;
                if ($hasItems) {
                    $nextIntakeTime = $time;
                    break;
                }
            }
        }
        
        // If no upcoming time today, default to 08:00
        if (!$nextIntakeTime) {
            $nextIntakeTime = '08:00';
        }

        // Get user protocols (only for nutritionists)
        $userProtocols = [];
        if ($user->isNutritionist() || $user->isAdmin()) {
            $userProtocols = $user->userProtocols()
                ->withCount('products')
                ->latest()
                ->limit(4)
                ->get()
                ->map(fn($protocol) => [
                    'id' => $protocol->id,
                    'title' => $protocol->title,
                    'description' => $protocol->description,
                    'gradient_from' => $protocol->gradient_from,
                    'gradient_to' => $protocol->gradient_to,
                    'icon' => $protocol->icon,
                    'products_count' => $protocol->products_count,
                    'created_at' => $protocol->created_at->format('d.m.Y'),
                ]);
        }

        // Mock subscriptions (experts) - можно заменить на реальные данные
        $subscriptions = [
            [
                'id' => 1,
                'name' => 'Д-р А. Петров',
                'avatar' => 'https://ui-avatars.com/api/?name=A+Petrov&background=ef4444&color=fff',
                'specialization' => 'Нутрициолог',
            ],
            [
                'id' => 2,
                'name' => 'Д-р С. Иванова',
                'avatar' => 'https://ui-avatars.com/api/?name=S+Ivanova&background=3b82f6&color=fff',
                'specialization' => 'Эндокринолог',
            ],
            [
                'id' => 3,
                'name' => 'Д-р М. Хайман',
                'avatar' => 'https://ui-avatars.com/api/?name=M+Hyman&background=10b981&color=fff',
                'specialization' => 'Функциональная медицина',
            ],
            [
                'id' => 4,
                'name' => 'Д-р Р. Синха',
                'avatar' => 'https://ui-avatars.com/api/?name=R+Sinha&background=f59e0b&color=fff',
                'specialization' => 'Диетолог',
            ],
        ];

        return Inertia::render('Profile/Show', [
            'user' => array_merge($user->toArray(), [
                'role_label' => $user->role->label(),
                'is_pro_active' => $user->isPro(),
                'pro_expires_at_formatted' => $user->pro_expires_at?->format('d.m.Y'),
                'is_verified' => $user->is_verified,
            ]),
            'profile' => $profile,
            'planStats' => [
                'totalProducts' => $totalProducts,
                'completionPercentage' => $completionPercentage,
                'daysRemaining' => $daysRemaining,
                'nextIntakeTime' => $nextIntakeTime,
            ],
            'subscriptions' => $subscriptions,
            'userProtocols' => $userProtocols,
            'canCreateProtocols' => $user->isNutritionist() || $user->isAdmin(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'height' => ['nullable', 'integer', 'min:100', 'max:250'],
            'weight' => ['nullable', 'numeric', 'min:30', 'max:300'],
            'age' => ['nullable', 'integer', 'min:10', 'max:120'],
            'gender' => ['nullable', 'in:male,female,other'],
            'goals' => ['nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'string'],
        ]);

        $user = $request->user();
        
        $user->update([
            'name' => $validated['name'],
            'avatar' => $validated['avatar'] ?? $user->avatar,
        ]);

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'height' => $validated['height'] ?? null,
                'weight' => $validated['weight'] ?? null,
                'age' => $validated['age'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'goals' => $validated['goals'] ?? null,
            ]
        );

        return back()->with('message', 'Профиль успешно обновлен');
    }

    public function uploadAvatar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:5120'], // 5MB max
        ]);

        $user = $request->user();

        // Удаляем старый аватар, если он существует и это не внешний URL
        if ($user->avatar && !str_starts_with($user->avatar, 'http')) {
            $oldPath = str_replace('/storage/', '', $user->avatar);
            Storage::disk('public')->delete($oldPath);
        }

        // Сохраняем новый аватар
        $path = $request->file('avatar')->store('avatars', 'public');

        // Обновляем аватар пользователя
        $user->update([
            'avatar' => '/storage/' . $path,
        ]);

        return back()->with('message', 'Аватар успешно обновлен');
    }

    public function showUser(int $userId): Response
    {
        $user = User::with('profile')->findOrFail($userId);
        $currentUser = auth()->user();

        // Get user protocols (only for nutritionists)
        $userProtocols = [];
        if ($user->isNutritionist() || $user->isAdmin()) {
            $userProtocols = $user->userProtocols()
                ->withCount('products')
                ->latest()
                ->limit(4)
                ->get()
                ->map(fn($protocol) => [
                    'id' => $protocol->id,
                    'title' => $protocol->title,
                    'description' => $protocol->description,
                    'gradient_from' => $protocol->gradient_from,
                    'gradient_to' => $protocol->gradient_to,
                    'icon' => $protocol->icon,
                    'products_count' => $protocol->products_count,
                    'created_at' => $protocol->created_at->format('d.m.Y'),
                ]);
        }

        // Get user's posts (only published)
        $userPosts = $user->posts()
            ->where('is_published', true)
            ->with(['comments.user'])
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(10);

        // Add is_liked status for authenticated users
        if ($currentUser) {
            foreach ($userPosts as $post) {
                $post->is_liked = $post->isLikedBy($currentUser);
            }
        }

        return Inertia::render('Profile/User', [
            'user' => array_merge($user->toArray(), [
                'role_label' => $user->role->label(),
                'is_pro_active' => $user->isPro(),
                'pro_expires_at_formatted' => $user->pro_expires_at?->format('d.m.Y'),
                'is_verified' => $user->is_verified,
            ]),
            'profile' => $user->profile ?? new UserProfile(),
            'userProtocols' => $userProtocols,
            'userPosts' => $userPosts,
            'isOwnProfile' => $currentUser && $currentUser->id === $user->id,
        ]);
    }
}
