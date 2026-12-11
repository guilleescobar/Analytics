<?php

use App\Models\Analytic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('user can register, update profile, and delete account while recording analytics', function () {
    $registerResponse = $this->post('/register', [
        'name' => 'Carlos Ruiz',
        'email' => 'carlos@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $registerResponse->assertRedirect(route('products.index'));
    $this->assertAuthenticated();

    $user = User::query()->where('email', 'carlos@example.com')->firstOrFail();

    expect(Analytic::query()->where('key', Analytic::KEY_USER_REGISTERED)->where('user_id', $user->id)->exists())->toBeTrue();

    $updateResponse = $this->actingAs($user)->put('/profile', [
        'name' => 'Carlos Ruiz Actualizado',
        'email' => 'carlos.nuevo@example.com',
    ]);

    $updateResponse->assertRedirect(route('profile.edit'));
    expect($user->fresh()->name)->toBe('Carlos Ruiz Actualizado');
    expect(Analytic::query()->where('key', Analytic::KEY_USER_UPDATED)->where('user_id', $user->id)->exists())->toBeTrue();

    $deleteResponse = $this->actingAs($user)->delete('/profile', [
        'current_password' => 'password123',
    ]);

    $deleteResponse->assertRedirect(route('products.index'));
    $this->assertGuest();
    expect(User::query()->find($user->id))->toBeNull();
    expect(Analytic::query()->where('key', Analytic::KEY_USER_DELETED)->exists())->toBeTrue();
});

test('user can login and logout', function () {
    $user = User::factory()->create([
        'password' => 'secret123',
    ]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'secret123',
    ])->assertRedirect(route('products.index'));

    $this->assertAuthenticatedAs($user);
    expect(Analytic::query()->where('key', Analytic::KEY_USER_LOGGED_IN)->where('user_id', $user->id)->exists())->toBeTrue();

    $this->post('/logout')->assertRedirect(route('products.index'));
    $this->assertGuest();
});
