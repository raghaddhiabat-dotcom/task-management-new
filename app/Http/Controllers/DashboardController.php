<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Department;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $tasks = Task::visibleTo($user);

        $taskStats = [
            'total' => (clone $tasks)->count(),

            'pending' => (clone $tasks)
                ->where('status', 'pending')
                ->count(),

            'in_progress' => (clone $tasks)
                ->where('status', 'in_progress')
                ->count(),

            'completed' => (clone $tasks)
                ->where('status', 'completed')
                ->count(),

            'cancelled' => (clone $tasks)
                ->where('status', 'cancelled')
                ->count(),

            'overdue' => (clone $tasks)
                ->whereNotNull('due_date')
                ->whereDate('due_date', '<', today())
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->count(),
        ];

        if ($user->isAdmin()) {
            $stats = array_merge([
                'companies' => Company::count(),
                'departments' => Department::count(),
                'users' => User::count(),
                'tasks' => $taskStats['total'],
            ], $taskStats);
        } else {
            $stats = $taskStats;
        }

        if ($user->isEmployee()) {
            $stats['next_due'] = Task::visibleTo($user)
                ->whereNotNull('due_date')
                ->whereDate('due_date', '>=', today())
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->orderBy('due_date')
                ->first();
        }

        return view('dashboard', compact('stats', 'user'));
    }
}
