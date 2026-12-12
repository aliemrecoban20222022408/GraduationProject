<?php

use App\Models\Message;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('profile shows only the signed in user past orders', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $order = Order::query()->create([
        'user_id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'address' => 'Tahtakale Mah.',
        'subtotal' => 100,
        'shipping_price' => 0,
        'total' => 100,
        'shipping_method' => 'Free Shipping',
        'payment_method' => 'Cash / Bank Transfer',
        'status' => 'New',
    ]);

    OrderItem::query()->create([
        'order_id' => $order->id,
        'product_title' => 'Altus Split AC',
        'price' => 100,
        'quantity' => 1,
        'total' => 100,
    ]);

    Order::query()->create([
        'user_id' => $other->id,
        'name' => $other->name,
        'email' => $other->email,
        'address' => 'Other street',
        'subtotal' => 50,
        'shipping_price' => 0,
        'total' => 50,
        'shipping_method' => 'Free Shipping',
        'payment_method' => 'Cash / Bank Transfer',
        'status' => 'Completed',
    ]);

    $this->actingAs($user)
        ->get(route('profile'))
        ->assertOk()
        ->assertSee('User Profile')
        ->assertSee('Orders')
        ->assertSee('Contact Messages')
        ->assertSee('Order #'.$order->id)
        ->assertSee('Altus Split AC')
        ->assertDontSee($other->email);
});

test('profile shows only the signed in user contact messages and answers', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    Message::factory()->create([
        'user_id' => $user->id,
        'subject' => 'My delivery question',
        'message' => 'Where is my package?',
        'answer' => 'It ships tomorrow.',
        'status' => 'Answered',
    ]);

    Message::factory()->create([
        'user_id' => $other->id,
        'subject' => 'Other user secret',
        'message' => 'Should stay hidden',
        'answer' => 'Hidden answer',
        'status' => 'Answered',
    ]);

    $this->actingAs($user)
        ->get(route('profile'))
        ->assertOk()
        ->assertSee('My delivery question')
        ->assertSee('Where is my package?')
        ->assertSee('It ships tomorrow.')
        ->assertDontSee('Other user secret')
        ->assertDontSee('Hidden answer');
});
