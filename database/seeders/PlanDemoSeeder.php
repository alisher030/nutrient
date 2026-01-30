<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Favorite;
use App\Models\Product;
use App\Models\User;
use App\Models\WaterIntake;
use Illuminate\Database\Seeder;

final class PlanDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Найти первого пользователя или создать тестового
        $user = User::first();
        
        if (!$user) {
            $user = User::create([
                'name' => 'Александр',
                'phone' => '+77771234567',
                'email' => 'test@example.com',
            ]);
        }

        // Найти или создать продукты
        $products = [
            [
                'name' => 'Цинк L-карнозин',
                'time' => 'morning',
                'dosage' => '75 мг',
                'condition' => 'натощак',
                'total' => 60,
                'remaining' => 55,
                'completed' => true,
            ],
            [
                'name' => 'Энзимы Digest Gold',
                'time' => 'lunch',
                'dosage' => '1 капсула',
                'condition' => 'во время еды',
                'total' => 60,
                'remaining' => 12,
                'completed' => false,
            ],
            [
                'name' => 'Берберин',
                'time' => 'lunch',
                'dosage' => '500 мг',
                'condition' => 'во время еды',
                'total' => 90,
                'remaining' => 78,
                'completed' => false,
            ],
            [
                'name' => 'Магний Глицинат',
                'time' => 'evening',
                'dosage' => '400 мг',
                'condition' => 'перед сном',
                'total' => 60,
                'remaining' => 45,
                'completed' => false,
            ],
        ];

        foreach ($products as $productData) {
            // Найти продукт по имени или использовать первый попавшийся
            $product = Product::where('name', 'like', '%' . explode(' ', $productData['name'])[0] . '%')->first();
            
            if (!$product) {
                $product = Product::inRandomOrder()->first();
            }

            if ($product) {
                // Удалить существующее избранное если есть
                Favorite::where('user_id', $user->id)
                    ->where('product_id', $product->id)
                    ->delete();

                // Создать новое
                Favorite::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'time_of_day' => $productData['time'],
                    'dosage' => $productData['dosage'],
                    'intake_condition' => $productData['condition'],
                    'total_quantity' => $productData['total'],
                    'remaining_quantity' => $productData['remaining'],
                    'completed_today' => $productData['completed'],
                ]);
            }
        }

        // Добавить водный баланс
        WaterIntake::create([
            'user_id' => $user->id,
            'amount_ml' => 1250,
            'date' => today(),
        ]);

        $this->command->info('✅ План и водный баланс успешно добавлены для пользователя: ' . $user->name);
    }
}
