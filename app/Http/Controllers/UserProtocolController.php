<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\UserProtocol;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class UserProtocolController extends Controller
{
    public function index(Request $request): Response
    {
        $protocols = $request->user()
            ->userProtocols()
            ->withCount('products')
            ->latest()
            ->get()
            ->map(fn($protocol) => [
                'id' => $protocol->id,
                'title' => $protocol->title,
                'description' => $protocol->description,
                'gradient_from' => $protocol->gradient_from,
                'gradient_to' => $protocol->gradient_to,
                'icon' => $protocol->icon,
                'products_count' => $protocol->products_count,
                'created_at' => $protocol->created_at->format('d.m.Y'),
            ]);

        return Inertia::render('UserProtocols/Index', [
            'protocols' => $protocols,
        ]);
    }

    public function create(): Response
    {
        $products = Product::select('id', 'name', 'slug', 'category_id')
            ->with('category:id,name')
            ->get()
            ->map(fn($product) => [
                'id' => $product->id,
                'name' => $product->name,
                'category' => $product->category?->name,
            ]);

        return Inertia::render('UserProtocols/Create', [
            'products' => $products,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Дополнительная проверка роли
        if (!$request->user()->isNutritionist() && !$request->user()->isAdmin()) {
            abort(403, 'Только нутрициологи могут создавать протоколы');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'gradient_from' => ['required', 'string', 'max:50'],
            'gradient_to' => ['required', 'string', 'max:50'],
            'icon' => ['required', 'string', 'max:100'],
            'product_ids' => ['required', 'array', 'min:1'],
            'product_ids.*' => ['exists:products,id'],
        ]);

        $protocol = $request->user()->userProtocols()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'gradient_from' => $validated['gradient_from'],
            'gradient_to' => $validated['gradient_to'],
            'icon' => $validated['icon'],
        ]);

        // Добавляем продукты с порядковыми номерами
        foreach ($validated['product_ids'] as $index => $productId) {
            $protocol->products()->attach($productId, ['order' => $index]);
        }

        return redirect()->route('profile.show')
            ->with('message', 'Протокол успешно создан!');
    }

    public function edit(UserProtocol $userProtocol): Response
    {
        // Проверка прав доступа
        if ($userProtocol->user_id !== auth()->id()) {
            abort(403);
        }

        $products = Product::select('id', 'name', 'slug', 'category_id')
            ->with('category:id,name')
            ->get()
            ->map(fn($product) => [
                'id' => $product->id,
                'name' => $product->name,
                'category' => $product->category?->name,
            ]);

        $protocolProducts = $userProtocol->products()
            ->get()
            ->map(fn($product) => [
                'id' => $product->id,
                'name' => $product->name,
                'order' => $product->pivot->order,
            ]);

        return Inertia::render('UserProtocols/Edit', [
            'protocol' => [
                'id' => $userProtocol->id,
                'title' => $userProtocol->title,
                'description' => $userProtocol->description,
                'gradient_from' => $userProtocol->gradient_from,
                'gradient_to' => $userProtocol->gradient_to,
                'icon' => $userProtocol->icon,
            ],
            'products' => $products,
            'selectedProducts' => $protocolProducts,
        ]);
    }

    public function update(Request $request, UserProtocol $userProtocol): RedirectResponse
    {
        // Проверка прав доступа
        if ($userProtocol->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'gradient_from' => ['required', 'string', 'max:50'],
            'gradient_to' => ['required', 'string', 'max:50'],
            'icon' => ['required', 'string', 'max:100'],
            'product_ids' => ['required', 'array', 'min:1'],
            'product_ids.*' => ['exists:products,id'],
        ]);

        $userProtocol->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'gradient_from' => $validated['gradient_from'],
            'gradient_to' => $validated['gradient_to'],
            'icon' => $validated['icon'],
        ]);

        // Обновляем продукты
        $userProtocol->products()->detach();
        foreach ($validated['product_ids'] as $index => $productId) {
            $userProtocol->products()->attach($productId, ['order' => $index]);
        }

        return back()->with('message', 'Протокол успешно обновлен!');
    }

    public function destroy(UserProtocol $userProtocol): RedirectResponse
    {
        // Проверка прав доступа
        if ($userProtocol->user_id !== auth()->id()) {
            abort(403);
        }

        $userProtocol->delete();

        return redirect()->route('profile.show')
            ->with('message', 'Протокол успешно удален');
    }
}
