<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Product;
use App\Models\WaterIntake;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class FavoriteController extends Controller
{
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
                ->get();

            // Получить водный баланс за сегодня
            $waterIntake = WaterIntake::where('user_id', $request->user()->id)
                ->whereDate('date', today())
                ->sum('amount_ml');
        } else {
            // Для гостей - из session (базовая информация)
            $favoriteIds = $request->session()->get('guest_favorites', []);
            $guestCompleted = $request->session()->get('guest_favorites_completed', []);
            $today = today()->toDateString();
            $completedToday = $guestCompleted[$today] ?? [];
            
            if (!empty($favoriteIds)) {
                $products = Product::with('categories')
                    ->whereIn('id', $favoriteIds)
                    ->get();
                
                // Создать фейковые Favorite объекты для гостей
                $favorites = $products->map(function ($product) use ($completedToday) {
                    $favorite = new Favorite();
                    $favorite->id = $product->id; // Используем product_id как id для гостей
                    $favorite->product = $product;
                    $favorite->time_of_day = 'morning'; // по умолчанию утро
                    $favorite->dosage = '1 капсула';
                    $favorite->intake_condition = 'во время еды';
                    $favorite->total_quantity = 60;
                    $favorite->remaining_quantity = 60;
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

    public function toggleComplete(Request $request, int $favoriteId): RedirectResponse
    {
        if ($request->user()) {
            $favorite = Favorite::where('id', $favoriteId)
                ->where('user_id', $request->user()->id)
                ->firstOrFail();

            $favorite->update([
                'completed_today' => !$favorite->completed_today,
            ]);
        } else {
            // Для гостей - в session
            $guestCompleted = $request->session()->get('guest_favorites_completed', []);
            $today = today()->toDateString();
            
            // Инициализируем массив для сегодняшнего дня если его нет
            if (!isset($guestCompleted[$today])) {
                $guestCompleted[$today] = [];
            }
            
            // Toggle completed status
            $key = array_search($favoriteId, $guestCompleted[$today]);
            if ($key !== false) {
                unset($guestCompleted[$today][$key]);
                $guestCompleted[$today] = array_values($guestCompleted[$today]);
            } else {
                $guestCompleted[$today][] = $favoriteId;
            }
            
            $request->session()->put('guest_favorites_completed', $guestCompleted);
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
