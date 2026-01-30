<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class OnboardingController extends Controller
{
    public function show(Request $request): Response
    {
        $user = $request->user();
        $profile = $user->profile;

        return Inertia::render('Onboarding/Index', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }

    public function complete(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'age' => ['required', 'integer', 'min:10', 'max:120'],
            'height' => ['required', 'integer', 'min:100', 'max:250'],
            'weight' => ['required', 'numeric', 'min:30', 'max:300'],
            'gender' => ['required', 'in:male,female,other'],
            'goals' => ['required', 'string', 'max:1000'],
        ]);

        $user = $request->user();

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'age' => $validated['age'],
                'height' => $validated['height'],
                'weight' => $validated['weight'],
                'gender' => $validated['gender'],
                'goals' => $validated['goals'],
            ]
        );

        return redirect()->route('home')->with('message', 'Добро пожаловать! Ваш профиль успешно заполнен.');
    }
}
