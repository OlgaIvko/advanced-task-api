<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\Task;
use App\Domain\Repositories\TaskRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class TaskRepository implements TaskRepositoryInterface
{
    public function findById(int $id): ?Task
    {
        return Task::find($id);
    }

    public function getAll(): array
    {
        return Task::all()->toArray();
    }

    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Task::query()->paginate($perPage);
    }

    public function save(Task $task): Task
    {
        $task->save();
        return $task->fresh();
    }

    public function delete(Task $task): bool
    {
        return (bool) $task->delete();
    }

    public function findByStatus(string $status): array
    {
        return Task::where('status', $status)->get()->toArray();
    }

    public function getOverdue(): array
    {
        return Task::where('due_date', '<', Carbon::now())
            ->where('status', '!=', Task::STATUS_COMPLETED)
            ->get()
            ->toArray();
    }
}
