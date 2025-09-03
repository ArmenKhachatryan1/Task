<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest\CreateTaskRequest;
use App\Http\Requests\TaskRequest\UpdateTaskRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Request;

class TaskController extends Controller
{
    public function create(CreateTaskRequest $request, TaskService $taskService): Task
    {
        $data = $request->all();

        return $taskService->create($data);
    }


    public function get(TaskService $taskService): Task
    {
        return $taskService->getById(Request::route('id'));
    }

    public function index(TaskService $taskService): Collection
    {
        return $taskService->get();
    }

    public function update(UpdateTaskRequest $request, TaskService $taskService): Task
    {
        $data = $request->all();
        $id = $request->route('id');

        return $taskService->update($id, $data);
    }

    public function delete(TaskService $taskService): JsonResponse
    {
        $id = Request::route('id');

        return $taskService->delete($id);
    }
}
