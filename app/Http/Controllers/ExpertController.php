<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class ExpertController extends Controller
{
    public function show(int $id): Response
    {
        // Mock expert data - заменить на реальные данные из БД
        $expert = [
            'id' => $id,
            'name' => 'Марк Хайман',
            'title' => 'M.D.',
            'avatar' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=400&h=400&fit=crop',
            'is_online' => true,
            'badges' => [
                'Автор бестселлеров, основатель клиники',
                'Эксперт по долголетию и здоровью',
            ],
            'description' => 'Доктор Марк Хайман — пионер функциональной медицины, посвятивший карьеру поиску коренных причин хронических заболеваний и трансформации здоровья.',
            'stats' => [
                'audience' => 25400,
                'audience_change' => 15.4,
                'interactions' => 3200,
                'followers' => 10800,
                'consultations' => 1500,
                'subscriptions' => 12500,
                'reviews' => 856,
                'protocols' => 14,
            ],
        ];

        // Mock protocols
        $protocols = [
            [
                'id' => 1,
                'title' => 'ОСНОВЫ ДОЛГОЛЕТИЯ',
                'description' => 'Базовый протокол для начинающих',
                'image' => 'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?w=400&h=600&fit=crop',
                'supplements_count' => 6,
            ],
            [
                'id' => 2,
                'title' => 'СНЯТИЕ ВОСПАЛЕНИЯ',
                'description' => 'Протокол для уменьшения воспаления',
                'image' => 'https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?w=400&h=600&fit=crop',
                'supplements_count' => 8,
            ],
        ];

        // Mock expert stack (products)
        $expertStack = [
            [
                'id' => 1,
                'image' => 'https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?w=200&h=200&fit=crop',
            ],
            [
                'id' => 2,
                'image' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=200&h=200&fit=crop',
            ],
            [
                'id' => 3,
                'image' => 'https://images.unsplash.com/photo-1550572017-4523f1035da9?w=200&h=200&fit=crop',
            ],
            [
                'id' => 4,
                'image' => 'https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?w=200&h=200&fit=crop',
            ],
        ];

        return Inertia::render('Expert/Show', [
            'expert' => $expert,
            'protocols' => $protocols,
            'expertStack' => $expertStack,
        ]);
    }
}
