<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case CLIENT = 'client';
    case NUTRITIONIST = 'nutritionist';
    case MANAGER = 'manager';
    case ADMIN = 'admin';

    public function label(): string
    {
        return match($this) {
            self::CLIENT => 'Клиент',
            self::NUTRITIONIST => 'Нутрициолог',
            self::MANAGER => 'Менеджер',
            self::ADMIN => 'Администратор',
        };
    }
}
