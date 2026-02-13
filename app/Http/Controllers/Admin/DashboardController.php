<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Favorite;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use App\Models\UserProtocol;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        // Статистика
        $stats = [
            'users_total' => User::count(),
            'users_today' => User::whereDate('created_at', today())->count(),
            'products_total' => Product::count(),
            'posts_total' => Post::count(),
            'banners_active' => Banner::where('is_active', true)->count(),
        ];

        // Последние пользователи
        $recentUsers = User::with('profile')
            ->latest()
            ->limit(10)
            ->get()
            ->map(fn($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role->value,
                'role_label' => $user->role->label(),
                'created_at' => $user->created_at->format('d.m.Y H:i'),
                'is_pro' => $user->is_pro,
            ]);

        // Активность по дням (последние 7 дней)
        $activityData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $activityData[] = [
                'date' => $date->format('d.m'),
                'users' => User::whereDate('created_at', $date)->count(),
                'posts' => Post::whereDate('created_at', $date)->count(),
                'favorites' => Favorite::whereDate('created_at', $date)->count(),
                'protocols' => UserProtocol::whereDate('created_at', $date)->count(),
            ];
        }

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'activityData' => $activityData,
        ]);
    }
}
