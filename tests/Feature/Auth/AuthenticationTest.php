<?php

use App\Models\User;

test('the home page opens the template login screen', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
    $response->assertSee('bg-brand-950');
    $response->assertSee('action="'.route('login').'"', false);
});

test('registration screen uses the existing fullscreen template', function () {
    $response = $this->get('/register');

    $response->assertOk();
    $response->assertSee('bg-brand-950');
    $response->assertSee('action="'.route('register').'"', false);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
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
