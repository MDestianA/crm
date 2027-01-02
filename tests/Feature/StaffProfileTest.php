<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('renders the staff profile settings with working staff routes', function () {
    $staff = User::factory()->create(['role' => 'Staff']);

    $this->actingAs($staff)
        ->get(route('karyawan.profile.edit'))
        ->assertOk()
        ->assertSee('Profile Information')
        ->assertSee('dark:text-white/90', false)
        ->assertSee('dark:bg-gray-900', false)
        ->assertSee('action="'.route('karyawan.profile.update').'"', false)
        ->assertSee('action="'.route('karyawan.password.update').'"', false)
        ->assertSee('action="'.route('karyawan.profile.destroy').'"', false);

    $this->actingAs($staff)
        ->get(route('staff.ecommerce'))
        ->assertOk()
        ->assertSee('href="'.route('karyawan.profile.edit').'"', false)
        ->assertDontSee('animate-ping', false);
});

it('allows staff to update their profile information and password', function () {
    $staff = User::factory()->create(['role' => 'Staff']);

    $this->actingAs($staff)
        ->patch(route('karyawan.profile.update'), [
            'name' => 'Updated Staff',
            'email' => 'updated-staff@example.test',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('karyawan.profile.edit'));

    expect($staff->refresh()->name)->toBe('Updated Staff');

    $this->actingAs($staff)
        ->from(route('karyawan.profile.edit'))
        ->put(route('karyawan.password.update'), [
            'current_password' => 'password',
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('karyawan.profile.edit'));

    expect(Hash::check('new-password123', $staff->refresh()->password))->toBeTrue();
});
