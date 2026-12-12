<?php

use App\Models\Category;
use App\Models\Comment;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login when posting a product comment', function () {
    $product = commentProduct();

    $this->post(route('product.comments.store', $product), [
        'subject' => 'Great product',
        'review' => 'Works well',
        'rate' => 5,
    ])->assertRedirect(route('login'));

    expect(Comment::query()->count())->toBe(0);
});

test('users without the user role cannot post a product comment', function () {
    $product = commentProduct();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('product.comments.store', $product), [
            'subject' => 'Great product',
            'review' => 'Works well',
            'rate' => 5,
        ])
        ->assertForbidden();

    expect(Comment::query()->count())->toBe(0);
});

test('a user can post a comment and see it on the product page', function () {
    $product = commentProduct();
    $user = User::factory()->create([
        'name' => 'Ali Emre',
    ]);
    $role = Role::query()->create([
        'name' => 'user',
    ]);
    $user->roles()->sync([$role->id]);

    $this->actingAs($user)
        ->post(route('product.comments.store', $product), [
            'subject' => 'Great product',
            'review' => 'Works well',
            'rate' => 4,
        ])
        ->assertRedirect(route('product.show', $product));

    $this->assertDatabaseHas('comments', [
        'user_id' => $user->id,
        'product_id' => $product->id,
        'subject' => 'Great product',
        'review' => 'Works well',
        'rate' => 4,
        'status' => 'New',
    ]);

    $this->actingAs($user)
        ->get(route('product.show', $product))
        ->assertOk()
        ->assertSee('Great product')
        ->assertSee('Works well')
        ->assertSee('Ali Emre');
});

function commentProduct(): Product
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
