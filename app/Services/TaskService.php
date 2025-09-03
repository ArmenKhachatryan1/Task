<?php

namespace App\Services;

use App\Models\Task;
use App\Repositories\TaskRepository\TaskRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;

class TaskService
{
    private TaskRepository $taskRepository;

    public function __construct(TaskRepository $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

    public function create(array $data): Task
    {
        return $this->taskRepository->create($data);
    }

    public function getById(int $id): Task
    {
        return $this->taskRepository->getById($id);
    }

    public function get(): Collection
    {
        return $this->taskRepository->get();
    }

    public function update(int $id, array $data): Task
    {
        return $this->taskRepository->update($id, $data);
    }

    public function delete(int $id): JsonResponse
    {
        return $this->taskRepository->delete($id);
    }
}
