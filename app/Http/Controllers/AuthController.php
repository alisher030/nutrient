<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\SmsVerificationCode;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

final class AuthController extends Controller
{
    public function showLogin(): Response
    {
        return Inertia::render('Auth/Login');
    }

    public function sendCode(Request $request): RedirectResponse
    {
        // Очищаем номер телефона от форматирования (пробелы, скобки, дефисы)
        $phone = preg_replace('/[^\d+]/', '', $request->phone);
        
        // Если номер начинается с 7, добавляем +
        if (str_starts_with($phone, '7') && !str_starts_with($phone, '+7')) {
            $phone = '+7' . substr($phone, 1);
        } elseif (!str_starts_with($phone, '+')) {
            $phone = '+7' . $phone;
        }

        $request->validate([
            'phone' => ['required', 'string'],
        ]);

        // Валидация формата после очистки
        if (!preg_match('/^\+7\d{10}$/', $phone)) {
            return back()->withErrors(['phone' => 'Неверный формат номера телефона']);
        }

        // TODO: Временно используем статический код 001234 до интеграции реального SMS
        // После интеграции SMS раскомментировать строку ниже:
        // $code = (string) random_int(100000, 999999);
        $code = '001234';

        SmsVerificationCode::create([
            'phone' => $phone,
            'code' => $code,
            'expires_at' => now()->addMinutes(5),
            'verified' => false,
        ]);

        // TODO: Интегрировать реальный SMS сервис (например, SMS.ru, Twilio)
        // В продакшене здесь должна быть отправка SMS
        // SMS::send($phone, "Ваш код: {$code}");
        
        // Временно выводим код в лог для отладки
        logger()->info("SMS код для {$phone}: {$code}");

        // Сохраняем очищенный номер в сессии для проверки кода
        $request->session()->put('verification_phone', $phone);
        $request->session()->put('verification_phone_formatted', $request->phone); // Сохраняем и форматированный для отображения

        // Показываем код на экране (до интеграции реального SMS)
        return back()->with([
            'message' => 'Код отправлен на ваш номер',
            'test_code' => $code, // Показываем код в любом окружении до интеграции SMS
            'phone_formatted' => $request->phone, // Передаем форматированный номер для отображения
        ]);
    }

    public function verifyCode(Request $request): RedirectResponse
    {
        $request->validate([
            'phone' => ['required', 'string'],
            'code' => ['required', 'string', 'size:6'],
        ]);

        // Получаем очищенный номер из сессии или очищаем переданный
        $phone = $request->session()->get('verification_phone');
        
        if (!$phone) {
            // Если нет в сессии, очищаем переданный номер
            $phone = preg_replace('/[^\d+]/', '', $request->phone);
            
            // Если номер начинается с 7, добавляем +
            if (str_starts_with($phone, '7') && !str_starts_with($phone, '+7')) {
                $phone = '+7' . substr($phone, 1);
            } elseif (!str_starts_with($phone, '+')) {
                $phone = '+7' . $phone;
            }
        }

        // Логирование для отладки
        logger()->info("Проверка кода", [
            'phone_from_request' => $request->phone,
            'phone_from_session' => $request->session()->get('verification_phone'),
            'phone_normalized' => $phone,
            'code' => $request->code,
        ]);

        $verification = SmsVerificationCode::where('phone', $phone)
            ->where('verified', false)
            ->latest()
            ->first();

        if (!$verification) {
            // Проверяем все коды для этого номера (для отладки)
            $allCodes = SmsVerificationCode::where('phone', $phone)->latest()->get();
            logger()->error("Код не найден", [
                'phone' => $phone,
                'code' => $request->code,
                'all_codes_count' => $allCodes->count(),
                'latest_code' => $allCodes->first()?->code,
                'latest_verified' => $allCodes->first()?->verified,
            ]);
            return back()->withErrors(['code' => 'Неверный или истекший код']);
        }

        if (!$verification->isValid($request->code)) {
            logger()->error("Код неверен или истек", [
                'phone' => $phone,
                'code' => $request->code,
                'verification_code' => $verification->code,
                'is_expired' => $verification->isExpired(),
                'is_verified' => $verification->verified,
                'expires_at' => $verification->expires_at,
            ]);
            return back()->withErrors(['code' => 'Неверный или истекший код']);
        }

        $verification->update(['verified' => true]);

        $user = User::where('phone', $phone)->first();

        if (!$user) {
            $user = User::create([
                'name' => 'Пользователь ' . substr($phone, -4),
                'phone' => $phone,
                'email' => $phone . '@temp.local',
                'password' => Hash::make(Str::random(32)),
                'role' => UserRole::CLIENT->value,
            ]);
        }

        // Удаляем номер из сессии после успешной проверки
        $request->session()->forget('verification_phone');

        Auth::login($user, true);

        // Проверяем заполненность профиля
        if ($user->hasIncompleteProfile()) {
            return redirect()->route('onboarding.show');
        }

        return redirect()->intended('/');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
