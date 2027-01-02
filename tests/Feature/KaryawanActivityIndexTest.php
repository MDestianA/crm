<?php

use App\Models\Activity;
use App\Models\Customer;
use App\Models\User;

it('shows only activities created by the logged-in staff member', function () {
    $staff = User::factory()->create(['role' => 'Staff']);
    $otherStaff = User::factory()->create(['role' => 'Staff']);

    $customer = Customer::create([
        'customer_code' => 'ACTIVITY-INDEX-001',
        'name' => 'Activity Test Customer',
        'type' => 'Company',
        'status' => 'Active',
        'created_by' => $staff->id,
    ]);

    $ownActivity = Activity::create([
        'customer_id' => $customer->id,
        'user_id' => $staff->id,
        'type' => 'Call',
        'subject' => 'My activity',
        'activity_at' => now(),
    ]);
    $otherActivity = Activity::create([
        'customer_id' => $customer->id,
        'user_id' => $otherStaff->id,
        'type' => 'Call',
        'subject' => 'Other staff activity',
        'activity_at' => now(),
    ]);

    $response = $this->actingAs($staff)->get(route('karyawan.activities.index'));

    $response->assertOk();
    $activities = $response->viewData('activities');

    expect($activities->pluck('id')->all())->toBe([$ownActivity->id])
        ->and($activities->pluck('id')->all())->not->toContain($otherActivity->id);

    $adminActivitiesRoute = $this->actingAs($staff)->get(route('activities.index'));

    $adminActivitiesRoute->assertOk();
    expect($adminActivitiesRoute->viewData('activities')->pluck('id')->all())->toBe([$ownActivity->id]);
});

it('does not show activities created through the admin activity form to staff', function () {
    $admin = User::factory()->create(['role' => 'Admin']);
    $staff = User::factory()->create(['role' => 'Staff']);
    $customer = Customer::create([
        'customer_code' => 'ACTIVITY-ADMIN-001',
        'name' => 'Admin Activity Customer',
        'type' => 'Company',
        'status' => 'Active',
        'created_by' => $admin->id,
    ]);

    $this->actingAs($admin)->post(route('activities.store'), [
        'customer_id' => $customer->id,
        'type' => 'Call',
        'subject' => 'Admin-created activity',
        'activity_at' => now()->format('Y-m-d H:i:s'),
    ])->assertRedirect(route('activities.index'));

    $response = $this->actingAs($staff)->get(route('karyawan.activities.index'));

    $response->assertOk();
    expect($response->viewData('activities')->pluck('subject')->all())->toBe([]);
});
