<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

final class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Мозг',
                'slug' => 'brain',
                'icon' => 'psychology',
                'color' => 'blue',
                'description' => 'Добавки для улучшения когнитивных функций и памяти',
            ],
            [
                'name' => 'Сердце',
                'slug' => 'heart',
                'icon' => 'favorite',
                'color' => 'emerald',
                'description' => 'Поддержка сердечно-сосудистой системы',
            ],
            [
                'name' => 'Мышцы',
                'slug' => 'muscles',
                'icon' => 'fitness_center',
                'color' => 'orange',
                'description' => 'Восстановление и рост мышечной массы',
            ],
            [
                'name' => 'Сон',
                'slug' => 'sleep',
                'icon' => 'nights_stay',
                'color' => 'purple',
                'description' => 'Улучшение качества сна и восстановления',
            ],
            [
                'name' => 'Зрение',
                'slug' => 'vision',
                'icon' => 'visibility',
                'color' => 'red',
                'description' => 'Поддержка здоровья глаз',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
