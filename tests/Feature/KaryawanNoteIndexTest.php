<?php

use App\Models\Customer;
use App\Models\Note;
use App\Models\User;

it('shows staff only their own notes on both note list routes', function () {
    $staff = User::factory()->create(['role' => 'Staff']);
    $otherStaff = User::factory()->create(['role' => 'Staff']);
    $customer = Customer::create([
        'customer_code' => 'STAFF-NOTE-001',
        'name' => 'Staff Note Customer',
        'type' => 'Company',
        'status' => 'Active',
        'created_by' => $staff->id,
    ]);

    $ownNote = Note::create([
        'customer_id' => $customer->id,
        'user_id' => $staff->id,
        'title' => 'My Staff Note',
        'content' => 'Own note content',
    ]);
    Note::create([
        'customer_id' => $customer->id,
        'user_id' => $otherStaff->id,
        'title' => 'Other Staff Note',
        'content' => 'Other note content',
    ]);

    foreach ([route('karyawan.notes.index'), route('notes.index')] as $url) {
        $response = $this->actingAs($staff)->get($url);

        $response->assertOk();
        expect($response->viewData('notes')->pluck('id')->all())->toBe([$ownNote->id]);
    }
});
