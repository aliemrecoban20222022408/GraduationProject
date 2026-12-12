<?php

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a user can open checkout and place an order from the cart', function () {
    $user = checkoutUser();
    $product = checkoutProduct();

    Cart::query()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'price' => $product->price,
    ]);

    $this->actingAs($user)
        ->get(route('checkout.show'))
        ->assertOk()
        ->assertSee((string) $user->id)
        ->assertSee($user->name)
        ->assertSee($user->email)
        ->assertSee('Cash')
        ->assertSee('Bank Transfer')
        ->assertSee('Place an order');

    $this->actingAs($user)
        ->post(route('checkout.store'), [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '0541 490 77 91',
            'address' => 'Tahtakale Mah., Yavaşça Şahin Sok., No: 3B',
            'city' => 'Istanbul',
            'country' => 'Turkey',
            'zip_code' => '34116',
            'shipping_method' => 'Free Shipping',
            'payment_method' => 'Cash',
        ])
        ->assertRedirect(route('homepage'));

    $order = Order::query()->first();

    expect($order)->not->toBeNull()
        ->and($order->user_id)->toBe($user->id)
        ->and($order->name)->toBe($user->name)
        ->and($order->email)->toBe($user->email)
        ->and($order->payment_method)->toBe('Cash')
        ->and($order->total)->toEqual(200)
        ->and($order->status)->toBe('New')
        ->and(Cart::query()->count())->toBe(0)
        ->and(OrderItem::query()->count())->toBe(1)
        ->and($product->fresh()->stock)->toBe(3);
});

test('a cash payment is stored on the order', function () {
    $user = checkoutUser();
    $product = checkoutProduct();

    Cart::query()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => $product->price,
    ]);

    $this->actingAs($user)
        ->post(route('checkout.store'), [
            'name' => $user->name,
            'email' => $user->email,
            'address' => 'Tahtakale Mah.',
            'shipping_method' => 'Free Shipping',
            'payment_method' => 'Cash',
        ])
        ->assertRedirect(route('homepage'));

    expect(Order::query()->first()->payment_method)->toBe('Cash');
});

test('guests cannot open checkout', function () {
    $this->get(route('checkout.show'))
        ->assertRedirect(route('login'));
});

function checkoutUser(): User
{
    $user = User::factory()->create([
        'name' => 'Ali Emre',
        'email' => 'ali@example.com',
    ]);

    $role = Role::query()->create([
        'name' => 'user',
    ]);

    $user->roles()->sync([$role->id]);

    return $user;
}

function checkoutProduct(): Product
{
    $seller = User::factory()->create();
    $category = Category::query()->create([
        'title' => 'Air Conditioning',
    ]);

    return Product::query()->create([
        'category_id' => $category->id,
        'user_id' => $seller->id,
        'title' => 'Altus Split AC',
        'price' => 100,
        'stock' => 5,
    ]);
}
