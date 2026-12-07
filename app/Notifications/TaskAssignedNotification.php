<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAssignedNotification extends Notification
{
    use Queueable;

    public function __construct(public Task $task) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New task assigned: ' . $this->task->title)
            ->line('You have been assigned to a new task.')
            ->line('Task: ' . $this->task->title)
            ->line('Project: ' . $this->task->project->title)
            ->action('View task', route('tasks.show', $this->task))
            ->line('Thanks!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'title' => $this->task->title,
            'project' => $this->task->project->title,
        ];
    }
}

