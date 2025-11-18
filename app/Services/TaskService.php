<?php
namespace App\Services;

use App\Models\Task;

class TaskService
{
    public function create($user, array $data)
    {
        $data['user_id'] = $user->id;

        $task = Task::create($data);

        if (isset($data['tags'])) {
            $task->tags()->sync($data['tags']);
        }

        return $task;
    }

    public function update(Task $task, array $data)
    {
        $task->update($data);

        if (isset($data['tags'])) {
            $task->tags()->sync($data['tags']);
        }

        return $task;
    }

    public function delete(Task $task)
    {
        $task->delete();
    }

    public function toggleStatus(Task $task)
    {
        $statuses = [1, 2, 3];
        $currentIndex = array_search($task->status_id, $statuses);
        $task->status_id = $statuses[($currentIndex + 1) % count($statuses)];
        $task->save();

        return $task;
    }
}
