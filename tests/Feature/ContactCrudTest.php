<?php

use App\Models\Contact;
use App\Models\Customer;
use App\Models\User;

function makeContactTestCustomer(User $user, string $code = 'CONT-CUS-001'): Customer
{
    return Customer::create([
        'customer_code' => $code,
        'name' => 'Contact Test Customer',
        'type' => 'Company',
        'status' => 'Active',
        'created_by' => $user->id,
    ]);
}

it('serves contact pages from the named resource routes to authenticated users', function () {
    $user = User::factory()->create();
    $contact = Contact::create([
        'customer_id' => makeContactTestCustomer($user)->id,
        'name' => 'Ayu Contact',
        'position' => 'Manager',
        'email' => 'ayu@example.test',
    ]);
    $contact->forceFill(['created_at' => '2026-12-25 14:30:00'])->save();

    $this->actingAs($user)->get(route('contacts.index'))->assertOk()->assertSee('Ayu Contact');
    $this->actingAs($user)->get(route('contacts.create'))->assertOk()->assertSee('customer_id');
    $this->actingAs($user)->get(route('contacts.show', $contact))
        ->assertOk()->assertSee('Ayu Contact')->assertSee('25 Desember 2026, 14:30');
    $this->actingAs($user)->get(route('contacts.edit', $contact))->assertOk()->assertSee('Ayu Contact');
});

it('creates, updates, and deletes a contact using only contact table fields', function () {
    $user = User::factory()->create();
    $customer = makeContactTestCustomer($user);

    $this->actingAs($user)->post(route('contacts.store'), [
        'customer_id' => $customer->id,
        'name' => 'Budi Contact',
        'position' => 'Director',
        'email' => 'budi@example.test',
        'phone' => '0812345678',
        'is_primary' => '1',
    ])->assertRedirect(route('contacts.index'));

    $contact = Contact::where('email', 'budi@example.test')->firstOrFail();
    expect($contact->customer_id)->toBe($customer->id)
        ->and($contact->is_primary)->toBeTrue();

    $this->actingAs($user)->put(route('contacts.update', $contact), [
        'customer_id' => $customer->id,
        'name' => 'Budi Updated',
        'position' => 'CEO',
        'email' => 'budi.updated@example.test',
        'phone' => '0812345679',
        'is_primary' => '0',
    ])->assertRedirect(route('contacts.index'));

    $this->assertDatabaseHas('contacts', [
        'id' => $contact->id,
        'name' => 'Budi Updated',
        'position' => 'CEO',
        'is_primary' => false,
    ]);

    $this->actingAs($user)->delete(route('contacts.destroy', $contact))
        ->assertRedirect(route('contacts.index'));
    $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
});

it('filters contacts by contact fields and requires authentication', function () {
    $user = User::factory()->create();
    $customer = makeContactTestCustomer($user);
    Contact::create(['customer_id' => $customer->id, 'name' => 'Find Me Contact', 'email' => 'find@example.test']);
    Contact::create(['customer_id' => $customer->id, 'name' => 'Other Contact', 'email' => 'other@example.test']);

    $this->actingAs($user)
        ->get(route('contacts.index', ['search' => 'find@example.test']))
        ->assertOk()
        ->assertSee('Find Me Contact')
        ->assertDontSee('Other Contact');

    auth()->logout();
    $this->get('/contacts')->assertRedirect(route('login'));
});
