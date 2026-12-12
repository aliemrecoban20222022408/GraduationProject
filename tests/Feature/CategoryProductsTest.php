<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('category page lists only products from the selected category', function () {
    $user = User::factory()->create();

    $selected = Category::query()->create([
        'title' => 'Air Conditioning',
    ]);

    $other = Category::query()->create([
        'title' => 'Television',
    ]);

    Product::query()->create([
        'category_id' => $selected->id,
        'user_id' => $user->id,
        'title' => 'Altus Split AC',
        'price' => 32132,
    ]);

    Product::query()->create([
        'category_id' => $other->id,
        'user_id' => $user->id,
        'title' => 'Living Room TV',
        'price' => 15000,
    ]);

    $this->get(route('category.show', $selected))
        ->assertOk()
        ->assertSee('Air Conditioning')
        ->assertSee('Altus Split AC')
        ->assertDontSee('Living Room TV');
});

test('all categories menu links to each category page', function () {
    $category = Category::query()->create([
        'title' => 'Smart Phone',
    ]);

    $this->get(route('homepage'))
        ->assertOk()
        ->assertSee('Smart Phone')
        ->assertSee(route('category.show', $category), false);
});
