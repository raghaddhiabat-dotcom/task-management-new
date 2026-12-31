<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewTaskCommentNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Task $task,
        public string $commenterName
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'title' => 'New Task Comment',
            'message' => $this->commenterName
                . ' added a comment to task "'
                . $this->task->title . '".',
            'task_title' => $this->task->title,
            'url' => route('tasks.show', $this->task->id),
        ];
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
