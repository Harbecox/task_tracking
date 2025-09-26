<?php

namespace App\Observers;

use App\Enums\TaskPriorityEnum;
use App\Enums\TaskStatusEnum;
use App\Enums\UserPositionEnum;
use App\Models\Task;
use App\Models\User;

class TaskObserver
{
    /**
     * Handle the Task "created" event.
     */
    public function creating(Task $task): void
    {
        if(empty($task->user_id)) {
            $task->user_id = User::query()->where('position',UserPositionEnum::MANAGER)->inRandomOrder()->first()->id;
        }
        if(!empty($task->priority) && $task->priority == TaskPriorityEnum::HIGH) {
            $task->status = TaskStatusEnum::IN_PROCESS;
        }
    }

    /**
     * Handle the Task "updated" event.
     */
    public function updated(Task $task): void
    {
        //
    }

    /**
     * Handle the Task "deleted" event.
     */
    public function deleted(Task $task): void
    {
        //
    }

    /**
     * Handle the Task "restored" event.
     */
    public function restored(Task $task): void
    {
        //
    }

    /**
     * Handle the Task "force deleted" event.
     */
    public function forceDeleted(Task $task): void
    {
        //
    }
}
