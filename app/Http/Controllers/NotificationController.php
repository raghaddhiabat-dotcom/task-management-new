<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    public function open(Request $request, string $notification)
    {
        $item = $request->user()
            ->notifications()
            ->findOrFail($notification);

        $taskId = $item->data['task_id'] ?? null;

        $item->markAsRead();

        if ($taskId) {
            return redirect()->route('tasks.show', $taskId);
        }

        return redirect()->route('dashboard');
    }

    public function markAllAsRead(Request $request)
    {
        $request->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return redirect()
            ->route('notifications.index')
            ->with('success', 'تم تحديد جميع الإشعارات كمقروءة');
    }
}
