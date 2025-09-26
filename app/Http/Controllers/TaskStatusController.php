<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatusEnum;
use App\Http\Requests\TaskStatusRequest;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskStatusController extends Controller
{
    function update(TaskStatusRequest $request,$id)
    {
        $task = Task::findOrFail($id);
        $task->update([
            'status' => $request->status
        ]);
        if($task->status == TaskStatusEnum::COMPLETED){
            $task->comments()->create([
                'user_id' => $request->user_id,
                'comment' => "Task completed by ".User::find($id)->name
            ]);
        }
        return response()->json("Task status updated successfully",200);
    }
}
