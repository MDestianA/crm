<?php

use App\Models\Task;
use App\Models\User;

it('serves task CRUD pages to authenticated users', function () {
    $user = User::factory()->create();
    $task = Task::create([
        'assigned_to' => $user->id,
        'created_by' => $user->id,
        'title' => 'Call the client',
        'priority' => 'High',
        'status' => 'Pending',
    ]);

    $this->actingAs($user)->get(route('tasks.index'))->assertOk()->assertSee('Call the client');
    $this->get(route('tasks.create'))->assertOk()->assertSee('Create Task');
    $this->get(route('tasks.show', $task))->assertOk()->assertSee('Call the client');
    $this->get(route('tasks.edit', $task))->assertOk()->assertSee('Call the client');
});

it('creates, updates, and deletes a task', function () {
    $user = User::factory()->create();
    $assignee = User::factory()->create();

    $this->actingAs($user)->post(route('tasks.store'), [
        'title' => 'Prepare proposal',
        'description' => 'Send it before Friday',
        'due_date' => '2026-12-31T10:30',
        'assigned_to' => $assignee->id,
        'priority' => 'Medium',
        'status' => 'In Progress',
    ])->assertRedirect(route('tasks.index'));

    $task = Task::where('title', 'Prepare proposal')->firstOrFail();
    $this->assertDatabaseHas('tasks', [
        'id' => $task->id,
        'created_by' => $user->id,
        'assigned_to' => $assignee->id,
        'description' => 'Send it before Friday',
    ]);

    $this->put(route('tasks.update', $task), [
        'title' => 'Send proposal',
        'description' => '',
        'due_date' => '',
        'assigned_to' => $user->id,
        'priority' => 'High',
        'status' => 'Completed',
    ])->assertRedirect(route('tasks.index'));

    $this->assertDatabaseHas('tasks', [
        'id' => $task->id,
        'title' => 'Send proposal',
        'priority' => 'High',
        'status' => 'Completed',
    ]);

    $this->delete(route('tasks.destroy', $task))->assertRedirect(route('tasks.index'));
    $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
});

it('searches tasks and requires authentication', function () {
    $user = User::factory()->create();
    Task::create(['assigned_to' => $user->id, 'created_by' => $user->id, 'title' => 'Find this task', 'priority' => 'Low', 'status' => 'Pending']);
    Task::create(['assigned_to' => $user->id, 'created_by' => $user->id, 'title' => 'Another task', 'priority' => 'Low', 'status' => 'Pending']);

    $response = $this->actingAs($user)->get(route('tasks.index', ['search' => 'Find']))
        ->assertOk()->assertSee('Find this task');
    preg_match('/<tbody[^>]*>(.*?)<\/tbody>/s', $response->getContent(), $tableRows);
    expect($tableRows[1])->toContain('Find this task')->not->toContain('Another task');

    auth()->logout();
    $this->get(route('tasks.index'))->assertRedirect(route('login'));
});

it('shows task due dates in Indonesian format on list and detail pages', function () {
    $user = User::factory()->create();
    $task = Task::create([
        'assigned_to' => $user->id,
        'created_by' => $user->id,
        'title' => 'Review Indonesian date',
        'due_date' => '2026-12-25 14:30:00',
        'priority' => 'Medium',
        'status' => 'Pending',
    ]);

    $this->actingAs($user)->get(route('tasks.index'))
        ->assertOk()->assertSee('25 Desember 2026, 14:30');
    $this->get(route('tasks.show', $task))
        ->assertOk()->assertSee('25 Desember 2026, 14:30');
});
