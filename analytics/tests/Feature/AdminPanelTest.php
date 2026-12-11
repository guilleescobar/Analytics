<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('non-admin users cannot access filament admin panel', function () {
    $customer = User::factory()->create(['is_admin' => false]);

    $this->actingAs($customer)
        ->get('/admin')
        ->assertForbidden();
});

test('admin users can access filament dashboard and analytics resources', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk();

    $this->actingAs($admin)
        ->get('/admin/analytics')
        ->assertOk();

    $this->actingAs($admin)
        ->get('/admin/exceptions')
        ->assertOk();

    $this->actingAs($admin)
        ->get('/admin/orders')
        ->assertOk();

    $this->actingAs($admin)
        ->get('/admin/products')
        ->assertOk();
});
