<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the homepage shows best sellers and computers phones product sliders', function () {
    $seller = User::factory()->create();

    $phoneCategory = Category::query()->create(['title' => 'Smart Phone']);
    $desktopCategory = Category::query()->create(['title' => 'Desktop Computer']);
    $laptopCategory = Category::query()->create(['title' => 'Laptop Computer']);
    $otherCategory = Category::query()->create(['title' => 'Air Conditioning']);

    $phone = sliderProduct($seller, $phoneCategory, 'Pixel Phone X');
    $desktop = sliderProduct($seller, $desktopCategory, 'Office Desktop Pro');
    $laptop = sliderProduct($seller, $laptopCategory, 'Travel Laptop Air');
    sliderProduct($seller, $otherCategory, 'Cool AC Unit');

    $this->get(route('homepage'))
        ->assertOk()
        ->assertSee('Best Sellers')
        ->assertSee('Computers & Phones')
        ->assertSee('All Products')
        ->assertSee('productList-carousel', false)
        ->assertSee('Pixel Phone X')
        ->assertSee('Office Desktop Pro')
        ->assertSee('Travel Laptop Air')
        ->assertSee(route('product.show', $phone), false)
        ->assertSee(route('product.show', $desktop), false)
        ->assertSee(route('product.show', $laptop), false);
});

test('best sellers shows up to ten random products', function () {
    $seller = User::factory()->create();
    $category = Category::query()->create(['title' => 'Wearable Technology']);

    foreach (range(1, 12) as $number) {
        sliderProduct($seller, $category, 'Wearable Item '.$number);
    }

    $html = $this->get(route('homepage'))
        ->assertOk()
        ->assertSee('Best Sellers')
        ->getContent();

    preg_match('/Best Sellers.*?Computers &amp; Phones/s', $html, $matches);

    expect($matches)->not->toBeEmpty();

    preg_match_all('/Wearable Item \d+/', $matches[0], $titles);

    expect(count(array_unique($titles[0])))->toBeLessThanOrEqual(10);
});

function sliderProduct(User $seller, Category $category, string $title): Product
{
    return Product::query()->create([
        'category_id' => $category->id,
        'user_id' => $seller->id,
        'title' => $title,
        'price' => 1000,
        'stock' => 5,
    ]);
}
