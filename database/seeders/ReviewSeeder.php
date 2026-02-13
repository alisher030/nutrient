<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Review;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

final class ReviewSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('Creating demo reviews...');

        // Get all products and users
        $products = Product::all();
        $users = User::all();

        if ($products->isEmpty() || $users->isEmpty()) {
            $this->command->warn('No products or users found. Please seed products and users first.');
            return;
        }

        $reviewsData = [
            [
                'rating' => 5,
                'comment' => 'Отличный продукт! Заметил улучшение самочувствия уже через неделю приема. Рекомендую всем, кто заботится о своем здоровье.',
            ],
            [
                'rating' => 5,
                'comment' => 'Принимаю уже третий месяц. Качество на высоте, никаких побочных эффектов. Энергии стало больше, сон улучшился.',
            ],
            [
                'rating' => 4,
                'comment' => 'Хороший БАД, эффект есть, но не сразу. Важно принимать регулярно. Цена соответствует качеству.',
            ],
            [
                'rating' => 5,
                'comment' => 'Долго искал качественный продукт с научным обоснованием. Этот полностью оправдал ожидания. Благодарю за подробное описание и ссылки на исследования!',
            ],
            [
                'rating' => 4,
                'comment' => 'Принимаю по рекомендации нутрициолога. Результаты положительные, анализы улучшились. Единственный минус - цена, но качество того стоит.',
            ],
            [
                'rating' => 5,
                'comment' => 'Превосходное качество! Заметила улучшение состояния кожи и волос. Буду заказывать еще.',
            ],
            [
                'rating' => 3,
                'comment' => 'Эффект есть, но ожидал большего. Возможно, нужно принимать дольше. Пока продолжаю курс.',
            ],
            [
                'rating' => 5,
                'comment' => 'Лучший БАД, который я пробовал! Качество упаковки, состав, эффективность - все на высшем уровне.',
            ],
        ];

        $createdCount = 0;

        // Create 2-3 reviews for each product
        foreach ($products as $product) {
            $reviewCount = rand(2, 3);
            $usedUsers = [];

            for ($i = 0; $i < $reviewCount; $i++) {
                // Get random user that hasn't reviewed this product yet
                $availableUsers = $users->whereNotIn('id', $usedUsers);
                if ($availableUsers->isEmpty()) break;

                $user = $availableUsers->random();
                $usedUsers[] = $user->id;

                $reviewData = $reviewsData[array_rand($reviewsData)];

                Review::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'rating' => $reviewData['rating'],
                    'comment' => $reviewData['comment'],
                    'is_verified_purchase' => (bool)rand(0, 1),
                ]);

                $createdCount++;
            }
        }

        // Update product ratings
        foreach ($products as $product) {
            $reviews = Review::where('product_id', $product->id)->get();
            
            if ($reviews->count() > 0) {
                $averageRating = $reviews->avg('rating');
                $product->update([
                    'rating' => round($averageRating, 2),
                    'reviews_count' => $reviews->count(),
                ]);
            }
        }

        $this->command->info("✅ Successfully created {$createdCount} reviews");
    }
}
