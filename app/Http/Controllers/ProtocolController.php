<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Protocol;
use App\Models\UserProtocol;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class ProtocolController extends Controller
{
    public function index(Request $request): Response
    {
        $tab = $request->get('tab', 'all');
        $search = $request->get('search', '');

        // Системные протоколы (созданные администратором)
        $systemProtocols = Protocol::query()
            ->withCount('products')
            ->when($search, function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Пользовательские протоколы (созданные нутрициологами)
        $userProtocols = UserProtocol::query()
            ->with(['user:id,name,avatar,email,is_verified', 'products:id'])
            ->withCount('products')
            ->when($search, function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        // Топ нутрициологи
        $nutritionists = User::query()
            ->with('profile')
            ->where('role', UserRole::NUTRITIONIST)
            ->withCount('userProtocols')
            ->orderBy('user_protocols_count', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar,
                    'is_verified' => $user->is_verified,
                    'user_protocols_count' => $user->user_protocols_count,
                    'profile' => $user->profile,
                ];
            });

        return Inertia::render('Protocols/Index', [
            'systemProtocols' => $systemProtocols,
            'userProtocols' => $userProtocols,
            'nutritionists' => $nutritionists,
            'activeTab' => $tab,
            'search' => $search,
        ]);
    }

    public function show(int $id): Response
    {
        $protocol = Protocol::findOrFail($id);

        return Inertia::render('Protocols/Show', [
            'protocol' => $protocol,
        ]);
    }
}
