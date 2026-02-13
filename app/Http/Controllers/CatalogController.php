<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SanitizesUtf8;
use App\Models\Product;
use App\Models\Nutrient;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class CatalogController extends Controller
{
    use SanitizesUtf8;
    public function index(Request $request): Response
    {
        $query = Product::query()->with(['categories:id,name,slug']);

        if ($search = $request->get('search')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($category = $request->get('category')) {
            $query->whereHas('categories', function($q) use ($category) {
                $q->where('slug', $category);
            });
        }

        if ($sort = $request->get('sort')) {
            match($sort) {
                'price_asc' => $query->orderBy('price', 'asc'),
                'price_desc' => $query->orderBy('price', 'desc'),
                'rating' => $query->orderBy('rating', 'desc'),
                'research' => $query->orderBy('research_count', 'desc'),
                default => $query->orderBy('created_at', 'desc'),
            };
        }

        // Выбираем только необходимые поля для каталога
        $products = $query->select('id', 'name', 'slug', 'form', 'price', 'image_url', 'rating', 'reviews_count', 'research_count')
                          ->paginate(24)
                          ->withQueryString();
        
        // Выбираем только поля для отображения нутриентов
        $nutrients = Nutrient::select('id', 'name', 'slug', 'icon', 'color')->get();

        return Inertia::render('Catalog/Index', [
            'products' => $products,
            'nutrients' => $nutrients,
            'filters' => [
                'search' => $search ?? '',
                'category' => $category ?? '',
                'sort' => $sort ?? '',
            ],
        ]);
    }
}
