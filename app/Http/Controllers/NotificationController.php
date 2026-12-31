<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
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
}
