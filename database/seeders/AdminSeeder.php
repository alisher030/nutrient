<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

final class AdminSeeder extends Seeder
{
    /**
     * Создает администратора по умолчанию
     */
    public function run(): void
    {
        // Проверяем, есть ли уже администраторы
        $adminExists = User::where('role', UserRole::ADMIN)->exists();

        if ($adminExists) {
            $this->command->info('Администратор уже существует');
            return;
        }

        // Создаем администратора
        $admin = User::create([
            'name' => 'Администратор',
            'email' => 'admin@joozlet.kz',
            'phone' => '+77771234567',
            'password' => Hash::make('admin123456'),
            'role' => UserRole::ADMIN,
            'is_pro' => true,
        ]);

        $this->command->info('✅ Администратор успешно создан!');
        $this->command->info('Email: admin@joozlet.kz');
        $this->command->info('Пароль: admin123456');
        $this->command->warn('⚠️  ВАЖНО: Измените пароль после первого входа!');
    }
}
