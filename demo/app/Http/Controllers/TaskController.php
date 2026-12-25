<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class TaskController
{
    private const TASKS = [
        1 => ['id' => 1, 'title' => 'Explore the demo API', 'completed' => true],
        2 => ['id' => 2, 'title' => 'Plan an API change with Pathframe', 'completed' => false],
    ];

    public function index(): JsonResponse
    {
        return response()->json(['data' => array_values(self::TASKS)]);
    }

    public function show(string $id): JsonResponse
    {
        $task = self::TASKS[$id] ?? abort(404, 'Task not found.');

        return response()->json(['data' => $task]);
    }
}
