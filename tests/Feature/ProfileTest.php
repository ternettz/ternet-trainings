<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('authenticated user can update only the profile name', function () {
    $user = User::factory()->create([
        'name' => 'Original Name',
        'email' => 'user@example.com',
    ]);

    $this->actingAs($user)
        ->put(route('profile.update'), [
            'name' => 'Updated Name',
            'email' => 'changed@example.com',
        ])
        ->assertRedirect(route('profile.edit'));

    expect($user->fresh()->name)->toBe('Updated Name');
    expect($user->fresh()->email)->toBe('user@example.com');
});

test('authenticated user can change password with correct current password', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ])
        ->assertRedirect(route('profile.edit'));

    expect(Hash::check('new-secure-password', $user->fresh()->password))->toBeTrue();
});

test('password is not updated when current password is invalid', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('profile.edit'))
        ->put(route('profile.password.update'), [
            'current_password' => 'wrong-password',
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ])
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});
