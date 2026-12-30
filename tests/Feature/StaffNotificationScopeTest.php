<?php

use App\Models\Customer;
use App\Models\Note;
use App\Models\Task;
use App\Models\User;

it('shows staff only their assigned task and authored note notifications', function () {
    $staff = User::factory()->create(['role' => 'Staff']);
    $otherStaff = User::factory()->create(['role' => 'Staff']);
    $customer = Customer::create([
        'customer_code' => 'NOTIFY-CUS-001',
        'name' => 'Notification Customer',
        'type' => 'Company',
        'status' => 'Active',
        'created_by' => $staff->id,
    ]);

    Task::create([
        'customer_id' => $customer->id,
        'assigned_to' => $staff->id,
        'created_by' => $staff->id,
        'title' => 'My Staff Task',
        'priority' => 'High',
        'status' => 'Pending',
    ]);
    Task::create([
        'customer_id' => $customer->id,
        'assigned_to' => $otherStaff->id,
        'created_by' => $otherStaff->id,
        'title' => 'Other Staff Task',
        'priority' => 'Low',
        'status' => 'Pending',
    ]);
    Note::create([
        'customer_id' => $customer->id,
        'user_id' => $staff->id,
        'title' => 'My Staff Note',
        'content' => 'Staff note content',
    ]);
    Note::create([
        'customer_id' => $customer->id,
        'user_id' => $otherStaff->id,
        'title' => 'Other Staff Note',
        'content' => 'Other note content',
    ]);

    $this->actingAs($staff)
        ->get(route('staff.ecommerce'))
        ->assertOk()
        ->assertSee('My Staff Task')
        ->assertSee('My Staff Note')
        ->assertDontSee('Other Staff Task')
        ->assertDontSee('Other Staff Note');
});

it('keeps admin notifications across all users', function () {
    $admin = User::factory()->create(['role' => 'Admin']);
    $staff = User::factory()->create(['role' => 'Staff']);
    $customer = Customer::create([
        'customer_code' => 'NOTIFY-CUS-002',
        'name' => 'Admin Notification Customer',
        'type' => 'Company',
        'status' => 'Active',
        'created_by' => $staff->id,
    ]);
    Task::create([
        'customer_id' => $customer->id,
        'assigned_to' => $staff->id,
        'created_by' => $staff->id,
        'title' => 'Staff Task Visible to Admin',
        'priority' => 'Medium',
        'status' => 'Pending',
    ]);
    Note::create([
        'customer_id' => $customer->id,
        'user_id' => $staff->id,
        'title' => 'Staff Note Visible to Admin',
        'content' => 'Staff note content',
    ]);

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Staff Task Visible to Admin')
        ->assertSee('Staff Note Visible to Admin');
});
