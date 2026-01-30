<?php

namespace App\Http\Middleware;

use App\Models\Favorite;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $userFavorites = fn () => $request->user() 
            ? Favorite::where('user_id', $request->user()->id)->pluck('product_id')->toArray()
            : $request->session()->get('guest_favorites', []);

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
                'hasIncompleteProfile' => $request->user() ? $request->user()->hasIncompleteProfile() : false,
            ],
            'flash' => [
                'message' => fn () => $request->session()->get('message'),
            ],
            'userFavorites' => $userFavorites,
            'favoritesCount' => fn () => count($userFavorites()),
        ];
    }
}
