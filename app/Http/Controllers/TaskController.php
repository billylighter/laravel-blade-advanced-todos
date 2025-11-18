<?php

namespace App\Http\Controllers;

use App\Models\Status;
use App\Models\Tag;
use App\Models\Task;
use App\Http\Requests\CreateTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected $tasks;

    public function __construct()
    {

        $this->tasks = app('task.service');
    }

    public function index(Request $request)
    {
        $tasks = $request->user()
            ->tasks()
            ->with('status', 'tags')
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $statuses = Status::all();
        $tags = Tag::all();

        return view('tasks.create', compact('statuses', 'tags'));
    }

    public function store(CreateTaskRequest $request)
    {
        return $this->tasks->createForUser(auth()->user(), $request->validated());
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task);

        $statuses = Status::all();
        $tags = Tag::all();

        return view('tasks.edit', compact('task', 'statuses', 'tags'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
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
        return $this->tasks->toggleStatus($task);
    }
}
