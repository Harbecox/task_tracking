<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskCreateRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    function index(Request $request)
    {
        $query = Task::query()->orderBy('created_at', 'desc');
        if($request->has('status')){
            $query->where('status', $request->get('status'));
        }
        if($request->has('priority')){
            $query->where('priority', $request->get('priority'));
        }
        if($request->has('user_id')){
            $query->where('user_id', $request->get('user_id'));
        }
        $tasks = TaskResource::collection($query->get());
        return response()->json($tasks, 200);
    }

    function store(TaskCreateRequest $request)
    {
        $data = $request->validated();
        Task::create($data);
        return response()->json('Task created', 201);
    }

    function show($id)
    {
        $task = Task::query()->where('id', $id)
            ->with('comments',function ($query){
                return $query->with('user')->orderBy('created_at', 'desc');
            })
            ->with('user')->first();
        return response()->json(TaskResource::make($task), 200);
    }
}
