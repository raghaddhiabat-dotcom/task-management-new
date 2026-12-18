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

        if ($user->isAdmin()) {
            $stats = [
                'companies' => Company::count(),
                'departments' => Department::count(),
                'users' => User::count(),
                'tasks' => Task::count(),
            ];
        } elseif ($user->isManager()) {
            $tasks = Task::visibleTo($user);

            $stats = [
                'total' => (clone $tasks)->count(),
                'pending' => (clone $tasks)->where('status', 'pending')->count(),
                'in_progress' => (clone $tasks)->where('status', 'in_progress')->count(),
                'completed' => (clone $tasks)->where('status', 'completed')->count(),
                'overdue' => (clone $tasks)
                    ->whereDate('due_date', '<', today())
                    ->whereNotIn('status', ['completed', 'cancelled'])
                    ->count(),
            ];
        } else {
            $tasks = Task::visibleTo($user);

            $stats = [
                'total' => (clone $tasks)->count(),
                'pending' => (clone $tasks)->where('status', 'pending')->count(),
                'in_progress' => (clone $tasks)->where('status', 'in_progress')->count(),
                'completed' => (clone $tasks)->where('status', 'completed')->count(),
                'next_due' => (clone $tasks)
                    ->whereDate('due_date', '>=', today())
                    ->whereNotIn('status', ['completed', 'cancelled'])
                    ->orderBy('due_date')
                    ->first(),
            ];
        }

        return view('dashboard', compact('stats', 'user'));
    }
}
