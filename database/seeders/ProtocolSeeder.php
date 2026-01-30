<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Protocol;
use Illuminate\Database\Seeder;

final class ProtocolSeeder extends Seeder
{
    public function run(): void
    {
        $protocols = [
            [
                'title' => 'Метаболическое здоровье',
                'subtitle' => 'Научно-обоснованное руководство по контролю сахара в крови',
                'description' => 'Комплексный протокол для оптимизации метаболического здоровья, включающий рекомендации по питанию, добавкам и образу жизни.',
                'gradient_from' => '#4f46e5',
                'gradient_to' => '#60a5fa',
                'icon' => 'science',
            ],
            [
                'title' => 'Поддержка иммунитета',
                'subtitle' => 'Топ-5 биохаков для этого сезона',
                'description' => 'Проверенные стратегии для укрепления иммунной системы в любое время года. Основано на последних научных исследованиях.',
                'gradient_from' => '#22c55e',
                'gradient_to' => '#34d399',
                'icon' => 'bolt',
            ],
        ];

        foreach ($protocols as $protocol) {
            Protocol::create($protocol);
        }
    }
}
