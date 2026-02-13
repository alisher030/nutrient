<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Favorite;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use App\Models\UserProtocol;
use App\Models\Protocol;
use Illuminate\Database\Seeder;

final class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $products = Product::all();
        $protocols = Protocol::all();
        
        if ($users->isEmpty() || $products->isEmpty()) {
            $this->command->info('Нет пользователей или продуктов. Пропускаем сидер.');
            return;
        }

        // Генерируем активность за последние 7 дней
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            
            // Количество активности увеличивается к текущему дню
            $activityMultiplier = (7 - $i) / 7;
            
            // Создаем посты (2-8 постов в день)
            $postsCount = (int) (rand(2, 8) * $activityMultiplier);
            for ($j = 0; $j < $postsCount; $j++) {
                $randomUser = $users->where('role', 'nutritionist')->random();
                if (!$randomUser) {
                    $randomUser = $users->random();
                }
                
                $post = Post::create([
                    'user_id' => $randomUser->id,
                    'title' => $this->getRandomPostTitle(),
                    'content' => $this->getRandomPostContent(),
                    'is_published' => true,
                    'likes_count' => rand(0, 50),
                    'comments_count' => rand(0, 20),
                ]);
                
                // Устанавливаем дату создания
                $post->created_at = $date->copy()->addHours(rand(8, 20))->addMinutes(rand(0, 59));
                $post->updated_at = $post->created_at;
                $post->saveQuietly();
            }
            
            // Создаем избранное (5-15 добавлений в день)
            $favoritesCount = (int) (rand(5, 15) * $activityMultiplier);
            for ($j = 0; $j < $favoritesCount; $j++) {
                $randomUser = $users->random();
                $randomProduct = $products->random();
                
                // Проверяем, не существует ли уже такое избранное
                $exists = Favorite::where('user_id', $randomUser->id)
                    ->where('product_id', $randomProduct->id)
                    ->exists();
                    
                if (!$exists) {
                    $favorite = Favorite::create([
                        'user_id' => $randomUser->id,
                        'product_id' => $randomProduct->id,
                    ]);
                    
                    $favorite->created_at = $date->copy()->addHours(rand(8, 22))->addMinutes(rand(0, 59));
                    $favorite->updated_at = $favorite->created_at;
                    $favorite->saveQuietly();
                }
            }
            
            // Создаем пользовательские протоколы (1-5 в день)
            $userProtocolsCount = (int) (rand(1, 5) * $activityMultiplier);
            for ($j = 0; $j < $userProtocolsCount; $j++) {
                $randomUser = $users->random();
                
                $userProtocol = UserProtocol::create([
                    'user_id' => $randomUser->id,
                    'title' => $this->getRandomProtocolTitle(),
                    'description' => $this->getRandomProtocolDescription(),
                    'gradient_from' => $this->getRandomGradientColor(),
                    'gradient_to' => $this->getRandomGradientColor(),
                    'icon' => $this->getRandomIcon(),
                ]);
                
                $userProtocol->created_at = $date->copy()->addHours(rand(9, 21))->addMinutes(rand(0, 59));
                $userProtocol->updated_at = $userProtocol->created_at;
                $userProtocol->saveQuietly();
                
                // Добавляем 2-5 случайных продуктов в протокол
                $productsToAdd = $products->random(rand(2, 5));
                foreach ($productsToAdd as $index => $product) {
                    $userProtocol->products()->attach($product->id, ['order' => $index]);
                }
            }
        }

        $this->command->info('Демо-данные активности созданы успешно!');
    }

    private function getRandomPostTitle(): ?string
    {
        $titles = [
            'Польза витамина D для иммунитета',
            'Как правильно принимать магний',
            'Топ-5 добавок для здоровья сердца',
            'Омега-3: мифы и реальность',
            'Витамины группы B: полное руководство',
            'Коллаген: работает или нет?',
            'Пробиотики для пищеварения',
            'Железо: признаки дефицита',
            'Цинк для иммунитета',
            'Антиоксиданты в борьбе со старением',
        ];
        
        return $titles[array_rand($titles)];
    }

    private function getRandomPostContent(): string
    {
        $contents = [
            'Витамин D играет ключевую роль в поддержании иммунитета. Особенно важно следить за его уровнем в зимние месяцы.',
            'Магний участвует в более чем 300 биохимических реакциях в организме. Узнайте, как правильно выбрать форму магния.',
            'Здоровье сердца требует комплексного подхода. Рассмотрим основные добавки, которые помогут поддержать сердечно-сосудистую систему.',
            'Омега-3 жирные кислоты необходимы для здоровья мозга и сердца. Разберем, какие формы Омега-3 наиболее эффективны.',
            'Витамины группы B важны для энергетического обмена и нервной системы. Полное руководство по выбору и приему.',
            'Коллаген - популярная добавка для кожи и суставов. Что говорят научные исследования о его эффективности?',
            'Пробиотики помогают поддерживать здоровую микрофлору кишечника. Как выбрать правильный штамм?',
            'Дефицит железа - одна из самых распространенных проблем. Узнайте признаки и способы восполнения.',
            'Цинк - важный микроэлемент для иммунной системы. Рекомендации по дозировкам и формам.',
            'Антиоксиданты защищают клетки от повреждений. Обзор самых эффективных антиоксидантных добавок.',
        ];
        
        return $contents[array_rand($contents)];
    }

    private function getRandomProtocolTitle(): string
    {
        $titles = [
            'Мой протокол здоровья',
            'Утренний комплекс',
            'Вечерний набор',
            'Поддержка иммунитета',
            'Энергия и бодрость',
            'Здоровье суставов',
            'Красота кожи',
            'Спортивный набор',
            'Антистресс комплекс',
            'Детокс программа',
        ];
        
        return $titles[array_rand($titles)];
    }

    private function getRandomProtocolDescription(): string
    {
        $descriptions = [
            'Персональный набор добавок для ежедневного приема',
            'Специально подобранный комплекс для моих целей',
            'Мой план приема добавок на месяц',
            'Рекомендации специалиста по нутрициологии',
            'Комплексный подход к поддержке здоровья',
        ];
        
        return $descriptions[array_rand($descriptions)];
    }

    private function getRandomGradientColor(): string
    {
        $colors = [
            '#10B981', '#14B8A6', '#06B6D4', '#3B82F6', 
            '#6366F1', '#8B5CF6', '#A855F7', '#EC4899',
            '#F43F5E', '#EF4444', '#F97316', '#F59E0B',
        ];
        
        return $colors[array_rand($colors)];
    }

    private function getRandomIcon(): string
    {
        $icons = [
            'layers', 'favorite', 'star', 'spa', 'fitness_center',
            'self_improvement', 'psychology', 'eco', 'wb_sunny', 'nightlight',
        ];
        
        return $icons[array_rand($icons)];
    }
}
