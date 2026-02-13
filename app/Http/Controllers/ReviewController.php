<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class ReviewController extends Controller
{
    public function store(Request $request, int $productId): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $product = Product::findOrFail($productId);
        $user = $request->user();

        // Проверяем, не оставлял ли пользователь уже отзыв
        $existingReview = Review::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existingReview) {
            return back()->with('error', 'Вы уже оставили отзыв на этот товар');
        }

        Review::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'is_verified_purchase' => false, // Можно добавить логику проверки покупки
        ]);

        // Пересчитываем средний рейтинг
        $this->updateProductRating($product);

        return back()->with('success', 'Спасибо за ваш отзыв!');
    }

    public function destroy(Request $request, int $reviewId): RedirectResponse
    {
        $review = Review::findOrFail($reviewId);
        
        // Проверяем, что пользователь может удалить отзыв (свой или админ)
        if ($review->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return back()->with('error', 'У вас нет прав для удаления этого отзыва');
        }

        $product = $review->product;
        $review->delete();

        // Пересчитываем средний рейтинг
        $this->updateProductRating($product);

        return back()->with('success', 'Отзыв удален');
    }

    private function updateProductRating(Product $product): void
    {
        $reviews = Review::where('product_id', $product->id)->get();
        
        if ($reviews->count() > 0) {
            $averageRating = $reviews->avg('rating');
            $product->update([
                'rating' => round($averageRating, 2),
                'reviews_count' => $reviews->count(),
            ]);
        } else {
            $product->update([
                'rating' => 0,
                'reviews_count' => 0,
            ]);
        }
    }
}
