<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Task $task): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $user->department_id !== null
                && $user->department_id === $task->department_id;
        }

        if ($user->isEmployee()) {
            return $task->assigned_to === $user->id
                || $task->created_by === $user->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->is_active
            && ($user->isAdmin() || $user->isManager());
    }

    public function update(User $user, Task $task): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $user->isManager()
            && $this->view($user, $task);
    }

    public function delete(User $user, Task $task): bool
    {
        return $this->update($user, $task);
    }

    public function restore(User $user, Task $task): bool
    {
        return $this->delete($user, $task);
    }

    public function forceDelete(User $user, Task $task): bool
    {
        return $user->is_active && $user->isAdmin();
    }

    public function updateStatus(User $user, Task $task): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $this->view($user, $task);
        }

        return $user->isEmployee()
            && $task->assigned_to === $user->id;
    }

    public function assign(User $user, Task $task, User $assignee): bool
    {
        if (! $user->is_active
            || ! $assignee->is_active
            || ! $assignee->isEmployee()
            || $assignee->department_id !== $task->department_id) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $user->isManager()
            && $this->view($user, $task);
    }

    public function comment(User $user, Task $task): bool
    {
        return $user->is_active && $this->view($user, $task);
    }
}
