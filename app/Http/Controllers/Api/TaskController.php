<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    private $tasks = [
        ['id' => 1, 'title' => 'Задача 1', 'description' => 'Описание 1', 'status' => 'pending'],
        ['id' => 2, 'title' => 'Задача 2', 'description' => 'Описание 2', 'status' => 'in_progress'],
        ['id' => 3, 'title' => 'Задача 3', 'description' => 'Описание 3', 'status' => 'completed'],
    ];

    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->tasks,
            'count' => count($this->tasks),
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:pending,in_progress,completed'
        ]);

        $newTask = [
            'id' => count($this->tasks) + 1,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? 'pending'
        ];

        // В реальном приложении здесь был бы код сохранения в БД
        return response()->json([
            'success' => true,
            'message' => 'Task created successfully',
            'data' => $newTask
        ], 201);
    }

    public function show($id): JsonResponse
    {
        foreach ($this->tasks as $task) {
            if ($task['id'] == $id) {
                return response()->json([
                    'success' => true,
                    'data' => $task
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Task not found'
        ], 404);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $data = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:pending,in_progress,completed'
        ]);

        // В реальном приложении здесь был бы код обновления в БД
        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully',
            'data' => array_merge(['id' => (int)$id], $data)
        ]);
    }

    public function destroy($id): JsonResponse
    {
        // В реальном приложении здесь был бы код удаления из БД
        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully'
        ], 204);
    }
}
