<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nutrient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

final class NutrientController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Nutrient::query();

        // Поиск
        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        $nutrients = $query->orderBy('name')
                          ->paginate(20)
                          ->withQueryString();

        return Inertia::render('Admin/Nutrients/Index', [
            'nutrients' => $nutrients,
            'filters' => $request->only('search'),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Nutrients/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:500'],
            'benefits' => ['required', 'string'],
            'usage' => ['required', 'string'],
            'sources' => ['required', 'string'],
            'icon' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        // Генерируем slug
        $validated['slug'] = Str::slug($validated['name']);

        Nutrient::create($validated);

        return redirect()
            ->route('admin.nutrients.index')
            ->with('message', 'Нутриент успешно создан');
    }

    public function edit(Nutrient $nutrient): Response
    {
        return Inertia::render('Admin/Nutrients/Edit', [
            'nutrient' => $nutrient,
        ]);
    }

    public function update(Request $request, Nutrient $nutrient): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:500'],
            'benefits' => ['required', 'string'],
            'usage' => ['required', 'string'],
            'sources' => ['required', 'string'],
            'icon' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        // Обновляем slug при изменении названия
        $validated['slug'] = Str::slug($validated['name']);

        $nutrient->update($validated);

        return redirect()
            ->route('admin.nutrients.index')
            ->with('message', 'Нутриент успешно обновлен');
    }

    public function destroy(Nutrient $nutrient): RedirectResponse
    {
        $nutrient->delete();

        return redirect()
            ->route('admin.nutrients.index')
            ->with('message', 'Нутриент успешно удален');
    }
}
