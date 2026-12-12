<?php

use App\Models\Message;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login when sending a contact message', function () {
    $this->post(route('contact.messages.store'), [
        'subject' => 'Need help',
        'message' => 'My order has not arrived.',
    ])->assertRedirect(route('login'));

    expect(Message::query()->count())->toBe(0);
});

test('users without the user role cannot send a contact message', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('contact.messages.store'), [
            'subject' => 'Need help',
            'message' => 'My order has not arrived.',
        ])
        ->assertForbidden();

    expect(Message::query()->count())->toBe(0);
});

test('a logged in user can send a contact message', function () {
    $user = contactMessageUser();

    $this->actingAs($user)
        ->post(route('contact.messages.store'), [
            'subject' => 'Need help',
            'message' => 'My order has not arrived.',
        ])
        ->assertRedirect(route('contact'));

    $this->assertDatabaseHas('messages', [
        'user_id' => $user->id,
        'subject' => 'Need help',
        'message' => 'My order has not arrived.',
        'status' => 'New',
    ]);
});

test('the contact page shows the send message form to users with the user role', function () {
    $user = contactMessageUser();

    $this->actingAs($user)
        ->get(route('contact'))
        ->assertOk()
        ->assertSee('Send message to admin')
        ->assertSee('name="subject"', false)
        ->assertSee('name="message"', false);
});

function contactMessageUser(): User
{
    $user = User::factory()->create([
        'name' => 'Ali Emre',
    ]);
    $role = Role::query()->firstOrCreate([
        'name' => 'user',
    ]);
    $user->roles()->sync([$role->id]);

    return $user;
}
