<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\Task;
use Illuminate\Pagination\LengthAwarePaginator;

interface TaskRepositoryInterface
{
    public function findById(int $id): ?Task;
    public function getAll(): array;
    public function getPaginated(int $perPage = 15): LengthAwarePaginator;
    public function save(Task $task): Task;
    public function delete(Task $task): bool;
    public function findByStatus(string $status): array;
    public function getOverdue(): array;
}
