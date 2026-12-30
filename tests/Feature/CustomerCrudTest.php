<?php

use App\Models\Customer;
use App\Models\User;

it('shows the customer list and create page to authenticated users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('customers.index'))
        ->assertOk()
        ->assertSee('Customers');

    $this->actingAs($user)
        ->get(route('customers.create'))
        ->assertOk()
        ->assertSee('Create Customer')
        ->assertSee('Customer code is generated automatically when saved.')
        ->assertDontSee('name="customer_code"', false);
});

it('creates a customer and attributes it to the authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('customers.store'), [
            'name' => 'PT Maju Jaya',
            'email' => 'hello@maju.test',
            'phone' => '08123456789',
            'address' => 'Jakarta',
            'type' => 'Company',
            'status' => 'Prospect',
        ])
        ->assertRedirect(route('customers.index'));

    $this->assertDatabaseHas('customers', [
        'customer_code' => 'CUS001',
        'name' => 'PT Maju Jaya',
        'created_by' => $user->id,
    ]);
});

it('searches customers by their code or name', function () {
    $user = User::factory()->create();
    Customer::create([
        'customer_code' => 'CUS001',
        'name' => 'PT Maju Jaya',
        'type' => 'Company',
        'status' => 'Prospect',
        'created_by' => $user->id,
    ]);
    Customer::create([
        'customer_code' => 'CUS002',
        'name' => 'CV Sejahtera',
        'type' => 'Company',
        'status' => 'Active',
        'created_by' => $user->id,
    ]);

    $this->actingAs($user)
        ->get(route('customers.index', ['search' => 'Maju']))
        ->assertOk()
        ->assertSee('PT Maju Jaya')
        ->assertDontSee('CV Sejahtera');
});

it('shows customer details and edit form', function () {
    $user = User::factory()->create();
    $customer = Customer::create([
        'customer_code' => 'CUS001',
        'name' => 'PT Maju Jaya',
        'type' => 'Company',
        'status' => 'Prospect',
        'created_by' => $user->id,
    ]);
    $customer->forceFill(['created_at' => '2026-12-25 14:30:00'])->save();

    $this->actingAs($user)
        ->get(route('customers.show', $customer))
        ->assertOk()
        ->assertSee('PT Maju Jaya')
        ->assertSee('25 Desember 2026, 14:30');

    $this->actingAs($user)
        ->get(route('customers.edit', $customer))
        ->assertOk()
        ->assertSee('Save Customer');
});

it('updates a customer', function () {
    $user = User::factory()->create();
    $customer = Customer::create([
        'customer_code' => 'CUS001',
        'name' => 'PT Maju Jaya',
        'type' => 'Company',
        'status' => 'Prospect',
        'created_by' => $user->id,
    ]);

    $this->actingAs($user)
        ->put(route('customers.update', $customer), [
            'customer_code' => 'CUS001',
            'name' => 'PT Maju Jaya Utama',
            'email' => '',
            'phone' => '',
            'address' => '',
            'type' => 'Company',
            'status' => 'Active',
        ])
        ->assertRedirect(route('customers.index'));

    $this->assertDatabaseHas('customers', [
        'id' => $customer->id,
        'name' => 'PT Maju Jaya Utama',
        'status' => 'Active',
    ]);
});

it('deletes a customer', function () {
    $user = User::factory()->create();
    $customer = Customer::create([
        'customer_code' => 'CUS001',
        'name' => 'PT Maju Jaya',
        'type' => 'Company',
        'status' => 'Prospect',
        'created_by' => $user->id,
    ]);

    $this->actingAs($user)
        ->delete(route('customers.destroy', $customer))
        ->assertRedirect(route('customers.index'));

    $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
});

it('requires authentication for customer pages', function () {
    $this->get(route('customers.index'))->assertRedirect(route('login'));
});
