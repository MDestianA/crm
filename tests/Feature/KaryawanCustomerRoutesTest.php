<?php

use App\Models\Customer;
use App\Models\User;

it('provides staff customer pages under the karyawan customers routes', function () {
    $staff = User::factory()->create(['role' => 'Staff']);
    $customer = Customer::create([
        'customer_code' => 'STAFF-CUSTOMER-001',
        'name' => 'Staff Route Customer',
        'email' => 'staff-customer@example.test',
        'type' => 'Company',
        'status' => 'Active',
        'created_by' => $staff->id,
    ]);

    $this->actingAs($staff)
        ->get('/karyawan/customers')
        ->assertOk()
        ->assertSee('Staff Route Customer')
        ->assertSee('href="'.route('karyawan.customers.show', $customer).'"', false);

    $this->actingAs($staff)
        ->get('/karyawan/customers/create')
        ->assertOk()
        ->assertSee('action="'.route('karyawan.customers.store').'"', false)
        ->assertSee('Customer code is generated automatically when saved.')
        ->assertDontSee('name="customer_code"', false);

    $this->actingAs($staff)
        ->get('/karyawan/customers/'.$customer->id)
        ->assertOk()
        ->assertSee('Staff Route Customer');
});

it('generates a customer code when staff create a customer', function () {
    $staff = User::factory()->create(['role' => 'Staff']);

    $this->actingAs($staff)
        ->post(route('karyawan.customers.store'), [
            'name' => 'Staff Created Customer',
            'email' => 'created@example.test',
            'type' => 'Company',
            'status' => 'Prospect',
        ])
        ->assertRedirect(route('karyawan.customers.index'));

    $customer = Customer::where('name', 'Staff Created Customer')->firstOrFail();

    expect($customer->customer_code)->toBe('CUS001');
});
