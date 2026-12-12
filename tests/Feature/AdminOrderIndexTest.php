<?php

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('an admin sees every order on the all orders page', function () {
    $admin = User::factory()->create();
    $adminRole = Role::query()->create(['name' => 'admin']);
    $admin->roles()->sync([$adminRole->id]);

    $order = Order::query()->create([
        'user_id' => $admin->id,
        'name' => 'Ali Emre',
        'email' => 'ali@example.com',
        'phone' => '0541 490 77 91',
        'address' => 'Tahtakale Mah.',
        'subtotal' => 100,
        'shipping_price' => 0,
        'total' => 100,
        'shipping_method' => 'Free Shipping',
        'payment_method' => 'Cash / Bank Transfer',
        'status' => 'New',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.orders.index'))
        ->assertOk()
        ->assertSee('All Orders')
        ->assertSee('Ali Emre')
        ->assertSee('0541 490 77 91')
        ->assertSee(route('admin.orders.show', $order), false);
});

test('an admin can open an order and change its status', function () {
    $admin = User::factory()->create();
    $adminRole = Role::query()->create(['name' => 'admin']);
    $admin->roles()->sync([$adminRole->id]);

    $order = Order::query()->create([
        'user_id' => $admin->id,
        'name' => 'Ali Emre',
        'email' => 'ali@example.com',
        'phone' => '0541 490 77 91',
        'address' => 'Tahtakale Mah.',
        'subtotal' => 100,
        'shipping_price' => 4,
        'total' => 104,
        'shipping_method' => 'Standard Shipping',
        'payment_method' => 'Cash / Bank Transfer',
        'status' => 'New',
    ]);

    OrderItem::query()->create([
        'order_id' => $order->id,
        'product_title' => 'Altus AC',
        'price' => 50,
        'quantity' => 2,
        'total' => 100,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.orders.show', $order))
        ->assertOk()
        ->assertSee('Customer Information')
        ->assertSee('Ali Emre')
        ->assertSee('ali@example.com')
        ->assertSee('Change Status')
        ->assertSee('Order Items')
        ->assertSee('Altus AC')
        ->assertSee('Order Information')
        ->assertSee('Cash / Bank Transfer');

    $this->actingAs($admin)
        ->patch(route('admin.orders.status', $order), ['status' => 'Accepted'])
        ->assertRedirect(route('admin.orders.show', $order));

    expect($order->fresh()->status)->toBe('Accepted');
});

test('a user without the admin role cannot open the orders list', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.orders.index'))
        ->assertForbidden();
});
