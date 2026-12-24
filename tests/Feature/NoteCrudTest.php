<?php

use App\Models\Customer;
use App\Models\Note;
use App\Models\User;

function makeNoteTestCustomer(User $user): Customer
{
    return Customer::create([
        'customer_code' => 'NOTE-CUS-'.fake()->unique()->numerify('###'),
        'name' => 'Note Test Customer',
        'type' => 'Company',
        'status' => 'Active',
        'created_by' => $user->id,
    ]);
}

it('renders create and edit note forms with the note fields and correct actions', function () {
    $user = User::factory()->create();
    $customer = makeNoteTestCustomer($user);
    $note = Note::create([
        'customer_id' => $customer->id,
        'user_id' => $user->id,
        'title' => 'Existing note title',
        'content' => 'Existing note content',
    ]);

    $this->actingAs($user)->get(route('notes.create'))
        ->assertOk()
        ->assertSee('name="customer_id"', false)
        ->assertSee('name="title"', false)
        ->assertSee('name="content"', false)
        ->assertSee(route('notes.store'), false)
        ->assertSee(route('notes.index'), false);

    $this->get(route('notes.edit', $note))
        ->assertOk()
        ->assertSee('Existing note title')
        ->assertSee('Existing note content')
        ->assertSee(route('notes.update', $note), false)
        ->assertSee(route('notes.index'), false);
});

it('creates and updates notes from the note form fields', function () {
    $user = User::factory()->create();
    $customer = makeNoteTestCustomer($user);

    $this->actingAs($user)->post(route('notes.store'), [
        'customer_id' => $customer->id,
        'title' => 'New note',
        'content' => 'Note content here',
    ])->assertRedirect(route('notes.index'));

    $note = Note::where('title', 'New note')->firstOrFail();
    $this->assertDatabaseHas('notes', [
        'id' => $note->id,
        'user_id' => $user->id,
        'content' => 'Note content here',
    ]);

    $this->get(route('notes.index'))
        ->assertOk()
        ->assertSee('Note Test Customer')
        ->assertSee($user->name)
        ->assertSee('Note content here');

    $this->get(route('notes.show', $note))
        ->assertOk()
        ->assertSee('New note')
        ->assertSee('Note content here')
        ->assertSee($user->name);

    $this->put(route('notes.update', $note), [
        'customer_id' => $customer->id,
        'title' => 'Updated note',
        'content' => 'Updated content',
    ])->assertRedirect(route('notes.index'));

    $this->assertDatabaseHas('notes', [
        'id' => $note->id,
        'title' => 'Updated note',
        'content' => 'Updated content',
    ]);
});
