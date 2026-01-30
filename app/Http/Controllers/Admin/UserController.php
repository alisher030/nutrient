<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

final class UserController extends Controller
{
    public function index(Request $request): Response
    {
        $query = User::with('profile');

        // Поиск
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Фильтр по роли
        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        // Фильтр по Pro статусу
        if ($request->has('is_pro')) {
            $query->where('is_pro', $request->boolean('is_pro'));
        }

        $users = $query->latest()
            ->paginate(20)
            ->through(fn($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role->value,
                'role_label' => $user->role->label(),
                'is_pro' => $user->is_pro,
                'pro_expires_at' => $user->pro_expires_at?->format('d.m.Y'),
                'created_at' => $user->created_at->format('d.m.Y H:i'),
                'profile' => $user->profile ? [
                    'age' => $user->profile->age,
                    'height' => $user->profile->height,
                    'weight' => $user->profile->weight,
                    'gender' => $user->profile->gender,
                ] : null,
            ]);

        $roles = collect(UserRole::cases())->map(fn($role) => [
            'value' => $role->value,
            'label' => $role->label(),
        ]);

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'roles' => $roles,
            'filters' => $request->only(['search', 'role', 'is_pro']),
        ]);
    }

    public function create(): Response
    {
        $roles = collect(UserRole::cases())->map(fn($role) => [
            'value' => $role->value,
            'label' => $role->label(),
        ]);

        return Inertia::render('Admin/Users/Create', [
            'roles' => $roles,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(array_column(UserRole::cases(), 'value'))],
            'is_pro' => ['boolean'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_pro' => $validated['is_pro'] ?? false,
        ]);

        return redirect()->route('admin.users.index')
            ->with('message', 'Пользователь успешно создан');
    }

    public function edit(User $user): Response
    {
        $roles = collect(UserRole::cases())->map(fn($role) => [
            'value' => $role->value,
            'label' => $role->label(),
        ]);

        return Inertia::render('Admin/Users/Edit', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role->value,
                'is_pro' => $user->is_pro,
                'pro_expires_at' => $user->pro_expires_at?->format('Y-m-d'),
            ],
            'roles' => $roles,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(array_column(UserRole::cases(), 'value'))],
            'is_pro' => ['boolean'],
            'pro_expires_at' => ['nullable', 'date'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'is_pro' => $validated['is_pro'] ?? false,
            'pro_expires_at' => $validated['pro_expires_at'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return back()->with('message', 'Пользователь успешно обновлен');
    }

    public function destroy(User $user): RedirectResponse
    {
        // Нельзя удалить самого себя
        if ($user->id === auth()->id()) {
            return back()->withErrors([
                'error' => 'Вы не можете удалить свой собственный аккаунт'
            ]);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('message', 'Пользователь успешно удален');
    }
}
