<?php

use App\Models\Message;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('an admin sees every contact message on the list page', function () {
    $admin = contactMessagesAdmin();
    $message = contactMessagesMessage();

    $this->actingAs($admin)
        ->get(route('admin.messages.index'))
        ->assertOk()
        ->assertSee('Contact Messages')
        ->assertSee('Need help')
        ->assertSee('Ali Emre')
        ->assertSee(route('admin.messages.show', $message), false)
        ->assertSee(route('admin.messages.answer', $message), false);
});

test('an admin can open a message and it is marked as read', function () {
    $admin = contactMessagesAdmin();
    $message = contactMessagesMessage();

    expect($message->status)->toBe('New');

    $this->actingAs($admin)
        ->get(route('admin.messages.show', $message))
        ->assertOk()
        ->assertSee('My order has not arrived.')
        ->assertSee('Your answer')
        ->assertSee('>Answer<', false);

    expect($message->fresh()->status)->toBe('Read');
});

test('an admin can answer a contact message from the show page', function () {
    $admin = contactMessagesAdmin();
    $message = contactMessagesMessage();

    $this->actingAs($admin)
        ->patch(route('admin.messages.update', $message), [
            'answer' => 'Thanks, we replied from show.',
            'status' => 'Answered',
        ])
        ->assertRedirect(route('admin.messages.show', $message));

    expect($message->fresh())
        ->answer->toBe('Thanks, we replied from show.')
        ->status->toBe('Answered');
});

test('an admin can answer a contact message', function () {
    $admin = contactMessagesAdmin();
    $message = contactMessagesMessage();

    $this->actingAs($admin)
        ->get(route('admin.messages.answer', $message))
        ->assertOk()
        ->assertSee('Answer Message');

    $this->actingAs($admin)
        ->patch(route('admin.messages.update', $message), [
            'answer' => 'We will check your order today.',
            'status' => 'Answered',
        ])
        ->assertRedirect(route('admin.messages.show', $message));

    expect($message->fresh())
        ->answer->toBe('We will check your order today.')
        ->status->toBe('Answered');
});

test('an admin can delete a contact message', function () {
    $admin = contactMessagesAdmin();
    $message = contactMessagesMessage();

    $this->actingAs($admin)
        ->delete(route('admin.messages.destroy', $message))
        ->assertRedirect(route('admin.messages.index'));

    $this->assertModelMissing($message);
});

test('a user without the admin role cannot open the contact messages list', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.messages.index'))
        ->assertForbidden();
});

function contactMessagesAdmin(): User
{
    $admin = User::factory()->create();
    $role = Role::query()->firstOrCreate([
        'name' => 'admin',
    ]);
    $admin->roles()->sync([$role->id]);

    return $admin;
}

function contactMessagesMessage(): Message
{
    $user = User::factory()->create([
        'name' => 'Ali Emre',
    ]);

    return Message::factory()->create([
        'user_id' => $user->id,
        'subject' => 'Need help',
        'message' => 'My order has not arrived.',
        'status' => 'New',
    ]);
}
