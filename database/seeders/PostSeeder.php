<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

final class PostSeeder extends Seeder
{
    public function run(): void
    {
        // Создать тестовых пользователей-нутрициологов
        $nutritionist1 = User::firstOrCreate(
            ['email' => 'ivanova@joozlet.com'],
            [
                'name' => 'Доктор Иванова',
                'phone' => '+77001234567',
                'password' => Hash::make('password'),
                'role' => 'nutritionist',
            ]
        );

        $nutritionist2 = User::firstOrCreate(
            ['email' => 'petrov@joozlet.com'],
            [
                'name' => 'Андрей Петров',
                'phone' => '+77001234568',
                'password' => Hash::make('password'),
                'role' => 'nutritionist',
            ]
        );

        $client = User::firstOrCreate(
            ['email' => 'client@joozlet.com'],
            [
                'name' => 'Анна Смирнова',
                'phone' => '+77001234569',
                'password' => Hash::make('password'),
                'role' => 'client',
            ]
        );

        // Создать посты
        $posts = [
            [
                'user_id' => $nutritionist1->id,
                'title' => '5 мифов о витамине D',
                'content' => "Витамин D - один из самых важных нутриентов, но о нем существует множество заблуждений.\n\nМиф 1: Достаточно бывать на солнце\nРеальность: Зимой в северных широтах солнце не обеспечивает достаточной выработки витамина D.\n\nМиф 2: Передозировка невозможна\nРеальность: Избыток витамина D токсичен. Важно контролировать уровень в крови.\n\nМиф 3: Все формы одинаковы\nРеальность: D3 (холекальциферол) эффективнее D2.\n\nМиф 4: Можно принимать в любое время\nРеальность: Лучше усваивается с жирной пищей.\n\nМиф 5: Не нужен летом\nРеальность: Многие испытывают дефицит даже летом из-за использования солнцезащитных средств.",
                'likes_count' => 42,
                'comments_count' => 8,
                'is_published' => true,
                'created_at' => now()->subHours(5),
            ],
            [
                'user_id' => $nutritionist2->id,
                'title' => 'Магний: почему это важно для спортсменов',
                'content' => "Магний - один из самых недооцененных минералов для спортсменов.\n\nПочему важен:\n• Участвует в энергетическом обмене\n• Предотвращает судороги мышц\n• Улучшает восстановление после тренировок\n• Поддерживает электролитный баланс\n• Улучшает качество сна\n\nРекомендую принимать 400-500 мг в день, лучше форму глицинат - она не вызывает слабительного эффекта.\n\nПринимайте вечером за 1-2 часа до сна для максимального эффекта!",
                'likes_count' => 67,
                'comments_count' => 12,
                'is_published' => true,
                'created_at' => now()->subHours(12),
            ],
            [
                'user_id' => $nutritionist1->id,
                'title' => 'Омега-3: как выбрать качественную добавку',
                'content' => "Не все омега-3 одинаковы! Делюсь критериями выбора:\n\n1. Соотношение EPA/DHA\nИщите добавки с высоким содержанием EPA и DHA (не менее 500 мг каждого)\n\n2. Форма\nТриглицериды усваиваются лучше этиловых эфиров\n\n3. Чистота\nПроверяйте сертификаты на отсутствие тяжелых металлов и токсинов\n\n4. Свежесть\nНюхайте капсулу - рыбный запах признак окисления\n\n5. Хранение\nОмега-3 должна храниться в темной стеклянной таре в холодильнике\n\nМои топ рекомендации в комментариях 👇",
                'likes_count' => 89,
                'comments_count' => 15,
                'is_published' => true,
                'created_at' => now()->subDay(),
            ],
            [
                'user_id' => $nutritionist2->id,
                'title' => 'Берберин: натуральная альтернатива метформину',
                'content' => "Берберин - растительный алкалоид с удивительными свойствами для метаболического здоровья.\n\nДоказанные эффекты:\n✓ Снижает уровень глюкозы в крови\n✓ Улучшает чувствительность к инсулину\n✓ Снижает холестерин и триглицериды\n✓ Поддерживает здоровье кишечника\n\nДозировка: 500 мг 2-3 раза в день во время еды.\n\nВнимание: Берберин может взаимодействовать с лекарствами, проконсультируйтесь с врачом!",
                'likes_count' => 54,
                'comments_count' => 9,
                'is_published' => true,
                'created_at' => now()->subDays(2),
            ],
        ];

        foreach ($posts as $postData) {
            $post = Post::create($postData);

            // Добавить комментарии
            if ($post->title === '5 мифов о витамине D') {
                Comment::create([
                    'post_id' => $post->id,
                    'user_id' => $client->id,
                    'content' => 'Очень полезная информация! Я принимаю 2000 МЕ каждый день.',
                    'created_at' => now()->subHours(4),
                ]);
                Comment::create([
                    'post_id' => $post->id,
                    'user_id' => $nutritionist2->id,
                    'content' => 'Отличная статья! Добавлю, что форма D3 действительно намного эффективнее D2.',
                    'created_at' => now()->subHours(3),
                ]);
            }
        }
    }
}
