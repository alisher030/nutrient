<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Protocol;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class ProtocolController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Protocol::withCount('products');

        // Поиск
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%");
            });
        }

        $protocols = $query->latest()
            ->paginate(20)
            ->through(fn($protocol) => [
                'id' => $protocol->id,
                'title' => $protocol->title,
                'subtitle' => $protocol->subtitle,
                'icon' => $protocol->icon,
                'gradient_from' => $protocol->gradient_from,
                'gradient_to' => $protocol->gradient_to,
                'products_count' => $protocol->products_count,
                'created_at' => $protocol->created_at->format('d.m.Y H:i'),
            ]);

        return Inertia::render('Admin/Protocols/Index', [
            'protocols' => $protocols,
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(): Response
    {
        $products = Product::select('id', 'name', 'form', 'price')
            ->orderBy('name')
            ->get();

        return Inertia::render('Admin/Protocols/Create', [
            'products' => $products,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'gradient_from' => ['nullable', 'string', 'max:50'],
            'gradient_to' => ['nullable', 'string', 'max:50'],
            'icon' => ['nullable', 'string', 'max:50'],
            'products' => ['nullable', 'array'],
            'products.*.product_id' => ['required', 'exists:products,id'],
            'products.*.order' => ['nullable', 'integer', 'min:0'],
            'products.*.dosage' => ['nullable', 'string', 'max:255'],
            'products.*.time_of_day' => ['nullable'],
            'products.*.notes' => ['nullable', 'string'],
        ]);

        $protocol = Protocol::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'gradient_from' => $validated['gradient_from'] ?? 'blue-400',
            'gradient_to' => $validated['gradient_to'] ?? 'purple-600',
            'icon' => $validated['icon'] ?? 'science',
        ]);

        // Привязываем продукты
        if (!empty($validated['products'])) {
            foreach ($validated['products'] as $index => $productData) {
                // Преобразуем массив времени приема в строку
                $timeOfDay = null;
                if (!empty($productData['time_of_day'])) {
                    $timeOfDay = is_array($productData['time_of_day']) 
                        ? implode(', ', $productData['time_of_day'])
                        : $productData['time_of_day'];
                }
                
                // Преобразуем массив примечаний в строку
                $notes = null;
                if (!empty($productData['notes'])) {
                    $notes = is_array($productData['notes']) 
                        ? implode(', ', $productData['notes'])
                        : $productData['notes'];
                }
                
                $protocol->products()->attach($productData['product_id'], [
                    'order' => $productData['order'] ?? $index,
                    'dosage' => $productData['dosage'] ?? null,
                    'time_of_day' => $timeOfDay,
                    'notes' => $notes,
                ]);
            }
        }

        return redirect()->route('admin.protocols.index')
            ->with('message', 'Протокол успешно создан');
    }

    public function edit(Protocol $protocol): Response
    {
        $products = Product::select('id', 'name', 'form', 'price')
            ->orderBy('name')
            ->get();

        $protocolProducts = $protocol->products->map(function($product) {
            // Преобразуем строку времени приема обратно в массив
            $timeOfDay = [];
            if ($product->pivot->time_of_day) {
                $timeOfDay = array_map('trim', explode(',', $product->pivot->time_of_day));
            }
            
            // Преобразуем строку примечаний обратно в массив
            $notes = [];
            if ($product->pivot->notes) {
                $notes = array_map('trim', explode(',', $product->pivot->notes));
            }
            
            return [
                'product_id' => $product->id,
                'name' => $product->name,
                'form' => $product->form,
                'order' => $product->pivot->order,
                'dosage' => $product->pivot->dosage,
                'time_of_day' => $timeOfDay,
                'notes' => $notes,
            ];
        })->toArray();

        return Inertia::render('Admin/Protocols/Edit', [
            'protocol' => [
                'id' => $protocol->id,
                'title' => $protocol->title,
                'subtitle' => $protocol->subtitle,
                'description' => $protocol->description,
                'gradient_from' => $protocol->gradient_from,
                'gradient_to' => $protocol->gradient_to,
                'icon' => $protocol->icon,
                'products' => $protocolProducts,
            ],
            'products' => $products,
        ]);
    }

    public function update(Request $request, Protocol $protocol): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'gradient_from' => ['nullable', 'string', 'max:50'],
            'gradient_to' => ['nullable', 'string', 'max:50'],
            'icon' => ['nullable', 'string', 'max:50'],
            'products' => ['nullable', 'array'],
            'products.*.product_id' => ['required', 'exists:products,id'],
            'products.*.order' => ['nullable', 'integer', 'min:0'],
            'products.*.dosage' => ['nullable', 'string', 'max:255'],
            'products.*.time_of_day' => ['nullable'],
            'products.*.notes' => ['nullable', 'string'],
        ]);

        $protocol->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'gradient_from' => $validated['gradient_from'] ?? 'blue-400',
            'gradient_to' => $validated['gradient_to'] ?? 'purple-600',
            'icon' => $validated['icon'] ?? 'science',
        ]);

        // Обновляем продукты
        $protocol->products()->detach();
        if (!empty($validated['products'])) {
            foreach ($validated['products'] as $index => $productData) {
                // Преобразуем массив времени приема в строку
                $timeOfDay = null;
                if (!empty($productData['time_of_day'])) {
                    $timeOfDay = is_array($productData['time_of_day']) 
                        ? implode(', ', $productData['time_of_day'])
                        : $productData['time_of_day'];
                }
                
                // Преобразуем массив примечаний в строку
                $notes = null;
                if (!empty($productData['notes'])) {
                    $notes = is_array($productData['notes']) 
                        ? implode(', ', $productData['notes'])
                        : $productData['notes'];
                }
                
                $protocol->products()->attach($productData['product_id'], [
                    'order' => $productData['order'] ?? $index,
                    'dosage' => $productData['dosage'] ?? null,
                    'time_of_day' => $timeOfDay,
                    'notes' => $notes,
                ]);
            }
        }

        return back()->with('message', 'Протокол успешно обновлен');
    }

    public function destroy(Protocol $protocol): RedirectResponse
    {
        $protocol->delete();

        return redirect()->route('admin.protocols.index')
            ->with('message', 'Протокол успешно удален');
    }
}
