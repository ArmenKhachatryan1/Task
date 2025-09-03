<?php

namespace App\Repositories\TaskRepository;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;

class TaskRepository
{
    public function create(array $data): Task
    {
        return Task::query()->create($data);
    }

    public function getById(int $id): Task
    {
        return Task::query()->findOrFail($id);
    }

    public function get(): Collection
    {
        return Task::all();
    }

    public function update(int $id, array $data): Task
    {
        $task = Task::query()->findOrFail($id);

        $task->update($data);

        return $task;
    }

    public function delete(int $id): JsonResponse
    {
        $task = Task::query()->findOrFail($id);

        $task->delete();

        return response()->json(['message' => 'Task deleted successfully.']);
    }
}
