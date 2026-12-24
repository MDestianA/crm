<?php

use App\Models\Activity;
use App\Models\Customer;
use App\Models\User;

it('shows the activity date and time on the activity details page', function () {
    $user = User::factory()->create();
    $customer = Customer::create([
        'customer_code' => 'ACT-DATE-001',
        'name' => 'Date Test Customer',
        'type' => 'Company',
        'status' => 'Active',
        'created_by' => $user->id,
    ]);
    $activity = Activity::create([
        'customer_id' => $customer->id,
        'user_id' => $user->id,
        'type' => 'Meeting',
        'subject' => 'Date display check',
        'activity_at' => '2026-12-25 14:30:00',
    ]);

    $this->actingAs($user)
        ->get(route('activities.index'))
        ->assertOk()
        ->assertSee('25 Desember 2026, 14:30')
        ->assertDontSee('2026-12-25 14:30:00');

    $this->actingAs($user)
        ->get(route('activities.show', $activity))
        ->assertOk()
        ->assertSee('25 Desember 2026, 14:30');
});
