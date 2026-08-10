<?php

namespace App\Services;

//use App\Models\Task;
use App\Repositories\TaskRepository;

class TaskService
{
    public function __construct(
        protected TaskRepository $taskRepository
    ) {
    }

    public function getAllTasks()
    {
        return $this->taskRepository->getAll();
    }

    public function getTaskById(int $id)
    {
        return $this->taskRepository->findById($id);
    }

    public function createTask(array $data)
    {
        return $this->taskRepository->create($data);
    }

    public function updateTask(int $id, array $data)
    {
        $task = $this->taskRepository->findById($id);

        return $this->taskRepository->update($task, $data);
    }

    public function deleteTask(int $id)
    {
        $task = $this->taskRepository->findById($id);

        return $this->taskRepository->delete($task);
    }
}