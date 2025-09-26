<?php

namespace App\Jobs;

use App\Enums\NotificationTypeEnum;
use App\Enums\UserPositionEnum;
use App\Models\Task;
use App\Models\TaskNotification;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendTaskNotificationJob implements ShouldQueue
{
    use Queueable;

    private Task $task;
    private $notification_type;
    /**
     * Create a new job instance.
     */
    public function __construct($task_id,$notification_type)
    {
        $this->task = Task::find($task_id);
        $this->notification_type = $notification_type;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $managers = User::query()
            ->where('position',UserPositionEnum::MANAGER)
            ->get();
        switch ($this->notification_type) {
            case NotificationTypeEnum::TASK_ASSIGNED:
                $text = "TASK #".$this->task->id." ASSIGNED TO ".$this->task->user_id;
                break;
            case NotificationTypeEnum::OVERDUE:
                $text = "Task #".$this->task->id." is overdue! Created ".$this->task->created_at;
                break;
            case NotificationTypeEnum::STATUS_CHANGED:
                $text = "TASK #".$this->task->id." CHANGED TO ".$this->task->status;
                break;
        }
        foreach ($managers as $manager) {
            $manager->taskNotifications()->create([
                'message' => $text,
                'task_id' => $this->task->id,
            ]);
        }
    }
}
