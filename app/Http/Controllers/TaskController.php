<?php

namespace App\Http\Controllers;
use App\Services\TaskService;
//use Illuminate\Http\Request;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
class TaskController extends Controller
{
     public function __construct(
        protected TaskService $taskService
    ) {
    }

    public function index()
    {
        $tasks = $this->taskService->getAllTasks();

        return TaskResource::collection($tasks);
    }

    public function show(int $id)
    {
        $task = $this->taskService->getTaskById($id);

        return new TaskResource($task);
    }

    public function store(StoreTaskRequest $request)
    {
        $data = $request->validated();

        $task = $this->taskService->createTask($data);

        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, int $id)
    {
        $data = $request->validated();


        $task = $this->taskService->updateTask($id, $data);

        return new TaskResource($task);
    }

    public function destroy(int $id)
    {
        $this->taskService->deleteTask($id);

        return response()->json([
            'message' => 'Task deleted successfully'
        ]);
    }
}
