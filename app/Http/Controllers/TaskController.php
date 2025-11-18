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
        $perPage = $request->query('perPage', 10);

        $tasks = $request->user()
            ->tasks()
            ->with('status', 'tags')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        return view('tasks.index', compact('tasks', 'perPage'));
    }

    public function create()
    {
        $statuses = Status::all();
        $tags = Tag::all();

        return view('tasks.create', compact('statuses', 'tags'));
    }

    public function store(CreateTaskRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $task = $this->tasks->create(auth()->user(), $data);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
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
        $this->authorize('update', $task);

        $this->tasks->update($task, $request->validated());

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $this->tasks->delete($task);

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }


    public function toggle(Task $task)
    {
        $this->authorize('update', $task);

        $this->tasks->toggleStatus($task);

        return redirect()->route('tasks.index')->with('success', 'Task status updated!');
    }
}
