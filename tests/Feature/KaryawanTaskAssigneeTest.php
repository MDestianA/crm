<?php

use App\Models\User;

it('limits the staff task creation assignee option to the logged-in staff user', function () {
    $staff = User::factory()->create(['role' => 'Staff']);
    User::factory()->create(['role' => 'Staff']);
    User::factory()->create(['role' => 'Admin']);

    $response = $this->actingAs($staff)->get(route('karyawan.tasks.create'));

    $response->assertOk();
    expect($response->viewData('users')->pluck('id')->all())->toBe([$staff->id]);
});

it('assigns staff-created tasks to the logged-in staff even if another assignee id is submitted', function () {
    $staff = User::factory()->create(['role' => 'Staff']);
    $otherStaff = User::factory()->create(['role' => 'Staff']);

    $this->actingAs($staff)->post(route('karyawan.tasks.store'), [
        'assigned_to' => $otherStaff->id,
        'title' => 'Staff task',
        'priority' => 'Medium',
        'status' => 'Pending',
    ])->assertRedirect(route('karyawan.tasks.index'));

    $this->assertDatabaseHas('tasks', [
        'title' => 'Staff task',
        'assigned_to' => $staff->id,
        'created_by' => $staff->id,
    ]);
});
