<?php

namespace App\Http\Controllers;

use App\Http\Requests\MoveTaskRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Column;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(StoreTaskRequest $request, Column $column)
    {
        $column->tasks()->create([
            'content' => $request->content,
            'description' => $request->description,
            'position' => $column->tasks()->count()
        ]);
        
        return redirect()->back();
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());
        return redirect()->back();
    }

    public function destroy(Task $task)
    {
        if ($task->column->board->user_id !== auth()->user()->id) {
            abort(403);
        }
        $task->delete();
        return redirect()->back();
    }

    public function move(MoveTaskRequest $request, Task $task)
    {
        $task->update($request->validated());
        
        return redirect()->back();
    }
}
