<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the homepage search form posts to the search route', function () {
    $this->get(route('homepage'))
        ->assertOk()
        ->assertSee(route('search'), false)
        ->assertSee('name="q"', false);
});

test('search lists products whose title matches the query', function () {
    $match = searchProduct('Samsung Galaxy Phone');
    searchProduct('Apple Watch');

    $this->get(route('search', ['q' => 'Galaxy']))
        ->assertOk()
        ->assertSee('Search Results')
        ->assertSee('Samsung Galaxy Phone')
        ->assertDontSee('Apple Watch')
        ->assertSee(route('product.show', $match), false);
});

test('search can be limited to a category', function () {
    $phones = Category::query()->create(['title' => 'Phones']);
    $watches = Category::query()->create(['title' => 'Watches']);
    $seller = User::factory()->create();

    Product::query()->create([
        'category_id' => $phones->id,
        'user_id' => $seller->id,
        'title' => 'Samsung Galaxy Phone',
        'price' => 1000,
        'stock' => 5,
    ]);

    Product::query()->create([
        'category_id' => $watches->id,
        'user_id' => $seller->id,
        'title' => 'Samsung Galaxy Watch',
        'price' => 500,
        'stock' => 5,
    ]);

    $this->get(route('search', [
        'q' => 'Samsung',
        'category_id' => $phones->id,
    ]))
        ->assertOk()
        ->assertSee('Samsung Galaxy Phone')
        ->assertDontSee('Samsung Galaxy Watch');
});

test('search requires a query', function () {
    $this->get(route('search'))
        ->assertSessionHasErrors('q');
});

function searchProduct(string $title): Product
{
    $seller = User::factory()->create();
    $category = Category::query()->create([
        'title' => 'Electronics',
    ]);

    return Product::query()->create([
        'category_id' => $category->id,
        'user_id' => $seller->id,
        'title' => $title,
        'price' => 1000,
        'stock' => 5,
    ]);
}
