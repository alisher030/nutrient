<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Nutrient;
use Inertia\Inertia;
use Inertia\Response;

final class NutrientController extends Controller
{
    public function index(): Response
    {
        $nutrients = Nutrient::orderBy('name')->get();

        return Inertia::render('Nutrient/Index', [
            'nutrients' => $nutrients,
        ]);
    }

    public function show(string $slug): Response
    {
        $nutrient = Nutrient::where('slug', $slug)->firstOrFail();
        
        $allProducts = $nutrient->products()
            ->with('categories')
            ->get();

        // Группировка товаров по форме выпуска
        $groupedProducts = $allProducts->groupBy('form')->map(function ($products, $form) {
            return [
                'form' => $form ?: 'Без группы',
                'products' => $products->values(),
            ];
        })->values();

        return Inertia::render('Nutrient/Show', [
            'nutrient' => $nutrient,
            'groupedProducts' => $groupedProducts,
            'totalProducts' => $allProducts->count(),
        ]);
    }
}
