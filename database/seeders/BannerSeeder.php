<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

final class BannerSeeder extends Seeder
{
    public function run(): void
    {
        Banner::create([
            'title' => 'Метаболическое здоровье',
            'description' => 'Научно-обоснованное руководство по контролю сахара в крови',
            'link_url' => '/protocols/1',
            'link_text' => 'Изучить',
            'gradient_from' => '#4F46E5',
            'gradient_to' => '#60A5FA',
            'icon' => 'science',
            'order' => 0,
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'Здоровье сердца',
            'description' => 'Комплексная программа для поддержки сердечно-сосудистой системы',
            'link_url' => '/protocols/2',
            'link_text' => 'Узнать больше',
            'gradient_from' => '#EF4444',
            'gradient_to' => '#F97316',
            'icon' => 'favorite',
            'order' => 1,
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'Крепкий иммунитет',
            'description' => 'Поддержите защитные функции организма с помощью проверенных добавок',
            'link_url' => '/catalog',
            'link_text' => 'В каталог',
            'gradient_from' => '#10B981',
            'gradient_to' => '#14B8A6',
            'icon' => 'shield',
            'order' => 2,
            'is_active' => true,
        ]);
    }
}
