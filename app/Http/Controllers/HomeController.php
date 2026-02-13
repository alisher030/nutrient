<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SanitizesUtf8;
use App\Models\Product;
use App\Models\Nutrient;
use App\Models\Protocol;
use App\Models\Banner;
use App\Models\Category;
use Inertia\Inertia;
use Inertia\Response;

final class HomeController extends Controller
{
    use SanitizesUtf8;
    public function index(): Response
    {
        // Загружаем только необходимые поля для товаров
        $products = Product::with(['categories:id,name'])
            ->select('id', 'name', 'slug', 'form', 'price', 'image_url', 'rating', 'reviews_count', 'research_count')
            ->orderBy('rating', 'desc')
            ->orderBy('reviews_count', 'desc')
            ->limit(20)
            ->get();

        $nutrients = Nutrient::select('id', 'name', 'slug', 'icon', 'color')->limit(8)->get();

        $protocols = Protocol::select('id', 'title', 'subtitle', 'icon', 'gradient_from', 'gradient_to')->limit(2)->get();

        $banners = Banner::select('id', 'title', 'description', 'link_url', 'link_text', 'gradient_from', 'gradient_to', 'icon')
            ->where('is_active', true)
            ->orderBy('order')
            ->limit(5)
            ->get();

        $categories = Category::select('id', 'name', 'slug')->get();

        return Inertia::render('Home', [
            'products' => $products,
            'nutrients' => $nutrients,
            'protocols' => $protocols,
            'banners' => $banners,
            'categories' => $categories,
        ]);
    }
}

