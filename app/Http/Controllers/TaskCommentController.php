<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatusEnum;
use App\Http\Requests\TaskCommentRequest;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskCommentController extends Controller
{
    function store(TaskCommentRequest $request,$id)
    {
        $task = Task::query()->findOrFail($id);
        if($task->status == TaskStatusEnum::CANCELLED->value){
            return response()->json('Comments cannot be added to a Task that is cancelled.',422);
        }
        $task->comments()->create([
            'comment' => $request->comment,
            'user_id' => $request->user_id,
        ]);
        return response()->json('Comment added successfully',200);
    }
}
