<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductSource;
use App\Models\ProductSynergy;
use App\Models\Category;
use App\Models\Nutrient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

final class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Product::with('categories');

        // Поиск
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Фильтр по категории
        if ($categoryId = $request->input('category')) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        $products = $query->latest()
            ->paginate(20)
            ->through(fn($product) => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'form' => $product->form,
                'price' => $product->price,
                'rating' => $product->rating,
                'research_count' => $product->research_count,
                'reviews_count' => $product->reviews_count,
                'categories' => $product->categories->map(fn($cat) => [
                    'id' => $cat->id,
                    'name' => $cat->name,
                ])->toArray(),
            ]);

        $categories = Category::select('id', 'name')->orderBy('name')->get();

        return Inertia::render('Admin/Products/Index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category']),
        ]);
    }

    public function create(): Response
    {
        $categories = Category::select('id', 'name')->orderBy('name')->get();
        $allProducts = Product::select('id', 'name')->orderBy('name')->get();
        $nutrients = Nutrient::select('id', 'name')->orderBy('name')->get();

        return Inertia::render('Admin/Products/Create', [
            'categories' => $categories,
            'allProducts' => $allProducts,
            'nutrients' => $nutrients,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'form' => ['nullable', 'string', 'max:255'],
            'category_type' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'why_important' => ['nullable', 'string'],
            'key_functions' => ['nullable', 'string'],
            'sources' => ['nullable', 'string'],
            'food_sources' => ['nullable', 'string'],
            'safety_risks' => ['nullable', 'string'],
            'synergies' => ['nullable', 'string'],
            'scientific_conclusion' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'research_count' => ['nullable', 'integer', 'min:0'],
            'reviews_count' => ['nullable', 'integer', 'min:0'],
            'dosage' => ['nullable', 'string', 'max:255'],
            'time_of_day' => ['nullable', 'string', 'max:255'],
            'intake_notes' => ['nullable', 'string', 'max:255'],
            'capsules_count' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['exists:categories,id'],
            'product_sources' => ['nullable', 'array'],
            'product_sources.*.title' => ['required', 'string', 'max:255'],
            'product_sources.*.url' => ['required', 'string', 'max:500'],
            'product_sources.*.description' => ['nullable', 'string'],
            'product_synergies' => ['nullable', 'array'],
            'product_synergies.*.synergy_product_id' => ['required', 'exists:products,id'],
            'product_synergies.*.description' => ['nullable', 'string'],
            'nutrients' => ['nullable', 'array'],
            'nutrients.*.nutrient_id' => ['required', 'exists:nutrients,id'],
            'nutrients.*.amount' => ['nullable', 'string', 'max:50'],
            'nutrients.*.unit' => ['nullable', 'string', 'max:50'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        // Обработка загрузки изображения
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }

        $product = Product::create($validated);

        // Привязываем категории
        if (!empty($validated['category_ids'])) {
            $product->categories()->sync($validated['category_ids']);
        }

        // Сохраняем источники
        if (!empty($validated['product_sources'])) {
            foreach ($validated['product_sources'] as $source) {
                $product->productSources()->create($source);
            }
        }

        // Сохраняем синергии
        if (!empty($validated['product_synergies'])) {
            foreach ($validated['product_synergies'] as $synergy) {
                $product->productSynergies()->create($synergy);
            }
        }

        // Сохраняем нутриенты
        if (!empty($validated['nutrients'])) {
            $nutrientsData = [];
            foreach ($validated['nutrients'] as $nutrient) {
                $nutrientsData[$nutrient['nutrient_id']] = [
                    'amount' => $nutrient['amount'] ?? null,
                    'unit' => $nutrient['unit'] ?? null,
                ];
            }
            $product->nutrients()->sync($nutrientsData);
        }

        return redirect()->route('admin.products.index')
            ->with('message', 'Товар успешно создан');
    }

    public function edit(Product $product): Response
    {
        $categories = Category::select('id', 'name')->orderBy('name')->get();
        $allProducts = Product::select('id', 'name')->where('id', '!=', $product->id)->orderBy('name')->get();
        $nutrients = Nutrient::select('id', 'name')->orderBy('name')->get();

        return Inertia::render('Admin/Products/Edit', [
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'form' => $product->form,
                'category_type' => $product->category_type,
                'description' => $product->description,
                'why_important' => $product->why_important,
                'key_functions' => $product->key_functions,
                'sources' => $product->sources,
                'food_sources' => $product->food_sources,
                'safety_risks' => $product->safety_risks,
                'synergies' => $product->synergies,
                'scientific_conclusion' => $product->scientific_conclusion,
                'price' => $product->price,
                'image_url' => $product->image_url,
                'rating' => $product->rating,
                'research_count' => $product->research_count,
                'reviews_count' => $product->reviews_count,
                'dosage' => $product->dosage,
                'time_of_day' => $product->time_of_day,
                'intake_notes' => $product->intake_notes,
                'capsules_count' => $product->capsules_count,
                'category_ids' => $product->categories->pluck('id')->toArray(),
                'product_sources' => $product->productSources->map(fn($source) => [
                    'id' => $source->id,
                    'title' => $source->title,
                    'url' => $source->url,
                    'description' => $source->description,
                ])->toArray(),
                'product_synergies' => $product->productSynergies()->with('synergyProduct')->get()->map(fn($synergy) => [
                    'id' => $synergy->id,
                    'synergy_product_id' => $synergy->synergy_product_id,
                    'synergy_product_name' => $synergy->synergyProduct->name,
                    'description' => $synergy->description,
                ])->toArray(),
                'nutrients' => $product->nutrients->map(fn($nutrient) => [
                    'nutrient_id' => $nutrient->id,
                    'nutrient_name' => $nutrient->name,
                    'amount' => $nutrient->pivot->amount,
                    'unit' => $nutrient->pivot->unit,
                ])->toArray(),
            ],
            'categories' => $categories,
            'allProducts' => $allProducts,
            'nutrients' => $nutrients,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'form' => ['nullable', 'string', 'max:255'],
            'category_type' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'why_important' => ['nullable', 'string'],
            'key_functions' => ['nullable', 'string'],
            'sources' => ['nullable', 'string'],
            'food_sources' => ['nullable', 'string'],
            'safety_risks' => ['nullable', 'string'],
            'synergies' => ['nullable', 'string'],
            'scientific_conclusion' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'max:5120'], // 5MB max
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'research_count' => ['nullable', 'integer', 'min:0'],
            'reviews_count' => ['nullable', 'integer', 'min:0'],
            'dosage' => ['nullable', 'string', 'max:255'],
            'time_of_day' => ['nullable', 'string', 'max:255'],
            'intake_notes' => ['nullable', 'string', 'max:255'],
            'capsules_count' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['exists:categories,id'],
            'product_sources' => ['nullable', 'array'],
            'product_sources.*.id' => ['nullable', 'exists:product_sources,id'],
            'product_sources.*.title' => ['required', 'string', 'max:255'],
            'product_sources.*.url' => ['required', 'string', 'max:500'],
            'product_sources.*.description' => ['nullable', 'string'],
            'product_synergies' => ['nullable', 'array'],
            'product_synergies.*.id' => ['nullable', 'exists:product_synergies,id'],
            'product_synergies.*.synergy_product_id' => ['required', 'exists:products,id'],
            'product_synergies.*.description' => ['nullable', 'string'],
            'nutrients' => ['nullable', 'array'],
            'nutrients.*.nutrient_id' => ['required', 'exists:nutrients,id'],
            'nutrients.*.amount' => ['nullable', 'string', 'max:50'],
            'nutrients.*.unit' => ['nullable', 'string', 'max:50'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        // Обработка загрузки изображения
        if ($request->hasFile('image')) {
            // Удаляем старое изображение если оно существует и это локальный файл
            if ($product->image_url && str_starts_with($product->image_url, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $product->image_url);
                Storage::disk('public')->delete($oldPath);
            }
            
            $path = $request->file('image')->store('products', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }

        $product->update($validated);

        // Обновляем категории
        if (isset($validated['category_ids'])) {
            $product->categories()->sync($validated['category_ids']);
        }

        // Обновляем источники
        $existingSourceIds = [];
        if (!empty($validated['product_sources'])) {
            foreach ($validated['product_sources'] as $sourceData) {
                if (isset($sourceData['id'])) {
                    // Обновляем существующий источник
                    $source = ProductSource::find($sourceData['id']);
                    if ($source && $source->product_id === $product->id) {
                        $source->update($sourceData);
                        $existingSourceIds[] = $source->id;
                    }
                } else {
                    // Создаем новый источник
                    $source = $product->productSources()->create($sourceData);
                    $existingSourceIds[] = $source->id;
                }
            }
        }
        // Удаляем источники, которых нет в списке
        $product->productSources()->whereNotIn('id', $existingSourceIds)->delete();

        // Обновляем синергии
        $existingSynergyIds = [];
        if (!empty($validated['product_synergies'])) {
            foreach ($validated['product_synergies'] as $synergyData) {
                if (isset($synergyData['id'])) {
                    // Обновляем существующую синергию
                    $synergy = ProductSynergy::find($synergyData['id']);
                    if ($synergy && $synergy->product_id === $product->id) {
                        $synergy->update($synergyData);
                        $existingSynergyIds[] = $synergy->id;
                    }
                } else {
                    // Создаем новую синергию
                    $synergy = $product->productSynergies()->create($synergyData);
                    $existingSynergyIds[] = $synergy->id;
                }
            }
        }
        // Удаляем синергии, которых нет в списке
        $product->productSynergies()->whereNotIn('id', $existingSynergyIds)->delete();

        // Обновляем нутриенты
        if (isset($validated['nutrients'])) {
            $nutrientsData = [];
            foreach ($validated['nutrients'] as $nutrient) {
                $nutrientsData[$nutrient['nutrient_id']] = [
                    'amount' => $nutrient['amount'] ?? null,
                    'unit' => $nutrient['unit'] ?? null,
                ];
            }
            $product->nutrients()->sync($nutrientsData);
        } else {
            $product->nutrients()->detach();
        }

        return back()->with('message', 'Товар успешно обновлен');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('message', 'Товар успешно удален');
    }
}
