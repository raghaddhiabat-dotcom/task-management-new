<?php

namespace App\Http\Controllers;

use App\Models\Task;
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

        $newStatus = $data['status'];

        if ($task->status === $newStatus) {
            return back()->with(
                'success',
                'حالة المهمة لم تتغير'
            );
        }

        $task->status = $newStatus;

        if ($newStatus === 'completed') {
            $task->completed_at = now();
        } else {
            $task->completed_at = null;
        }

        $task->save();

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'تم تحديث حالة المهمة بنجاح');
    }
}
