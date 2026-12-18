<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = Task::visibleTo($request->user())
            ->with(['department', 'assignee', 'creator'])
            ->latest()
            ->paginate(10);

        return view('tasks.index', compact('tasks'));
    }

    public function show(Task $task)
    {
        Gate::authorize('view', $task);

        $task->load(['department', 'assignee', 'creator']);

        return view('tasks.show', compact('task'));
    }
}
