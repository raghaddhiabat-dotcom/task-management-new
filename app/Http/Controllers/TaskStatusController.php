<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskStatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class TaskStatusController extends Controller
{
    public function update(Request $request, Task $task)
    {
        Gate::authorize('updateStatus', $task);

        $data = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'in_progress',
                    'completed',
                ]),
            ],
        ]);

        $oldStatus = $task->status;
        $newStatus = $data['status'];

        if ($oldStatus === $newStatus) {
            return back()->with(
                'success',
                'حالة المهمة لم تتغير'
            );
        }

        $task->status = $newStatus;

        $task->completed_at = $newStatus === 'completed'
            ? now()
            : null;

        $task->save();

        // Notify the task creator and department managers.
        $recipients = User::query()
            ->where(function ($query) use ($task) {
                $query->where('id', $task->created_by)
                    ->orWhere(function ($managerQuery) use ($task) {
                        $managerQuery
                            ->where('role', 'manager')
                            ->where('department_id', $task->department_id);
                    });
            })
            ->where('id', '!=', $request->user()->id)
            ->get();

        foreach ($recipients as $recipient) {
            $recipient->notify(
                new TaskStatusChangedNotification(
                    $task,
                    $oldStatus,
                    $newStatus
                )
            );
        }

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'تم تحديث حالة المهمة بنجاح');
    }
}
