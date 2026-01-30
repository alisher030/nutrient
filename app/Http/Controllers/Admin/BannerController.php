<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class BannerController extends Controller
{
    public function index(): Response
    {
        $banners = Banner::orderBy('order')->orderBy('created_at', 'desc')->get();

        return Inertia::render('Admin/Banners/Index', [
            'banners' => $banners,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Banners/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link_url' => 'nullable|url|max:255',
            'link_text' => 'nullable|string|max:100',
            'gradient_from' => 'required|string|max:50',
            'gradient_to' => 'required|string|max:50',
            'icon' => 'required|string|max:100',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        Banner::create($validated);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Баннер успешно создан');
    }

    public function edit(Banner $banner): Response
    {
        return Inertia::render('Admin/Banners/Edit', [
            'banner' => $banner,
        ]);
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'link_url' => 'nullable|url|max:255',
            'link_text' => 'nullable|string|max:100',
            'gradient_from' => 'required|string|max:50',
            'gradient_to' => 'required|string|max:50',
            'icon' => 'required|string|max:100',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $banner->update($validated);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Баннер успешно обновлен');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();

        return redirect()->route('admin.banners.index')
            ->with('success', 'Баннер успешно удален');
    }
}
