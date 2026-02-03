<?php

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('formats duration correctly in TaskResource', function () {
    Task::create([
        'title' => 'Long task',
        'description' => 'A task taking 90 minutes',
        'minutes_required' => 90,
        'priority' => 'high',
    ]);

    Task::create([
        'title' => 'Short task',
        'description' => 'A task taking 45 minutes',
        'minutes_required' => 45,
        'priority' => 'low',
    ]);

    Task::create([
        'title' => 'Exact hour task',
        'description' => 'A task taking 120 minutes',
        'minutes_required' => 120,
        'priority' => 'medium',
    ]);

    $response = $this->getJson('/api/tasks');

    $response->assertStatus(200);

    $data = $response->json('data');

    $durations = collect($data)->pluck('duration_human', 'title');

    expect($durations['Long task'])->toBe('1h 30m');
    expect($durations['Short task'])->toBe('45m');
    expect($durations['Exact hour task'])->toBe('2h');
});

it('returns correct stats with total minutes and tasks grouped by priority', function () {
    Task::create([
        'title' => 'Task 1',
        'description' => 'Description 1',
        'minutes_required' => 30,
        'priority' => 'low',
    ]);

    Task::create([
        'title' => 'Task 2',
        'description' => 'Description 2',
        'minutes_required' => 60,
        'priority' => 'high',
    ]);

    Task::create([
        'title' => 'Task 3',
        'description' => 'Description 3',
        'minutes_required' => 45,
        'priority' => 'high',
    ]);

    $response = $this->getJson('/api/tasks/stats');

    $response->assertStatus(200);
    $response->assertJson([
        'total_minutes' => 135,
        'tasks_by_priority' => [
            'low' => 1,
            'high' => 2,
        ],
    ]);
});

it('rejects negative minutes_required', function () {
    $response = $this->postJson('/api/tasks', [
        'title' => 'Invalid task',
        'description' => 'Should fail',
        'minutes_required' => -5,
        'priority' => 'low',
    ]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors('minutes_required');
});
