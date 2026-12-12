<?php

use App\Models\Faq;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('an admin can view the faq list', function () {
    $admin = faqAdmin();
    $faq = Faq::factory()->create([
        'question' => 'How do I track my order?',
        'answer' => 'Open your profile orders tab.',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.faqs.index'))
        ->assertOk()
        ->assertSee('Frequently Asked Questions')
        ->assertSee('FAQ List')
        ->assertSee('Add Question')
        ->assertSee('How do I track my order?')
        ->assertSee(route('admin.faqs.show', $faq), false)
        ->assertSee(route('admin.faqs.edit', $faq), false);
});

test('an admin can create a faq', function () {
    $admin = faqAdmin();

    $this->actingAs($admin)
        ->post(route('admin.faqs.store'), [
            'question' => 'What is the shipping time?',
            'answer' => 'Usually 2-3 business days.',
            'status' => 'True',
        ])
        ->assertRedirect(route('admin.faqs.index'));

    $this->assertDatabaseHas('faqs', [
        'question' => 'What is the shipping time?',
        'answer' => 'Usually 2-3 business days.',
        'status' => 'True',
    ]);
});

test('an admin can update a faq', function () {
    $admin = faqAdmin();
    $faq = Faq::factory()->create([
        'question' => 'Old question?',
        'answer' => 'Old answer.',
        'status' => 'False',
    ]);

    $this->actingAs($admin)
        ->put(route('admin.faqs.update', $faq), [
            'question' => 'Updated question?',
            'answer' => 'Updated answer.',
            'status' => 'True',
        ])
        ->assertRedirect(route('admin.faqs.index'));

    expect($faq->fresh())
        ->question->toBe('Updated question?')
        ->answer->toBe('Updated answer.')
        ->status->toBe('True');
});

test('an admin can delete a faq', function () {
    $admin = faqAdmin();
    $faq = Faq::factory()->create();

    $this->actingAs($admin)
        ->delete(route('admin.faqs.destroy', $faq))
        ->assertRedirect(route('admin.faqs.index'));

    $this->assertModelMissing($faq);
});

test('a user without the admin role cannot open the faq list', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.faqs.index'))
        ->assertForbidden();
});

function faqAdmin(): User
{
    $admin = User::factory()->create();
    $role = Role::query()->firstOrCreate([
        'name' => 'admin',
    ]);
    $admin->roles()->sync([$role->id]);

    return $admin;
}
