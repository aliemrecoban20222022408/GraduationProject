<?php

use App\Models\Category;
use App\Models\Comment;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('an admin sees every comment on the comment list page', function () {
    $admin = adminCommentsAdmin();
    $comment = adminCommentsComment();

    $this->actingAs($admin)
        ->get(route('admin.comments.index'))
        ->assertOk()
        ->assertSee('Comment List')
        ->assertSee('Great product')
        ->assertSee('Ali Emre')
        ->assertSee(route('admin.comments.show', $comment), false);
});

test('an admin can open a comment and change the admin note', function () {
    $admin = adminCommentsAdmin();
    $comment = adminCommentsComment();

    expect($comment->status)->toBe('New');

    $this->actingAs($admin)
        ->get(route('admin.comments.show', $comment))
        ->assertOk()
        ->assertSee('Works well')
        ->assertSee('Admin Note');

    $this->actingAs($admin)
        ->patch(route('admin.comments.update', $comment), ['status' => 'True'])
        ->assertRedirect(route('admin.comments.show', $comment));

    expect($comment->fresh()->status)->toBe('True');
});

test('the admin note only accepts true false or new', function () {
    $admin = adminCommentsAdmin();
    $comment = adminCommentsComment();

    $this->actingAs($admin)
        ->patch(route('admin.comments.update', $comment), ['status' => 'Maybe'])
        ->assertSessionHasErrors('status');

    expect($comment->fresh()->status)->toBe('New');
});

test('an admin can delete a comment', function () {
    $admin = adminCommentsAdmin();
    $comment = adminCommentsComment();

    $this->actingAs($admin)
        ->delete(route('admin.comments.destroy', $comment))
        ->assertRedirect(route('admin.comments.index'));

    $this->assertModelMissing($comment);
});

test('a user without the admin role cannot open the comment list', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.comments.index'))
        ->assertForbidden();
});

function adminCommentsAdmin(): User
{
    $admin = User::factory()->create();
    $role = Role::query()->firstOrCreate([
        'name' => 'admin',
    ]);
    $admin->roles()->sync([$role->id]);

    return $admin;
}

function adminCommentsComment(): Comment
{
    $author = User::factory()->create([
        'name' => 'Ali Emre',
    ]);
    $seller = User::factory()->create();
    $category = Category::query()->create([
        'title' => 'Air Conditioning',
    ]);
    $product = Product::query()->create([
        'category_id' => $category->id,
        'user_id' => $seller->id,
        'title' => 'Altus Split AC',
        'price' => 32132,
        'stock' => 5,
    ]);

    return Comment::query()->create([
        'user_id' => $author->id,
        'product_id' => $product->id,
        'subject' => 'Great product',
        'review' => 'Works well',
        'rate' => 5,
    ])->refresh();
}
