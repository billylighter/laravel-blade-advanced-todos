<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\CreateTaskRequest;
use App\Http\Requests\UpdateTaskRequest;

class TaskController extends Controller
{
    protected $tasks;

    public function __construct()
    {
        $this->middleware('auth');
        $this->tasks = app('task.service');
    }

    public function index()
    {
        return auth()->user()
            ->tasks()
            ->with('status', 'tags')
            ->get();
    }

    public function store(CreateTaskRequest $request)
    {
        return $this->tasks->createForUser(auth()->user(), $request->validated());
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);

        return $this->tasks->update($task, $request->validated());
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $this->tasks->delete($task);

        return response()->noContent();
    }

    public function toggle(Task $task)
    {
        $this->authorize('update', $task);

        return $this->tasks->toggleStatus($task);
    }
}
