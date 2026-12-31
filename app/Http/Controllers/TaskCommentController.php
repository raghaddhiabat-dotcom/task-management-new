<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskComment;
use App\Models\User;
use App\Notifications\NewTaskCommentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskCommentController extends Controller
{
    public function store(Request $request, Task $task)
    {
        Gate::authorize('comment', $task);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        TaskComment::create([
            'task_id' => $task->id,
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        // Notify the task creator and assigned employee.
        $recipientIds = collect([
            $task->created_by,
            $task->assigned_to,
        ])
            ->filter()
            ->unique()
            ->reject(fn ($id) => (int) $id === (int) $request->user()->id);

        if ($recipientIds->isNotEmpty()) {
            $recipients = User::whereIn('id', $recipientIds)->get();

            foreach ($recipients as $recipient) {
                $recipient->notify(
                    new NewTaskCommentNotification(
                        $task,
                        $request->user()->name
                    )
                );
            }
        }

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'تم إضافة التعليق بنجاح');
    }

    public function destroy(Request $request, Task $task, TaskComment $comment)
    {
        Gate::authorize('comment', $task);

        abort_unless($comment->task_id === $task->id, 404);

        abort_unless(
            $request->user()->isAdmin()
            || $comment->user_id === $request->user()->id,
            403
        );

        $comment->delete();

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'تم حذف التعليق بنجاح');
    }
}
