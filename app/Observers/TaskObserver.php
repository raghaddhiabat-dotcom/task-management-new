<?php

namespace App\Observers;

use App\Models\Task;
use App\Models\TaskActivity;

class TaskObserver
{
    private function log(
        Task $task,
        string $action,
        ?string $oldValue = null,
        ?string $newValue = null
    ): void {
        if (! auth()->check()) {
            return;
        }

        TaskActivity::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'action' => $action,
            'old_value' => $oldValue,
            'new_value' => $newValue,
        ]);
    }

    public function created(Task $task): void
    {
        $this->log(
            $task,
            'created',
            null,
            json_encode(
                $task->getAttributes(),
                JSON_UNESCAPED_UNICODE
            )
        );
    }

    public function updated(Task $task): void
    {
        $changes = $task->getChanges();

        unset($changes['updated_at']);

        if (empty($changes)) {
            return;
        }

        $oldValues = [];
        $newValues = [];

        foreach ($changes as $field => $newValue) {
            $oldValues[$field] = $task->getRawOriginal($field);
            $newValues[$field] = $newValue;
        }

        $this->log(
            $task,
            'updated',
            json_encode($oldValues, JSON_UNESCAPED_UNICODE),
            json_encode($newValues, JSON_UNESCAPED_UNICODE)
        );
    }

    public function deleted(Task $task): void
    {
        $this->log(
            $task,
            'deleted',
            null,
            $task->title
        );
    }

    public function restored(Task $task): void
    {
        $this->log(
            $task,
            'restored',
            null,
            $task->title
        );
    }
}
