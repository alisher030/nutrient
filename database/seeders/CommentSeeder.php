<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

final class CommentSeeder extends Seeder
{
    /**
     * Создает реальные комментарии к постам
     */
    public function run(): void
    {
        // Получаем пользователей
        $admin = User::where('email', 'admin@joozlet.kz')->first();
        $ivanova = User::where('email', 'ivanova@joozlet.com')->first();
        $petrov = User::where('email', 'petrov@joozlet.com')->first();
        $client = User::where('email', 'client@joozlet.com')->first();

        if (!$admin || !$ivanova || !$petrov || !$client) {
            $this->command->error('Не найдены необходимые пользователи');
            return;
        }

        // Удаляем старые комментарии
        Comment::truncate();

        // Получаем посты
        $posts = Post::all();

        if ($posts->isEmpty()) {
            $this->command->error('Нет постов для комментирования');
            return;
        }

        // Комментарии для каждого поста
        $comments = [
            // Пост 1: "5 мифов о витамине D"
            [
                ['user' => $client, 'content' => 'Очень полезная информация! Я принимаю 2000 МЕ каждый день.'],
                ['user' => $petrov, 'content' => 'Отличная статья! Добавлю, что форма D3 действительно намного эффективнее D2.'],
                ['user' => $admin, 'content' => 'Важно помнить, что витамин D нужно принимать с жирной пищей для лучшего усвоения.'],
                ['user' => $ivanova, 'content' => 'Согласна! Я всегда рекомендую пациентам проверять уровень 25(OH)D перед началом приема.'],
            ],
            // Пост 2: "Магний: почему это важно для спортсменов"
            [
                ['user' => $client, 'content' => 'После того как начал принимать магний, судороги после тренировок прошли!'],
                ['user' => $ivanova, 'content' => 'Магний глицинат - лучшая форма для спортсменов. Хорошо усваивается и не вызывает расстройства желудка.'],
                ['user' => $petrov, 'content' => 'Какую дозировку рекомендуете для тренирующихся 5-6 раз в неделю?'],
                ['user' => $admin, 'content' => 'Обычно 400-600 мг в день, но лучше начать с меньшей дозы и постепенно увеличивать.'],
            ],
            // Пост 3: "Омега-3: как выбрать качественную добавку"
            [
                ['user' => $petrov, 'content' => 'Спасибо за подробный разбор! Теперь понятно, на что обращать внимание при выборе.'],
                ['user' => $client, 'content' => 'А есть разница между омегой из рыбы и из водорослей?'],
                ['user' => $ivanova, 'content' => 'Да, есть. Омега из водорослей подходит для веганов, но важно проверять содержание EPA и DHA.'],
                ['user' => $admin, 'content' => 'Рекомендую хранить омега-3 в холодильнике и следить за сроком годности!'],
            ],
            // Пост 4: "Берберин: натуральная альтернатива метформину"
            [
                ['user' => $ivanova, 'content' => 'Берберин действительно показывает отличные результаты в клинических исследованиях!'],
                ['user' => $petrov, 'content' => 'Принимаю 500 мг три раза в день перед едой. Уровень сахара значительно улучшился.'],
                ['user' => $client, 'content' => 'А можно принимать берберин вместе с метформином?'],
                ['user' => $admin, 'content' => 'Этот вопрос лучше обсудить с врачом, так как берберин может усилить эффект метформина.'],
            ],
        ];

        $totalComments = 0;

        foreach ($posts as $index => $post) {
            if (isset($comments[$index])) {
                foreach ($comments[$index] as $commentData) {
                    Comment::create([
                        'post_id' => $post->id,
                        'user_id' => $commentData['user']->id,
                        'content' => $commentData['content'],
                        'created_at' => now()->subMinutes(rand(5, 1440)), // От 5 минут до 24 часов назад
                    ]);
                    $totalComments++;
                }

                // Обновляем счетчик комментариев в посте
                $post->update([
                    'comments_count' => count($comments[$index])
                ]);
            }
        }

        $this->command->info("✅ Создано {$totalComments} комментариев к {$posts->count()} постам");
    }
}
