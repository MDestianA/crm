<?php

use App\Models\Customer;
use App\Models\Contact;
use App\Models\Activity;
use App\Models\Task;
use App\Models\Note;
use App\Models\User;
use Illuminate\Support\Carbon;

it('renders dashboard chart totals from CRM database records', function () {
    $user = User::factory()->create();
    $date = Carbon::now()->startOfMonth()->addDays(9);

    $activeCustomer = Customer::create([
        'customer_code' => 'DASH-CUS-001',
        'name' => 'Dashboard Customer One',
        'type' => 'Company',
        'status' => 'Active',
        'created_by' => $user->id,
        'created_at' => $date,
        'updated_at' => $date,
    ]);
    Contact::create([
        'customer_id' => $activeCustomer->id,
        'name' => 'Dashboard Contact',
        'email' => 'dashboard-contact@example.test',
        'created_at' => $date,
        'updated_at' => $date,
    ]);
    Customer::create([
        'customer_code' => 'DASH-CUS-002',
        'name' => 'Dashboard Customer Two',
        'type' => 'Individual',
        'status' => 'Prospect',
        'created_by' => $user->id,
        'created_at' => $date,
        'updated_at' => $date,
    ]);

    Activity::create([
        'customer_id' => $activeCustomer->id,
        'user_id' => $user->id,
        'type' => 'Call',
        'subject' => 'Follow-up call',
        'activity_at' => $date,
        'created_at' => $date,
        'updated_at' => $date,
    ]);
    Task::create([
        'assigned_to' => $user->id,
        'created_by' => $user->id,
        'title' => 'Complete follow-up',
        'priority' => 'High',
        'status' => 'Completed',
        'created_at' => $date,
        'updated_at' => $date,
    ]);
    Task::create([
        'assigned_to' => $user->id,
        'created_by' => $user->id,
        'title' => 'Prepare proposal',
        'priority' => 'Medium',
        'status' => 'Pending',
        'created_at' => $date,
        'updated_at' => $date,
    ]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk();
    $html = $response->getContent();
    expect($html)->toContain('crm-customer-status');
    expect(preg_match('/data-dashboard-chart="ecommerce-monthly-sales" data-config="([^"]+)"/', $html, $matches))->toBe(1);
    $config = json_decode(html_entity_decode($matches[1], ENT_QUOTES), true);
    expect(array_sum($config['data']))->toBe(2);

    expect(preg_match('/data-dashboard-chart="ecommerce-statistics" data-config="([^"]+)"/', $html, $matches))->toBe(1);
    $statistics = json_decode(html_entity_decode($matches[1], ENT_QUOTES), true);
    expect(array_sum($statistics['activities']))->toBe(1)
        ->and(array_sum($statistics['contacts']))->toBe(1)
        ->and(array_sum($statistics['completedTasks']))->toBe(1);

    expect(preg_match('/data-dashboard-chart="ecommerce-monthly-target" data-config="([^"]+)"/', $html, $matches))->toBe(1);
    $completion = json_decode(html_entity_decode($matches[1], ENT_QUOTES), true);
    expect($completion['series'])->toBe([50]);

    expect(preg_match('/data-dashboard-chart="crm-customer-status" data-config="([^"]+)"/', $html, $matches))->toBe(1);
    $statuses = json_decode(html_entity_decode($matches[1], ENT_QUOTES), true);
    expect($statuses['series'])->toBe([1, 0, 1]);
});

it('shows recent tasks in the dashboard table and task and note notifications', function () {
    $user = User::factory()->create();
    $customer = Customer::create([
        'customer_code' => 'DASH-NOTE-001',
        'name' => 'Notification Customer',
        'type' => 'Company',
        'status' => 'Active',
        'created_by' => $user->id,
    ]);
    $oldTask = Task::create([
        'assigned_to' => $user->id,
        'created_by' => $user->id,
        'title' => 'Older task',
        'priority' => 'Low',
        'status' => 'Pending',
        'created_at' => now()->subDay(),
        'updated_at' => now()->subDay(),
    ]);
    $latestTask = Task::create([
        'assigned_to' => $user->id,
        'created_by' => $user->id,
        'title' => 'Latest dashboard task',
        'priority' => 'High',
        'status' => 'In Progress',
    ]);
    $note = Note::create([
        'customer_id' => $customer->id,
        'user_id' => $user->id,
        'title' => 'Latest dashboard note',
        'content' => 'Notification note content',
    ]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk()
        ->assertSee('Latest dashboard task')
        ->assertSee(route('tasks.show', $latestTask), false)
        ->assertSee('Latest dashboard note')
        ->assertSee(route('notes.show', $note), false);
});
