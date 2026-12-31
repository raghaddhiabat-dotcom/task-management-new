<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Task::class);

        $tasks = Task::visibleTo($request->user())
            ->with(['department', 'assignee', 'creator'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->input('search');

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->when($request->filled('priority'), function ($query) use ($request) {
                $query->where('priority', $request->input('priority'));
            })
            ->when($request->filled('department_id'), function ($query) use ($request) {
                $query->where('department_id', $request->input('department_id'));
            })
            ->when($request->filled('assigned_to'), function ($query) use ($request) {
                $query->where('assigned_to', $request->input('assigned_to'));
            })
            ->when($request->filled('sort'), function ($query) use ($request) {
                if ($request->input('sort') === 'due_date') {
                    $query->orderBy('due_date');
                } elseif ($request->input('sort') === 'priority') {
                    $query->orderByRaw(
                        "CASE priority
                            WHEN 'high' THEN 1
                            WHEN 'medium' THEN 2
                            WHEN 'low' THEN 3
                            ELSE 4
                        END"
                    );
                } else {
                    $query->latest();
                }
            }, function ($query) {
                $query->latest();
            })
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();

        $users = User::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('tasks.index', compact('tasks', 'departments', 'users'));
    }

    public function create()
    {
        Gate::authorize('create', Task::class);

        $currentUser = auth()->user();

        $departments = Department::query()
            ->when($currentUser->isManager(), function ($query) use ($currentUser) {
                $query->where('id', $currentUser->department_id);
            })
            ->orderBy('name')
            ->get();

        $users = User::where('is_active', true)
            ->where('role', 'employee')
            ->when($currentUser->isManager(), function ($query) use ($currentUser) {
                $query->where('department_id', $currentUser->department_id);
            })
            ->orderBy('name')
            ->get();

        return view('tasks.create', compact('departments', 'users'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Task::class);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'department_id' => ['required', 'exists:departments,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'status' => ['required', Rule::in(['pending', 'in_progress', 'completed'])],
            'priority' => ['required', Rule::in(['low', 'medium', 'high'])],
            'due_date' => ['nullable', 'date'],
        ]);

        $currentUser = $request->user();

        if ($currentUser->isManager()
            && (int) $data['department_id'] !== (int) $currentUser->department_id) {
            abort(403);
        }

        $assignee = null;

        if (!empty($data['assigned_to'])) {
            $assignee = User::findOrFail($data['assigned_to']);

            if (!$assignee->is_active
                || !$assignee->isEmployee()
                || (int) $assignee->department_id !== (int) $data['department_id']) {
                return back()
                    ->withErrors(['assigned_to' => 'الموظف يجب أن يكون نشطًا ومن نفس القسم.'])
                    ->withInput();
            }
        }

        $data['created_by'] = $currentUser->id;
        $data['user_id'] = $currentUser->id;

        if ($data['status'] === 'completed') {
            $data['completed_at'] = now();
        }

        $task = Task::create($data);

        // Notify the employee when a new task is assigned.
        if ($assignee) {
            $assignee->notify(new TaskAssignedNotification($task));
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'تم إنشاء المهمة بنجاح');
    }

    public function show(Task $task)
    {
        Gate::authorize('view', $task);

        $task->load([
            'department',
            'assignee',
            'creator',
            'comments.user',
            'activities.user',
        ]);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        Gate::authorize('update', $task);

        $departments = Department::where('id', $task->department_id)->get();

        $users = User::where('is_active', true)
            ->where('role', 'employee')
            ->where('department_id', $task->department_id)
            ->orderBy('name')
            ->get();

        return view('tasks.edit', compact('task', 'departments', 'users'));
    }

    public function update(Request $request, Task $task)
    {
        Gate::authorize('update', $task);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['pending', 'in_progress', 'completed'])],
            'priority' => ['required', Rule::in(['low', 'medium', 'high'])],
            'due_date' => ['nullable', 'date'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        $assignee = null;

        if (!empty($data['assigned_to'])) {
            $assignee = User::findOrFail($data['assigned_to']);

            if (!$assignee->is_active
                || !$assignee->isEmployee()
                || (int) $assignee->department_id !== (int) $task->department_id) {
                return back()
                    ->withErrors(['assigned_to' => 'الموظف يجب أن يكون نشطًا ومن نفس قسم المهمة.'])
                    ->withInput();
            }
        }

        // Remember the previous employee before updating.
        $previousAssigneeId = $task->assigned_to;

        $data['completed_at'] = $data['status'] === 'completed'
            ? ($task->completed_at ?? now())
            : null;

        $task->update($data);

        // Notify only if the task is assigned to a different employee.
        if ($assignee
            && (int) $previousAssigneeId !== (int) $assignee->id) {
            $assignee->notify(new TaskAssignedNotification($task));
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'تم تعديل المهمة بنجاح');
    }

    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'تم نقل المهمة إلى سلة المحذوفات');
    }
}
