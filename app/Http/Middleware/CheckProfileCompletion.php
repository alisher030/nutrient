<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class CheckProfileCompletion
{
    /**
     * Проверяет заполненность профиля пользователя.
     * Если профиль не заполнен, перенаправляет на страницу опросника.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Если пользователь не авторизован, пропускаем
        if (!$user) {
            return $next($request);
        }

        // Если пользователь уже на странице опросника, пропускаем
        if ($request->routeIs('onboarding.show') || $request->routeIs('onboarding.complete')) {
            return $next($request);
        }

        // Администраторы и менеджеры могут пропустить заполнение профиля
        if ($user->isAdmin() || $user->isManager()) {
            return $next($request);
        }

        // Если профиль не заполнен, редиректим на опросник
        if ($user->hasIncompleteProfile()) {
            return redirect()->route('onboarding.show');
        }

        return $next($request);
    }
}
