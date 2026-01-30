<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

final class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        // Создать тестового пользователя если его нет
        $user = User::firstOrCreate(
            ['email' => 'test@joozlet.com'],
            [
                'name' => 'Тестовый пользователь',
                'phone' => '+77777777777',
                'password' => bcrypt('password'),
                'role' => 'client',
            ]
        );

        // Создать тестовые уведомления
        $notifications = [
            [
                'user_id' => $user->id,
                'type' => 'success',
                'title' => 'Добро пожаловать в Joozlet! 🎉',
                'message' => 'Мы рады видеть вас на нашей платформе. Начните с просмотра наших топовых протоколов для здоровья.',
                'icon' => 'celebration',
                'link_url' => '/protocols',
                'link_text' => 'Смотреть протоколы',
                'is_read' => false,
                'created_at' => now()->subMinutes(5),
            ],
            [
                'user_id' => $user->id,
                'type' => 'info',
                'title' => 'Новый протокол: Укрепление иммунитета',
                'message' => 'Опубликован новый научно обоснованный протокол для укрепления иммунной системы. Включает витамины C, D3, цинк и омега-3.',
                'icon' => 'auto_awesome',
                'link_url' => '/protocols/1',
                'link_text' => 'Подробнее',
                'is_read' => false,
                'created_at' => now()->subHours(2),
            ],
            [
                'user_id' => $user->id,
                'type' => 'warning',
                'title' => 'Скоро заканчивается ваш план',
                'message' => 'В вашем плане осталось 3 продукта на неделю. Рекомендуем пополнить запасы.',
                'icon' => 'inventory_2',
                'link_url' => '/my-plan',
                'link_text' => 'Мой план',
                'is_read' => false,
                'created_at' => now()->subHours(6),
            ],
            [
                'user_id' => $user->id,
                'type' => 'success',
                'title' => 'Ваш заказ подтвержден',
                'message' => 'Заказ #1234 успешно оформлен. Ожидаемая дата доставки: 25 января.',
                'icon' => 'check_circle',
                'link_url' => '/orders/1234',
                'link_text' => 'Отследить заказ',
                'is_read' => true,
                'read_at' => now()->subHours(12),
                'created_at' => now()->subDay(),
            ],
            [
                'user_id' => $user->id,
                'type' => 'info',
                'title' => 'Новая статья от нутрициолога',
                'message' => 'Доктор Иванова опубликовала статью "5 мифов о витамине D". Узнайте правду о солнечном витамине.',
                'icon' => 'article',
                'link_url' => '/feed',
                'link_text' => 'Читать',
                'is_read' => true,
                'read_at' => now()->subHours(18),
                'created_at' => now()->subDays(2),
            ],
            [
                'user_id' => $user->id,
                'type' => 'info',
                'title' => 'Персональные рекомендации готовы',
                'message' => 'На основе вашего профиля мы подготовили индивидуальный план добавок. Посмотрите рекомендации.',
                'icon' => 'psychology',
                'link_url' => '/recommendations',
                'link_text' => 'Посмотреть',
                'is_read' => true,
                'read_at' => now()->subDay(),
                'created_at' => now()->subDays(3),
            ],
            [
                'user_id' => $user->id,
                'type' => 'success',
                'title' => 'Скидка 20% на омега-3!',
                'message' => 'Специальное предложение: скидка 20% на все продукты с омега-3 до конца недели.',
                'icon' => 'local_offer',
                'link_url' => '/catalog?category=omega-3',
                'link_text' => 'К товарам',
                'is_read' => false,
                'created_at' => now()->subHours(3),
            ],
        ];

        foreach ($notifications as $notification) {
            Notification::create($notification);
        }
    }
}
