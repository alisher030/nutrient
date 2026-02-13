<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ProtocolReview;
use App\Models\UserProtocol;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class ProtocolReviewController extends Controller
{
    public function store(Request $request, UserProtocol $userProtocol): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        // Check if user already reviewed this protocol
        $existingReview = ProtocolReview::where('user_id', $request->user()->id)
            ->where('user_protocol_id', $userProtocol->id)
            ->first();

        if ($existingReview) {
            return back()->with('error', 'Вы уже оставили отзыв на этот протокол');
        }

        ProtocolReview::create([
            'user_id' => $request->user()->id,
            'user_protocol_id' => $userProtocol->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return back()->with('message', 'Отзыв успешно добавлен');
    }

    public function destroy(ProtocolReview $protocolReview): RedirectResponse
    {
        // Check if user owns this review or is admin
        if ($protocolReview->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $protocolReview->delete();

        return back()->with('message', 'Отзыв удален');
    }
}
