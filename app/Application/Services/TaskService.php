<?php

namespace App\Application\Services;

use App\Application\DTOs\TaskDTO;
use App\Domain\Entities\Task;
use App\Domain\Repositories\TaskRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskService
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository
    ) {}

    public function createTask(TaskDTO $taskDTO): Task
    {
        $task = new Task($taskDTO->toArray());
        return $this->taskRepository->save($task);
    }

    public function updateTask(int $id, TaskDTO $taskDTO): ?Task
    {
        $task = $this->taskRepository->findById($id);

        if (!$task) {
            return null;
        }

        $task->fill($taskDTO->toArray());
        return $this->taskRepository->save($task);
    }

    public function getTask(int $id): ?Task
    {
        return $this->taskRepository->findById($id);
    }

    public function getAllTasks(): array
    {
        return $this->taskRepository->getAll();
    }

    public function getPaginatedTasks(int $perPage = 15): LengthAwarePaginator
    {
        return $this->taskRepository->getPaginated($perPage);
    }

    public function deleteTask(int $id): bool
    {
        $task = $this->taskRepository->findById($id);

        if (!$task) {
            return false;
        }

        return $this->taskRepository->delete($task);
    }

    public function getTasksByStatus(string $status): array
    {
        return $this->taskRepository->findByStatus($status);
    }

    public function getOverdueTasks(): array
    {
        return $this->taskRepository->getOverdue();
    }
}
