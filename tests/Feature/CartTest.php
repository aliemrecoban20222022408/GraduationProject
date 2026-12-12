<?php

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login when adding a product to the cart', function () {
    $product = cartProduct();

    $this->post(route('cart.add', $product))
        ->assertRedirect(route('login'));

    expect(Cart::query()->count())->toBe(0);
});

test('users without the user role cannot add a product to the cart', function () {
    $product = cartProduct();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('cart.add', $product))
        ->assertForbidden();

    expect(Cart::query()->count())->toBe(0);
});

test('a user can add a product and see it in the cart', function () {
    $product = cartProduct();
    $user = User::factory()->create();
    $role = Role::query()->create([
        'name' => 'user',
    ]);
    $user->roles()->sync([$role->id]);

    $this->actingAs($user)
        ->post(route('cart.add', $product))
        ->assertRedirect(route('cart.index'));

    $this->assertDatabaseHas('carts', [
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $this->actingAs($user)
        ->get(route('cart.index'))
        ->assertOk()
        ->assertSee($product->title);
});

test('a user can increase and decrease a cart quantity', function () {
    $product = cartProduct();
    $user = User::factory()->create();
    $role = Role::query()->create([
        'name' => 'user',
    ]);
    $user->roles()->sync([$role->id]);

    $cart = Cart::query()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'price' => $product->price,
    ]);

    $this->actingAs($user)
        ->patch(route('cart.update', $cart), ['quantity' => 3])
        ->assertRedirect();

    expect($cart->fresh()->quantity)->toBe(3);

    $this->actingAs($user)
        ->patch(route('cart.update', $cart), ['quantity' => 1])
        ->assertRedirect();

    expect($cart->fresh()->quantity)->toBe(1);
});

test('a cart quantity cannot go above the product stock', function () {
    $product = cartProduct();
    $user = User::factory()->create();
    $role = Role::query()->create([
        'name' => 'user',
    ]);
    $user->roles()->sync([$role->id]);

    $cart = Cart::query()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 5,
        'price' => $product->price,
    ]);

    $this->actingAs($user)
        ->from(route('cart.index'))
        ->patch(route('cart.update', $cart), ['quantity' => 6])
        ->assertRedirect(route('cart.index'))
        ->assertSessionHas('error');

    expect($cart->fresh()->quantity)->toBe(5);
});

test('a user cannot change another users cart quantity', function () {
    $product = cartProduct();
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $role = Role::query()->create([
        'name' => 'user',
    ]);
    $owner->roles()->sync([$role->id]);
    $other->roles()->sync([$role->id]);

    $cart = Cart::query()->create([
        'user_id' => $owner->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => $product->price,
    ]);

    $this->actingAs($other)
        ->patch(route('cart.update', $cart), ['quantity' => 2])
        ->assertForbidden();

    expect($cart->fresh()->quantity)->toBe(1);
});

function cartProduct(): Product
{
    $seller = User::factory()->create();
    $category = Category::query()->create([
        'title' => 'Air Conditioning',
    ]);

    return Product::query()->create([
        'category_id' => $category->id,
        'user_id' => $seller->id,
        'title' => 'Altus Split AC',
        'price' => 32132,
        'stock' => 5,
    ]);
}
