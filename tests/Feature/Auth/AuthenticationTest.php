<?php

use App\Models\User;

test('the home page opens the template login screen', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
    $response->assertSee('Sign In')
        ->assertSee('name="email"', false)
        ->assertSee('name="password"', false);
    $response->assertSee('action="'.route('login').'"', false);
});

test('registration screen uses the existing fullscreen template', function () {
    $response = $this->get('/register');

    $response->assertOk();
    $response->assertSee('Sign Up');
    $response->assertDontSee('bg-brand-950');
    $response->assertSee('action="'.route('register').'"', false);
});

test('staff can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('staff.ecommerce'));
});

test('admins are redirected to the ecommerce dashboard after login', function () {
    $admin = User::factory()->create(['role' => 'Admin']);

    $response = $this->post('/login', [
        'email' => $admin->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('dashboard', absolute: false));
    $this->actingAs($admin)->get(route('dashboard'))->assertOk();
});

test('staff are redirected to the employee ecommerce page after login', function () {
    $staff = User::factory()->create(['role' => 'Staff']);

    $response = $this->post('/login', [
        'email' => $staff->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('staff.ecommerce'));
    $dashboard = $this->get(route('staff.ecommerce'));

    $dashboard->assertOk()
        ->assertSee('/karyawan/ecommerce')
        ->assertSee('href="/karyawan/tasks"', false)
        ->assertSee('href="/karyawan/activities"', false)
        ->assertSee('href="/karyawan/customers"', false)
        ->assertDontSee('href="/customers"', false)
        ->assertDontSee('href="/contacts"', false)
        ->assertDontSee('href="/notes"', false);
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
