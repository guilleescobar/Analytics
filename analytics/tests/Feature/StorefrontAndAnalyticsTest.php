<?php

use App\Enums\OrderStatus;
use App\Models\Analytic;
use App\Models\Category;
use App\Models\Exception as ExceptionRecord;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\ExceptionLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('catalog search and filters work and record search analytics', function () {
    $electronics = Category::factory()->create(['name' => 'Electrónica', 'slug' => 'electronica']);
    $home = Category::factory()->create(['name' => 'Hogar', 'slug' => 'hogar']);

    Product::factory()->create([
        'category_id' => $electronics->id,
        'name' => 'Auriculares Pro',
        'price' => 120.00,
        'stock' => 10,
    ]);
    Product::factory()->create([
        'category_id' => $home->id,
        'name' => 'Lámpara Mesa',
        'price' => 40.00,
        'stock' => 0,
    ]);

    $response = $this->get('/?q=Auriculares&category=electronica&in_stock=1');

    $response->assertOk();
    $response->assertSee('Auriculares Pro');
    $response->assertDontSee('Lámpara Mesa');

    expect(Analytic::query()->where('key', Analytic::KEY_CATALOG_SEARCH)->count())->toBe(1);
});

test('complete product funnel from view to cart to order records all analytics steps', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create([
        'name' => 'Teclado Mecánico',
        'price' => 85.00,
        'stock' => 5,
    ]);

    $this->actingAs($user)
        ->get(route('products.show', $product))
        ->assertOk()
        ->assertSee('Teclado Mecánico');

    $this->actingAs($user)
        ->post(route('cart.items.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ])
        ->assertRedirect(route('cart.index'));

    $this->actingAs($user)
        ->get(route('checkout.create'))
        ->assertOk();

    $this->actingAs($user)
        ->post(route('orders.store'), [
            'shipping_address' => 'Calle Mayor 10',
            'shipping_city' => 'Madrid',
            'shipping_postal_code' => '28013',
        ])
        ->assertRedirect();

    $order = Order::query()->where('user_id', $user->id)->firstOrFail();

    expect($order->status)->toBe(OrderStatus::Pending);
    expect((float) $order->total)->toBe(170.0);
    expect($product->fresh()->stock)->toBe(3);
    expect($user->fresh()->cart->items()->count())->toBe(0);

    expect(Analytic::query()->where('key', Analytic::KEY_PRODUCT_VIEWED)->where('product_id', $product->id)->count())->toBe(1);
    expect(Analytic::query()->where('key', Analytic::KEY_PRODUCT_ADDED_TO_CART)->where('product_id', $product->id)->count())->toBe(1);
    expect(Analytic::query()->where('key', Analytic::KEY_CHECKOUT_STARTED)->where('product_id', $product->id)->count())->toBe(1);
    expect(Analytic::query()->where('key', Analytic::KEY_PRODUCT_PURCHASED)->where('product_id', $product->id)->count())->toBe(1);
    expect(Analytic::query()->where('key', Analytic::KEY_ORDER_COMPLETED)->where('order_id', $order->id)->count())->toBe(1);
});

test('exception logger persists exception details and analytics event', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    app(ExceptionLogger::class)->log(new RuntimeException('Fallo simulado de prueba', 500));

    $record = ExceptionRecord::query()->latest()->first();

    expect($record)->not->toBeNull();
    expect($record->exception_class)->toBe(RuntimeException::class);
    expect($record->message)->toBe('Fallo simulado de prueba');
    expect($record->user_id)->toBe($user->id);
    expect(Analytic::query()->where('key', Analytic::KEY_ERROR_OCCURRED)->count())->toBe(1);
});
