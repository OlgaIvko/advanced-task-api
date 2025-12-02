<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskController;

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'API is working without encryption',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
});

Route::apiResource('tasks', TaskController::class);
