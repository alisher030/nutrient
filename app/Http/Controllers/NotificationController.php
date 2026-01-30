<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class NotificationController extends Controller
{
    public function index(Request $request): Response
    {
        $notifications = Notification::forUser($request->user()->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return Inertia::render('Notifications/Index', [
            'notifications' => $notifications,
        ]);
    }

    public function recent(Request $request): JsonResponse
    {
        $notifications = Notification::forUser($request->user()->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $unreadCount = Notification::forUser($request->user()->id)
            ->unread()
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }

    public function markAsRead(Request $request, int $id): RedirectResponse
    {
        $notification = Notification::forUser($request->user()->id)
            ->findOrFail($id);

        $notification->markAsRead();

        if ($notification->link_url) {
            return redirect($notification->link_url);
        }

        return back();
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        Notification::forUser($request->user()->id)
            ->unread()
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return back()->with('message', 'Все уведомления отмечены как прочитанные');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $notification = Notification::forUser($request->user()->id)
            ->findOrFail($id);

        $notification->delete();

        return back()->with('message', 'Уведомление удалено');
    }

    public function destroyAll(Request $request): RedirectResponse
    {
        Notification::forUser($request->user()->id)->delete();

        return back()->with('message', 'Все уведомления удалены');
    }
}
