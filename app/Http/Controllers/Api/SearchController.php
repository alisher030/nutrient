<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class SearchController extends Controller
{
    public function products(Request $request): JsonResponse
    {
        $query = $request->input('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([
                'products' => [],
                'total' => 0,
            ]);
        }

        // Поиск по продуктам
        $productsQuery = Product::query()
            ->select('id', 'name', 'slug', 'description', 'price', 'image_url', 'rating', 'research_count')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            });

        // Получаем общее количество
        $total = $productsQuery->count();

        // Ограничиваем до 6 результатов для dropdown
        $products = $productsQuery
            ->orderBy('rating', 'desc')
            ->orderBy('reviews_count', 'desc')
            ->limit(6)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->description ?? '',
                    'price' => (float) $product->price,
                    'image_url' => $product->image_url,
                    'rating' => round((float) ($product->rating ?? 0), 1),
                    'research_count' => (int) ($product->research_count ?? 0),
                ];
            });

        return response()->json([
            'products' => $products,
            'total' => $total,
        ]);
    }
}
