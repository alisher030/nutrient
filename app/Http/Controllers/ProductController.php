<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SanitizesUtf8;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

final class ProductController extends Controller
{
    use SanitizesUtf8;
    public function index(): Response
    {
        $products = Product::with('categories')
            ->paginate(12);

        return Inertia::render('Products/Index', [
            'products' => $products,
        ]);
    }

    public function show(string $slug): Response
    {
        $product = Product::with(['categories', 'nutrients'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Related products (same categories)
        $relatedProducts = Product::with('categories')
            ->whereHas('categories', function ($query) use ($product) {
                $query->whereIn('categories.id', $product->categories->pluck('id'));
            })
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        // Get protocols where this product is used
        $protocols = $product->protocols()
            ->withCount('products')
            ->limit(5)
            ->get()
            ->map(function ($protocol) {
                return [
                    'id' => $protocol->id,
                    'title' => $protocol->title,
                    'subtitle' => $protocol->subtitle,
                    'description' => $protocol->description,
                    'gradient_from' => $protocol->gradient_from,
                    'gradient_to' => $protocol->gradient_to,
                    'icon' => $protocol->icon,
                    'products_count' => $protocol->products_count,
                ];
            });

        // Get reviews with user information
        $reviews = $product->reviews()
            ->with('user')
            ->latest()
            ->get()
            ->map(function ($review) {
                return [
                    'id' => $review->id,
                    'rating' => $review->rating,
                    'comment' => $review->comment,
                    'is_verified_purchase' => $review->is_verified_purchase,
                    'created_at' => $review->created_at->format('d.m.Y'),
                    'created_at_human' => $review->created_at->diffForHumans(),
                    'user' => [
                        'id' => $review->user->id,
                        'name' => $review->user->name,
                        'avatar' => $review->user->avatar,
                        'is_verified' => $review->user->is_verified ?? false,
                    ],
                    'can_delete' => auth()->check() && (
                        auth()->id() === $review->user_id || 
                        auth()->user()->isAdmin()
                    ),
                ];
            });

        // Check if current user has already reviewed
        $userHasReviewed = auth()->check() 
            ? $product->reviews()->where('user_id', auth()->id())->exists()
            : false;

        // Get product sources (scientific links)
        $sources = $product->productSources()->get()->map(function ($source) {
            return [
                'id' => $source->id,
                'title' => $source->title,
                'url' => $source->url,
                'description' => $source->description,
            ];
        });

        // Get product synergies
        $synergies = $product->productSynergies()->get()->map(function ($synergy) {
            $synergyProduct = Product::find($synergy->synergy_product_id);
            return [
                'id' => $synergy->id,
                'product_id' => $synergy->product_id,
                'synergy_product_id' => $synergy->synergy_product_id,
                'synergy_product_name' => $synergyProduct ? $synergyProduct->name : null,
                'synergy_product_slug' => $synergyProduct ? $synergyProduct->slug : null,
                'description' => $synergy->description,
            ];
        });

        return Inertia::render('Products/Show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'protocols' => $protocols,
            'reviews' => $reviews,
            'userHasReviewed' => $userHasReviewed,
            'sources' => $sources,
            'synergies' => $synergies,
        ]);
    }
}
