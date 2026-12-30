<?php

use App\Models\User;

it('allows admins to view the user list and create form', function () {
    $admin = User::factory()->create(['role' => 'Admin']);

    $this->actingAs($admin)
        ->get(route('users.index'))
        ->assertOk()
        ->assertSee('Users')
        ->assertSee('href="/users"', false);

    $this->get(route('users.create'))
        ->assertOk()
        ->assertSee('Create User');
});

it('allows admins to create a user with a role', function () {
    $admin = User::factory()->create(['role' => 'Admin']);

    $this->actingAs($admin)
        ->post(route('users.store'), [
            'name' => 'Staff User',
            'email' => 'staff@example.test',
            'password' => 'password123',
            'role' => 'Staff',
        ])
        ->assertRedirect(route('users.index'));

    $user = User::where('email', 'staff@example.test')->firstOrFail();

    expect($user->name)->toBe('Staff User')
        ->and($user->role)->toBe('Staff')
        ->and(Hash::check('password123', $user->password))->toBeTrue();
});

it('allows admins to view and update a user', function () {
    $admin = User::factory()->create(['role' => 'Admin']);
    $user = User::factory()->create(['name' => 'Old Staff', 'role' => 'Staff']);

    $this->actingAs($admin)
        ->get(route('users.show', $user))
        ->assertOk()
        ->assertSee('Old Staff');

    $this->get(route('users.edit', $user))
        ->assertOk()
        ->assertSee('Save User');

    $this->put(route('users.update', $user), [
        'name' => 'Updated Staff',
        'email' => $user->email,
        'role' => 'Admin',
        'password' => '',
    ])->assertRedirect(route('users.index'));

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Updated Staff',
        'role' => 'Admin',
    ]);
});

it('allows admins to delete a user', function () {
    $admin = User::factory()->create(['role' => 'Admin']);
    $user = User::factory()->create(['role' => 'Staff']);

    $this->actingAs($admin)
        ->delete(route('users.destroy', $user))
        ->assertRedirect(route('users.index'));

    $this->assertDatabaseMissing('users', ['id' => $user->id]);
});

it('forbids staff from accessing user management', function () {
    $staff = User::factory()->create(['role' => 'Staff']);

    $this->actingAs($staff)
        ->get(route('users.index'))
        ->assertForbidden();
});

it('requires authentication for user management', function () {
    $this->get(route('users.index'))->assertRedirect(route('login'));
});
