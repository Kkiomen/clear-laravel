<?php

namespace App\Http\Controllers;

use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskController extends Controller
{
    public function store(Request $request): TaskResource
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'minutes_required' => 'required|integer|gt:0',
            'priority' => 'required|in:low,medium,high',
        ]);

        $task = Task::create($validated);

        return new TaskResource($task);
    }

    public function index(): AnonymousResourceCollection
    {
        return TaskResource::collection(Task::all());
    }

    public function stats(): JsonResponse
    {
        $totalMinutes = Task::sum('minutes_required');

        $tasksByPriority = Task::selectRaw('priority, count(*) as count')
            ->groupBy('priority')
            ->pluck('count', 'priority');

        return response()->json([
            'total_minutes' => (int) $totalMinutes,
            'tasks_by_priority' => $tasksByPriority,
        ]);
    }
}
