<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Nutrient;
use App\Models\Protocol;
use App\Models\Banner;
use App\Models\Category;
use Inertia\Inertia;
use Inertia\Response;

final class HomeController extends Controller
{
    public function index(): Response
    {
        $products = Product::with('categories')
            ->orderBy('rating', 'desc')
            ->orderBy('reviews_count', 'desc')
            ->limit(20)
            ->get();

        $nutrients = Nutrient::limit(8)->get();

        $protocols = Protocol::limit(2)->get();

        $banners = Banner::where('is_active', true)
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->get();

        $categories = Category::all();

        return Inertia::render('Home', [
            'products' => $products,
            'nutrients' => $nutrients,
            'protocols' => $protocols,
            'banners' => $banners,
            'categories' => $categories,
        ]);
    }
}

