<?php

use App\Models\Activity;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\Note;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Carbon;

it('limits employee dashboard data to records owned by or assigned to the logged-in staff member', function () {
    $staff = User::factory()->create(['role' => 'Staff']);
    $otherStaff = User::factory()->create(['role' => 'Staff']);
    $date = Carbon::now()->startOfMonth()->addDays(5);

    $staffCustomer = Customer::create([
        'customer_code' => 'STAFF-CUS-001',
        'name' => 'Staff Owned Customer',
        'type' => 'Company',
        'status' => 'Active',
        'created_by' => $staff->id,
        'created_at' => $date,
        'updated_at' => $date,
    ]);
    $otherCustomer = Customer::create([
        'customer_code' => 'STAFF-CUS-002',
        'name' => 'Other Staff Customer',
        'type' => 'Company',
        'status' => 'Prospect',
        'created_by' => $otherStaff->id,
        'created_at' => $date,
        'updated_at' => $date,
    ]);

    Contact::create(['customer_id' => $staffCustomer->id, 'name' => 'Staff Contact', 'created_at' => $date, 'updated_at' => $date]);
    Contact::create(['customer_id' => $otherCustomer->id, 'name' => 'Other Contact', 'created_at' => $date, 'updated_at' => $date]);

    Activity::create(['customer_id' => $staffCustomer->id, 'user_id' => $staff->id, 'type' => 'Call', 'subject' => 'Staff Activity', 'activity_at' => $date]);
    Activity::create(['customer_id' => $otherCustomer->id, 'user_id' => $otherStaff->id, 'type' => 'Call', 'subject' => 'Other Activity', 'activity_at' => $date]);

    Task::create(['customer_id' => $staffCustomer->id, 'assigned_to' => $staff->id, 'created_by' => $otherStaff->id, 'title' => 'Staff Assigned Task', 'priority' => 'High', 'status' => 'Completed', 'created_at' => $date, 'updated_at' => $date]);
    Task::create(['customer_id' => $otherCustomer->id, 'assigned_to' => $otherStaff->id, 'created_by' => $staff->id, 'title' => 'Other Assigned Task', 'priority' => 'Low', 'status' => 'Pending', 'created_at' => $date, 'updated_at' => $date]);

    Note::create(['customer_id' => $staffCustomer->id, 'user_id' => $staff->id, 'title' => 'Staff Note', 'content' => 'Private staff note']);
    Note::create(['customer_id' => $otherCustomer->id, 'user_id' => $otherStaff->id, 'title' => 'Other Note', 'content' => 'Other private note']);

    $response = $this->actingAs($staff)->get(route('staff.ecommerce'));

    $response->assertOk();
    $data = $response->viewData('dashboardData');

    expect($data['customerTotal'])->toBe(1)
        ->and($data['contactTotal'])->toBe(1)
        ->and($data['activityTotal'])->toBe(1)
        ->and($data['taskTotal'])->toBe(1)
        ->and($data['completedTaskTotal'])->toBe(1)
        ->and($data['noteTotal'])->toBe(1)
        ->and($data['recentTasks']->pluck('title')->all())->toBe(['Staff Assigned Task']);

    $html = $response->getContent();
    expect(preg_match('/data-dashboard-chart="ecommerce-monthly-sales" data-config="([^"]+)"/', $html, $matches))->toBe(1);
    $customers = json_decode(html_entity_decode($matches[1], ENT_QUOTES), true);
    expect(array_sum($customers['data']))->toBe(1);

    expect(preg_match('/data-dashboard-chart="ecommerce-statistics" data-config="([^"]+)"/', $html, $matches))->toBe(1);
    $statistics = json_decode(html_entity_decode($matches[1], ENT_QUOTES), true);
    expect(array_sum($statistics['contacts']))->toBe(1)
        ->and(array_sum($statistics['activities']))->toBe(1)
        ->and(array_sum($statistics['completedTasks']))->toBe(1);

    expect(preg_match('/data-dashboard-chart="crm-customer-status" data-config="([^"]+)"/', $html, $matches))->toBe(1);
    $statuses = json_decode(html_entity_decode($matches[1], ENT_QUOTES), true);
    expect($statuses['series'])->toBe([1, 0, 0]);
});
