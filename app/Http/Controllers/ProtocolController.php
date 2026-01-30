<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Protocol;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class ProtocolController extends Controller
{
    public function index(Request $request): Response
    {
        $tab = $request->get('tab', 'protocols');

        $protocols = Protocol::orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $clients = User::with('profile')
            ->where('role', UserRole::CLIENT)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return Inertia::render('Protocols/Index', [
            'protocols' => $protocols,
            'clients' => $clients,
            'activeTab' => $tab,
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
