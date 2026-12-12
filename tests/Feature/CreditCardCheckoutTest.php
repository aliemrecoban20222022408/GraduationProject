<?php

use App\Models\Cart;
use App\Models\Category;
use App\Models\CreditCard;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('bank transfer checkout redirects to the credit card page without placing an order', function () {
    $user = cardCheckoutUser();
    $product = cardCheckoutProduct();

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
            'payment_method' => 'Bank Transfer',
        ])
        ->assertRedirect(route('checkout.card'));

    expect(Order::query()->count())->toBe(0)
        ->and(Cart::query()->count())->toBe(1);
});

test('a bank transfer order requires credit card details before it is placed', function () {
    $user = cardCheckoutUser();
    $product = cardCheckoutProduct();

    Cart::query()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'price' => $product->price,
    ]);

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
            'payment_method' => 'Bank Transfer',
        ])
        ->assertRedirect(route('checkout.card'));

    $this->actingAs($user)
        ->get(route('checkout.card'))
        ->assertOk()
        ->assertSee('Card Number')
        ->assertSee('Card Holders Name and Surname')
        ->assertSee('Expiration date')
        ->assertSee('CVV');

    $this->actingAs($user)
        ->post(route('checkout.card.store'), [
            'card_number' => '4111111111111111',
            'card_holder_name' => 'Ali Emre Coban',
            'expiration_date' => '12/30',
            'cvv' => '123',
        ])
        ->assertRedirect(route('homepage'));

    $order = Order::query()->first();

    expect($order)->not->toBeNull()
        ->and($order->payment_method)->toBe('Bank Transfer')
        ->and($order->total)->toEqual(200)
        ->and(OrderItem::query()->count())->toBe(1)
        ->and(Cart::query()->count())->toBe(0)
        ->and($product->fresh()->stock)->toBe(3)
        ->and(CreditCard::query()->count())->toBe(1);

    $creditCard = CreditCard::query()->first();

    expect($creditCard->user_id)->toBe($user->id)
        ->and($creditCard->order_id)->toBe($order->id)
        ->and($creditCard->card_holder_name)->toBe('Ali Emre Coban')
        ->and($creditCard->expiration_date)->toBe('12/30')
        ->and($creditCard->card_number)->toBe('4111111111111111')
        ->and($creditCard->cvv)->toBe('123');
});

test('the credit card page cannot be opened without a pending bank transfer checkout', function () {
    $user = cardCheckoutUser();

    $this->actingAs($user)
        ->get(route('checkout.card'))
        ->assertRedirect(route('checkout.show'));
});

test('invalid credit card details are rejected', function () {
    $user = cardCheckoutUser();
    $product = cardCheckoutProduct();

    Cart::query()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => $product->price,
    ]);

    $this->actingAs($user)
        ->withSession([
            'pending_checkout' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => null,
                'address' => 'Tahtakale Mah.',
                'city' => null,
                'country' => null,
                'zip_code' => null,
                'shipping_method' => 'Free Shipping',
                'payment_method' => 'Bank Transfer',
            ],
        ])
        ->post(route('checkout.card.store'), [
            'card_number' => 'abc',
            'card_holder_name' => '',
            'expiration_date' => '13/99',
            'cvv' => '1',
        ])
        ->assertSessionHasErrors(['card_number', 'card_holder_name', 'expiration_date', 'cvv']);

    expect(Order::query()->count())->toBe(0)
        ->and(CreditCard::query()->count())->toBe(0);
});

function cardCheckoutUser(): User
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

function cardCheckoutProduct(): Product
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
