<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SanitizesUtf8;
use App\Models\Favorite;
use App\Models\Product;
use App\Models\WaterIntake;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class FavoriteController extends Controller
{
    use SanitizesUtf8;

    public function index(Request $request): Response
    {
        $favorites = [];
        $waterIntake = 0;
        $waterGoal = 2500; // 2.5 литра по умолчанию

        if ($request->user()) {
            // Для авторизованных - из БД с полной информацией
            $favorites = $request->user()
                ->favorites()
                ->with('product.categories')
                ->orderBy('time_of_day')
                ->get()
                ->map(function ($favorite) {
                    // Clean only the product data
                    if ($favorite->product) {
                        $productData = $favorite->product->toArray();
                        $favorite->product = $this->sanitizeUtf8($productData);
                    }
                    return $favorite;
                });

            // Получить водный баланс за сегодня
            $waterIntake = WaterIntake::where('user_id', $request->user()->id)
                ->whereDate('date', today())
                ->sum('amount_ml');
        } else {
            // Для гостей - из session (базовая информация)
            $favoriteIds = $request->session()->get('guest_favorites', []);
            $guestCompleted = $request->session()->get('guest_favorites_completed', []);
            $guestRemaining = $request->session()->get('guest_favorites_remaining', []);
            $today = today()->toDateString();
            $completedToday = $guestCompleted[$today] ?? [];

            if (!empty($favoriteIds)) {
                $products = Product::with('categories')
                    ->whereIn('id', $favoriteIds)
                    ->get();

                // Создать фейковые Favorite объекты для гостей
                $favorites = $products->map(function ($product) use ($completedToday, $guestRemaining) {
                    $favorite = new Favorite();
                    $favorite->id = $product->id; // для гостей id = product_id (для toggleComplete)
                    $favorite->product = $this->sanitizeUtf8($product->toArray());
                    $favorite->time_of_day = 'morning';
                    $favorite->dosage = '1 капсула';
                    $favorite->intake_condition = 'во время еды';
                    $favorite->total_quantity = 60;
                    $favorite->remaining_quantity = (int) ($guestRemaining[(string) $product->id] ?? 60);
                    $favorite->completed_today = in_array($product->id, $completedToday);
                    return $favorite;
                });
            }

            // Водный баланс для гостей из session
            $waterIntake = $request->session()->get('guest_water_intake', 0);
        }

        // Подсчет выполненных задач
        $completedCount = collect($favorites)->where('completed_today', true)->count();
        $totalCount = count($favorites);
        $completionPercentage = $totalCount > 0 ? round(($completedCount / $totalCount) * 100) : 0;

        return Inertia::render('MyPlan/Index', [
            'favorites' => $favorites,
            'waterIntake' => $waterIntake,
            'waterGoal' => $waterGoal,
            'completionPercentage' => $completionPercentage,
        ]);
    }

    public function toggle(Request $request, int $productId): RedirectResponse
    {
        $product = Product::findOrFail($productId);
        
        if ($request->user()) {
            // Для авторизованных - в БД
            $favorite = Favorite::where('user_id', $request->user()->id)
                ->where('product_id', $productId)
                ->first();

            if ($favorite) {
                $favorite->delete();
                $message = 'Товар удален из плана';
            } else {
                Favorite::create([
                    'user_id' => $request->user()->id,
                    'product_id' => $productId,
                    'time_of_day' => 'morning',
                    'dosage' => '1 капсула',
                    'intake_condition' => 'во время еды',
                    'total_quantity' => 60,
                    'remaining_quantity' => 60,
                ]);
                $message = 'Товар добавлен в план';
            }
        } else {
            // Для гостей - в session
            $guestFavorites = $request->session()->get('guest_favorites', []);
            
            $key = array_search($productId, $guestFavorites);
            
            if ($key !== false) {
                unset($guestFavorites[$key]);
                $guestFavorites = array_values($guestFavorites); // Reindex
                $message = 'Товар удален из плана';
            } else {
                $guestFavorites[] = $productId;
                $message = 'Товар добавлен в план';
            }
            
            $request->session()->put('guest_favorites', $guestFavorites);
        }

        return back()->with('message', $message);
    }

    public function addBulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_ids' => 'required|array',
            'product_ids.*' => 'required|integer|exists:products,id',
        ]);

        $addedCount = 0;

        if ($request->user()) {
            // Для авторизованных - в БД
            foreach ($validated['product_ids'] as $productId) {
                $exists = Favorite::where('user_id', $request->user()->id)
                    ->where('product_id', $productId)
                    ->exists();

                if (!$exists) {
                    Favorite::create([
                        'user_id' => $request->user()->id,
                        'product_id' => $productId,
                        'time_of_day' => 'morning',
                        'dosage' => '1 капсула',
                        'intake_condition' => 'во время еды',
                        'total_quantity' => 60,
                        'remaining_quantity' => 60,
                    ]);
                    $addedCount++;
                }
            }
        } else {
            // Для гостей - в session
            $guestFavorites = $request->session()->get('guest_favorites', []);
            
            foreach ($validated['product_ids'] as $productId) {
                if (!in_array($productId, $guestFavorites)) {
                    $guestFavorites[] = $productId;
                    $addedCount++;
                }
            }
            
            $request->session()->put('guest_favorites', $guestFavorites);
        }

        $message = $addedCount > 0 
            ? "Добавлено {$addedCount} товаров в план" 
            : 'Все товары уже в плане';

        return back()->with('message', $message);
    }

    public function clearAll(Request $request): RedirectResponse
    {
        if ($request->user()) {
            Favorite::where('user_id', $request->user()->id)->delete();
        } else {
            $request->session()->forget('guest_favorites');
            $request->session()->forget('guest_favorites_completed');
        }

        return back()->with('message', 'План очищен');
    }

    public function toggleComplete(Request $request, int $favoriteId): RedirectResponse
    {
        if ($request->user()) {
            $favorite = Favorite::where('id', $favoriteId)
                ->where('user_id', $request->user()->id)
                ->firstOrFail();

            $wasCompleted = $favorite->completed_today;
            $favorite->completed_today = !$wasCompleted;

            // При постановке галочки — минус 1 капсула из остатка; при снятии — плюс 1
            if ($favorite->completed_today) {
                if ($favorite->remaining_quantity > 0) {
                    $favorite->decrement('remaining_quantity');
                }
            } else {
                if ($favorite->remaining_quantity < $favorite->total_quantity) {
                    $favorite->increment('remaining_quantity');
                }
            }
            $favorite->save();
        } else {
            // Для гостей — в session (favoriteId у гостей = product_id)
            $productId = $favoriteId;
            $guestCompleted = $request->session()->get('guest_favorites_completed', []);
            $guestRemaining = $request->session()->get('guest_favorites_remaining', []);
            $today = today()->toDateString();

            if (!isset($guestCompleted[$today])) {
                $guestCompleted[$today] = [];
            }

            $key = array_search($productId, $guestCompleted[$today]);
            if ($key !== false) {
                unset($guestCompleted[$today][$key]);
                $guestCompleted[$today] = array_values($guestCompleted[$today]);
                // Сняли галочку — вернуть 1 капсулу
                $total = 60;
                $current = $guestRemaining[(string) $productId] ?? $total;
                if ($current < $total) {
                    $guestRemaining[(string) $productId] = $current + 1;
                }
            } else {
                $guestCompleted[$today][] = $productId;
                // Поставили галочку — убрать 1 капсулу
                $total = 60;
                $current = $guestRemaining[(string) $productId] ?? $total;
                if ($current > 0) {
                    $guestRemaining[(string) $productId] = $current - 1;
                }
            }

            $request->session()->put('guest_favorites_completed', $guestCompleted);
            $request->session()->put('guest_favorites_remaining', $guestRemaining);
        }

        return back();
    }

    public function addWater(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => 'required|integer|min:1|max:1000',
        ]);

        if ($request->user()) {
            WaterIntake::create([
                'user_id' => $request->user()->id,
                'amount_ml' => $validated['amount'],
                'date' => today(),
            ]);
        } else {
            // Для гостей - в session
            $current = $request->session()->get('guest_water_intake', 0);
            $request->session()->put('guest_water_intake', $current + $validated['amount']);
        }

        return back();
    }

    public function reorder(Request $request, int $productId): RedirectResponse
    {
        if ($request->user()) {
            $favorite = Favorite::where('user_id', $request->user()->id)
                ->where('product_id', $productId)
                ->firstOrFail();

            // Уменьшаем остаток на 1 капсулу в день
            if ($favorite->remaining_quantity > 0) {
                $favorite->decrement('remaining_quantity');
            }
        }

        return back()->with('message', 'Заказ оформлен');
    }
}
