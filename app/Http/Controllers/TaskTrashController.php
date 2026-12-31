<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskTrashController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(
            $request->user()->isAdmin() || $request->user()->isManager(),
            403
        );

        $tasks = Task::onlyTrashed()
            ->visibleTo($request->user())
            ->with(['department', 'assignee', 'creator'])
            ->latest('deleted_at')
            ->paginate(10);

        return view('tasks.trash', compact('tasks'));
    }

    public function restore(Request $request, int $task)
    {
        $task = Task::onlyTrashed()->findOrFail($task);

        Gate::authorize('restore', $task);

        $task->restore();

        return redirect()
            ->route('tasks.trash')
            ->with('success', 'تم استرجاع المهمة بنجاح');
    }

    public function forceDelete(Request $request, int $task)
    {
        $task = Task::onlyTrashed()->findOrFail($task);

        Gate::authorize('forceDelete', $task);

        $task->forceDelete();

        return redirect()
            ->route('tasks.trash')
            ->with('success', 'تم حذف المهمة نهائيًا');
    }
}
